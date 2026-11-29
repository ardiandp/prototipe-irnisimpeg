<?php

namespace App\Http\Controllers\Performance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Performance\GenerateAppraisalsBatchRequest;
use App\Http\Requests\Performance\SubmitManagerEvaluationRequest;
use App\Http\Requests\Performance\SubmitSelfAssessmentRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PerformanceAppraisal;
use App\Models\PerformanceAppraisalItem;
use App\Models\PerformancePeriod;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PerformanceAppraisalController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_appraisals' => PerformanceAppraisal::count(),
            'self_completed' => PerformanceAppraisal::whereIn('status', [
                PerformanceAppraisal::STATUS_SELF_REVIEW,
                PerformanceAppraisal::STATUS_MANAGER_REVIEW,
                PerformanceAppraisal::STATUS_COMPLETED,
            ])->count(),
            'manager_completed' => PerformanceAppraisal::whereIn('status', [
                PerformanceAppraisal::STATUS_MANAGER_REVIEW,
                PerformanceAppraisal::STATUS_COMPLETED,
            ])->count(),
            'final_completed' => PerformanceAppraisal::where('status', PerformanceAppraisal::STATUS_COMPLETED)->count(),
            'avg_score' => round((float) (PerformanceAppraisal::whereNotNull('final_score')->avg('final_score') ?? 0), 1),
        ];

        // 2. Query Appraisals with filters
        $appraisalsQuery = PerformanceAppraisal::query()->with([
            'period',
            'employee.department',
            'employee.position',
            'evaluator',
        ]);

        // Default or chosen period
        $activePeriod = PerformancePeriod::where('status', PerformancePeriod::STATUS_ACTIVE)->first();
        $selectedPeriodId = $request->query('period_id', $activePeriod?->id);

        if ($selectedPeriodId) {
            $appraisalsQuery->where('performance_period_id', $selectedPeriodId);
        }

        if ($request->filled('department_id')) {
            $deptId = $request->query('department_id');
            $appraisalsQuery->whereHas('employee', fn ($q) => $q->where('department_id', $deptId));
        }

        if ($request->filled('status')) {
            $appraisalsQuery->where('status', $request->query('status'));
        }

        if ($request->filled('grade')) {
            $appraisalsQuery->where('final_grade', $request->query('grade'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $appraisalsQuery->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }

        $appraisals = $appraisalsQuery->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // 3. Dropdowns
        $periods = PerformancePeriod::orderByDesc('year')->orderByDesc('start_date')->get();
        $departments = Department::orderBy('name')->get();

        return view('performance.appraisals.index', compact(
            'metrics',
            'appraisals',
            'periods',
            'departments',
            'selectedPeriodId'
        ));
    }

    public function show(PerformanceAppraisal $appraisal): View
    {
        $appraisal->load([
            'period',
            'employee.department',
            'employee.position',
            'employee.manager',
            'evaluator.position',
            'items.indicator.department',
        ]);

        return view('performance.appraisals.show', compact('appraisal'));
    }

    public function submitSelfAssessment(SubmitSelfAssessmentRequest $request, PerformanceAppraisal $appraisal): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $appraisal) {
            foreach ($validated['items'] as $itemData) {
                PerformanceAppraisalItem::where('id', $itemData['id'])
                    ->where('performance_appraisal_id', $appraisal->id)
                    ->update([
                        'actual_value' => $itemData['actual_value'] ?? null,
                        'self_score' => $itemData['self_score'],
                        'self_notes' => $itemData['self_notes'] ?? null,
                    ]);
            }

            $newStatus = ($appraisal->status === PerformanceAppraisal::STATUS_DRAFT)
                ? PerformanceAppraisal::STATUS_SELF_REVIEW
                : $appraisal->status;

            $appraisal->update([
                'self_summary' => $validated['self_summary'] ?? null,
                'self_submitted_at' => now(),
                'status' => $newStatus,
            ]);

            $appraisal->recalculateScores();
        });

        $this->auditLog->record(
            $request->user(),
            'performance.self_assessment_submitted',
            "Submit self-assessment evaluasi kinerja pegawai {$appraisal->employee->full_name} periode {$appraisal->period->name}",
            $appraisal
        );

        return redirect()->route('performance.appraisals.show', $appraisal)
            ->with('success', 'Self assessment berhasil disimpan dan dikirim ke atasan.');
    }

    public function submitManagerEvaluation(SubmitManagerEvaluationRequest $request, PerformanceAppraisal $appraisal): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $appraisal) {
            foreach ($validated['items'] as $itemData) {
                PerformanceAppraisalItem::where('id', $itemData['id'])
                    ->where('performance_appraisal_id', $appraisal->id)
                    ->update([
                        'manager_score' => $itemData['manager_score'],
                        'manager_notes' => $itemData['manager_notes'] ?? null,
                    ]);
            }

            $isCompleted = ($validated['status'] === PerformanceAppraisal::STATUS_COMPLETED);

            $appraisal->update([
                'manager_summary' => $validated['manager_summary'] ?? null,
                'strengths' => $validated['strengths'] ?? null,
                'improvements' => $validated['improvements'] ?? null,
                'manager_submitted_at' => now(),
                'completed_at' => $isCompleted ? now() : null,
                'status' => $validated['status'],
            ]);

            $appraisal->recalculateScores();
        });

        $this->auditLog->record(
            $request->user(),
            'performance.manager_evaluation_submitted',
            "Submit evaluasi atasan untuk {$appraisal->employee->full_name} dengan status '{$validated['status']}'",
            $appraisal,
            ['status' => $validated['status']]
        );

        return redirect()->route('performance.appraisals.show', $appraisal)
            ->with('success', "Penilaian evaluasi atasan berhasil disimpan dengan status '{$validated['status']}'.");
    }

    public function generateBatch(GenerateAppraisalsBatchRequest $request): RedirectResponse
    {
        $period = PerformancePeriod::with('indicators')->findOrFail($request->performance_period_id);
        $periodIndicators = $period->indicators;

        if ($periodIndicators->isEmpty()) {
            return redirect()->back()->withErrors([
                'performance_period_id' => "Periode '{$period->name}' belum memiliki indikator KPI. Silakan set KPI pada tab periode terlebih dahulu.",
            ]);
        }

        $empQuery = Employee::where('is_active', true);
        if ($request->filled('department_id')) {
            $empQuery->where('department_id', $request->department_id);
        }

        $employees = $empQuery->get();
        $generatedCount = 0;

        DB::transaction(function () use ($period, $periodIndicators, $employees, &$generatedCount) {
            foreach ($employees as $emp) {
                $exists = PerformanceAppraisal::where('performance_period_id', $period->id)
                    ->where('employee_id', $emp->id)
                    ->exists();

                if (! $exists) {
                    $appraisal = PerformanceAppraisal::create([
                        'performance_period_id' => $period->id,
                        'employee_id' => $emp->id,
                        'evaluator_employee_id' => $emp->manager_id,
                        'status' => PerformanceAppraisal::STATUS_DRAFT,
                    ]);

                    foreach ($periodIndicators as $ind) {
                        PerformanceAppraisalItem::create([
                            'performance_appraisal_id' => $appraisal->id,
                            'performance_indicator_id' => $ind->id,
                            'weight_percentage' => $ind->pivot->weight_percentage ?? $ind->default_weight,
                            'target_value' => $ind->pivot->target_value ?? $ind->target_value,
                        ]);
                    }

                    $generatedCount++;
                }
            }
        });

        $this->auditLog->record(
            $request->user(),
            'performance.appraisals_batch_generated',
            "Generate massal {$generatedCount} lembar penilaian kinerja pada periode {$period->name}",
            $period,
            ['generated_count' => $generatedCount]
        );

        return redirect()->route('performance.appraisals.index', ['period_id' => $period->id])
            ->with('success', "Berhasil men-generate {$generatedCount} lembar evaluasi kinerja untuk periode '{$period->name}'.");
    }
}
