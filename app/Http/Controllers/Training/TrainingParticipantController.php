<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\RegisterTrainingParticipantRequest;
use App\Http\Requests\Training\SubmitTrainingFeedbackRequest;
use App\Http\Requests\Training\UpdateTrainingParticipantResultRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\TrainingParticipant;
use App\Models\TrainingSchedule;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrainingParticipantController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_participants' => TrainingParticipant::count(),
            'total_passed' => TrainingParticipant::where('status', TrainingParticipant::STATUS_PASSED)->count(),
            'avg_post_test' => round((float) (TrainingParticipant::whereNotNull('post_test_score')->avg('post_test_score') ?? 0), 1),
            'avg_rating' => round((float) (TrainingParticipant::whereNotNull('feedback_rating')->avg('feedback_rating') ?? 0), 1),
        ];

        // 2. Query Participants with filters
        $query = TrainingParticipant::query()->with([
            'employee.department',
            'employee.position',
            'schedule.course',
            'registeredBy',
        ]);

        if ($request->filled('schedule_id')) {
            $query->where('training_schedule_id', $request->query('schedule_id'));
        }

        if ($request->filled('department_id')) {
            $deptId = $request->query('department_id');
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $deptId));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('employee', function ($empQ) use ($search) {
                    $empQ->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%");
                })->orWhere('certificate_number', 'like', "%{$search}%");
            });
        }

        $participants = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // 3. Dropdowns
        $schedules = TrainingSchedule::with('course')->orderByDesc('start_date')->get();
        $departments = Department::orderBy('name')->get();
        $activeEmployees = Employee::where('is_active', true)->orderBy('full_name')->get();

        return view('training.participants.index', compact(
            'metrics',
            'participants',
            'schedules',
            'departments',
            'activeEmployees'
        ));
    }

    public function store(RegisterTrainingParticipantRequest $request): RedirectResponse
    {
        $schedule = TrainingSchedule::with('course')->findOrFail($request->training_schedule_id);
        $empIds = $request->employee_ids;
        $registeredCount = 0;

        // Cek sisa kuota
        $currentCount = $schedule->registeredCount();
        $seatsLeft = max(0, $schedule->max_participants - $currentCount);

        if (count($empIds) > $seatsLeft) {
            return redirect()->back()->withErrors([
                'employee_ids' => "Jumlah peserta yang didaftarkan (" . count($empIds) . ") melebihi sisa kuota batch ({$seatsLeft} kursi).",
            ]);
        }

        DB::transaction(function () use ($schedule, $empIds, $request, &$registeredCount) {
            foreach ($empIds as $empId) {
                $exists = TrainingParticipant::where('training_schedule_id', $schedule->id)
                    ->where('employee_id', $empId)
                    ->exists();

                if (! $exists) {
                    TrainingParticipant::create([
                        'training_schedule_id' => $schedule->id,
                        'employee_id' => $empId,
                        'registration_date' => $request->registration_date,
                        'status' => TrainingParticipant::STATUS_REGISTERED,
                        'notes' => $request->notes,
                        'registered_by_user_id' => $request->user()?->id,
                    ]);
                    $registeredCount++;
                }
            }
        });

        $this->auditLog->record(
            $request->user(),
            'training.participants_registered',
            "Mendaftarkan {$registeredCount} peserta ke batch {$schedule->batch_code} ({$schedule->course->title})",
            $schedule,
            ['count' => $registeredCount]
        );

        return redirect()->route('training.participants.index', ['schedule_id' => $schedule->id])
            ->with('success', "Berhasil mendaftarkan {$registeredCount} peserta ke batch '{$schedule->batch_code}'.");
    }

    public function updateResult(UpdateTrainingParticipantResultRequest $request, TrainingParticipant $participant): RedirectResponse
    {
        $validated = $request->validated();

        $participant->update($validated);

        $this->auditLog->record(
            $request->user(),
            'training.participant_result_updated',
            "Memperbarui hasil pelatihan {$participant->employee->full_name} status '{$participant->status}'",
            $participant,
            $validated
        );

        return redirect()->route('training.participants.index')
            ->with('success', "Hasil evaluasi & kelulusan {$participant->employee->full_name} berhasil disimpan.");
    }

    public function submitFeedback(SubmitTrainingFeedbackRequest $request, TrainingParticipant $participant): RedirectResponse
    {
        $validated = $request->validated();

        $participant->update([
            'feedback_rating' => $validated['feedback_rating'],
            'feedback_notes' => $validated['feedback_notes'] ?? null,
        ]);

        $this->auditLog->record(
            $request->user(),
            'training.feedback_submitted',
            "Submit evaluasi kepuasan pelatihan oleh {$participant->employee->full_name} dengan rating {$validated['feedback_rating']}",
            $participant,
            $validated
        );

        return redirect()->route('training.participants.index')
            ->with('success', "Feedback kepuasan pelatihan berhasil dikirim.");
    }
}
