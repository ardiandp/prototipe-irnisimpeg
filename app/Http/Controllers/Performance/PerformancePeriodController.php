<?php

namespace App\Http\Controllers\Performance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Performance\AssignPeriodIndicatorsRequest;
use App\Http\Requests\Performance\StorePerformanceIndicatorRequest;
use App\Http\Requests\Performance\StorePerformancePeriodRequest;
use App\Models\Department;
use App\Models\PerformanceIndicator;
use App\Models\PerformancePeriod;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerformancePeriodController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_periods' => PerformancePeriod::count(),
            'active_periods' => PerformancePeriod::where('status', PerformancePeriod::STATUS_ACTIVE)->count(),
            'total_indicators' => PerformanceIndicator::count(),
            'avg_weight' => round((float) (PerformanceIndicator::avg('default_weight') ?? 0), 1),
        ];

        // 2. Periods Query with filters
        $periodsQuery = PerformancePeriod::query()->with(['createdBy', 'indicators']);

        if ($request->filled('period_status')) {
            $periodsQuery->where('status', $request->query('period_status'));
        }
        if ($request->filled('period_year')) {
            $periodsQuery->where('year', $request->query('period_year'));
        }
        if ($request->filled('period_search')) {
            $periodsQuery->where('name', 'like', '%' . $request->query('period_search') . '%');
        }

        $periods = $periodsQuery->orderByDesc('year')->orderByDesc('start_date')->get();

        // 3. Indicators Query with filters
        $indicatorsQuery = PerformanceIndicator::query()->with('department');

        if ($request->filled('ind_category')) {
            $indicatorsQuery->where('category', $request->query('ind_category'));
        }
        if ($request->filled('ind_department_id')) {
            $indicatorsQuery->where('department_id', $request->query('ind_department_id'));
        }
        if ($request->filled('ind_status')) {
            $indicatorsQuery->where('is_active', $request->query('ind_status') === 'active');
        }
        if ($request->filled('ind_search')) {
            $search = $request->query('ind_search');
            $indicatorsQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $indicators = $indicatorsQuery->orderBy('category')->orderBy('code')->get();

        // 4. Dropdowns
        $departments = Department::orderBy('name')->get();
        $allActiveIndicators = PerformanceIndicator::where('is_active', true)->orderBy('name')->get();

        return view('performance.periods.index', compact(
            'metrics',
            'periods',
            'indicators',
            'departments',
            'allActiveIndicators'
        ));
    }

    public function storePeriod(StorePerformancePeriodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by_user_id'] = $request->user()?->id;

        $period = PerformancePeriod::create($data);

        $this->auditLog->record(
            $request->user(),
            'performance.period_created',
            "Membuat periode penilaian kinerja: {$period->name}",
            $period,
            $data
        );

        return redirect()->route('performance.periods.index')
            ->with('success', "Periode penilaian '{$period->name}' berhasil dibuat.");
    }

    public function updatePeriodStatus(Request $request, PerformancePeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:draft,active,closed'],
        ]);

        $oldStatus = $period->status;
        $period->update(['status' => $validated['status']]);

        $this->auditLog->record(
            $request->user(),
            'performance.period_status_updated',
            "Mengubah status periode penilaian '{$period->name}' dari {$oldStatus} ke {$validated['status']}",
            $period,
            ['old_status' => $oldStatus, 'new_status' => $validated['status']]
        );

        return redirect()->route('performance.periods.index')
            ->with('success', "Status periode '{$period->name}' berhasil diperbarui menjadi '{$validated['status']}'.");
    }

    public function storeIndicator(StorePerformanceIndicatorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $indicator = PerformanceIndicator::create($data);

        $this->auditLog->record(
            $request->user(),
            'performance.indicator_created',
            "Membuat master indikator KPI [{$indicator->code}] {$indicator->name}",
            $indicator,
            $data
        );

        return redirect()->route('performance.periods.index')
            ->with('success', "Indikator KPI [{$indicator->code}] berhasil ditambahkan.");
    }

    public function toggleIndicatorStatus(Request $request, PerformanceIndicator $indicator): RedirectResponse
    {
        $indicator->update(['is_active' => ! $indicator->is_active]);
        $statusStr = $indicator->is_active ? 'diaktifkan' : 'dinonaktifkan';

        $this->auditLog->record(
            $request->user(),
            'performance.indicator_status_toggled',
            "Indikator KPI [{$indicator->code}] {$statusStr}",
            $indicator,
            ['is_active' => $indicator->is_active]
        );

        return redirect()->route('performance.periods.index')
            ->with('success', "Indikator KPI [{$indicator->code}] berhasil {$statusStr}.");
    }

    public function assignIndicators(AssignPeriodIndicatorsRequest $request, PerformancePeriod $period): RedirectResponse
    {
        $syncData = [];
        foreach ($request->validated('indicators') as $item) {
            $syncData[$item['indicator_id']] = [
                'weight_percentage' => $item['weight_percentage'],
                'target_value' => $item['target_value'] ?? null,
            ];
        }

        $period->indicators()->sync($syncData);

        $this->auditLog->record(
            $request->user(),
            'performance.indicators_assigned',
            "Menugaskan " . count($syncData) . " indikator KPI ke periode {$period->name}",
            $period,
            ['indicator_count' => count($syncData)]
        );

        return redirect()->route('performance.periods.index')
            ->with('success', "Indikator KPI berhasil disinkronkan ke periode '{$period->name}'.");
    }
}
