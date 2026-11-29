<?php

namespace App\Http\Controllers\Offboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Offboarding\CompleteExitInterviewRequest;
use App\Http\Requests\Offboarding\StoreOffboardingChecklistRequest;
use App\Http\Requests\Offboarding\StoreOffboardingTaskRequest;
use App\Http\Requests\Offboarding\UpdateOffboardingTaskStatusRequest;
use App\Models\Employee;
use App\Models\OffboardingChecklist;
use App\Models\OffboardingTask;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OffboardingController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $employeeId = $request->query('employee_id');

        $query = OffboardingChecklist::with(['employee.department', 'employee.position', 'tasks']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $checklists = $query->orderByDesc('id')->paginate(12)->withQueryString();
        $employees = Employee::orderBy('full_name')->get();

        return view('offboarding.index', compact('checklists', 'employees', 'status', 'employeeId'));
    }

    public function show(OffboardingChecklist $checklist): View
    {
        $checklist->load(['employee.department', 'employee.position', 'employee.branch', 'tasks.assignedUser', 'tasks.completedByUser']);
        $users = User::orderBy('name')->get();

        return view('offboarding.show', compact('checklist', 'users'));
    }

    public function store(StoreOffboardingChecklistRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $useTemplate = $request->boolean('use_template', true);

        $checklist = DB::transaction(function () use ($data, $useTemplate, $request) {
            $cl = OffboardingChecklist::create([
                'employee_id' => $data['employee_id'],
                'reason' => $data['reason'],
                'notice_date' => $data['notice_date'] ?? null,
                'last_working_date' => $data['last_working_date'],
                'status' => 'in_progress',
                'notes' => $data['notes'] ?? null,
            ]);

            if ($useTemplate) {
                $defaultTasks = [
                    ['category' => 'Asset & Fasilitas Kantor', 'title' => 'Pengembalian laptop, charger, dan mouse kantor'],
                    ['category' => 'Asset & Fasilitas Kantor', 'title' => 'Pengembalian kartu identitas/akses kantor (ID Card) & kunci laci'],
                    ['category' => 'Akses Akun & IT', 'title' => 'Pencabutan akses email perusahaan & akun aplikasi SIMPEG'],
                    ['category' => 'Akses Akun & IT', 'title' => 'Pencabutan akses repository code, VPN, dan cloud server'],
                    ['category' => 'Handover Tugas & Proyek', 'title' => 'Serah terima dokumen kerja, tugas berjalan, dan password tim ke rekan kerja'],
                    ['category' => 'Administrasi, Benefit & Payroll', 'title' => 'Penyelesaian administrasi gaji terakhir (final settlement / severance) & surat keterangan kerja'],
                ];

                foreach ($defaultTasks as $task) {
                    $cl->tasks()->create([
                        'category' => $task['category'],
                        'title' => $task['title'],
                        'due_date' => $data['last_working_date'],
                        'status' => 'pending',
                    ]);
                }
            }

            return $cl;
        });

        $this->auditLog->record(
            $request->user(),
            'offboarding.checklist_created',
            "Membuat checklist offboarding untuk pegawai {$checklist->employee->full_name}.",
            $checklist
        );

        return redirect()
            ->route('offboarding.show', $checklist)
            ->with('success', "Program offboarding untuk {$checklist->employee->full_name} berhasil dibuat.");
    }

    public function storeTask(StoreOffboardingTaskRequest $request, OffboardingChecklist $checklist): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'pending';

        $task = $checklist->tasks()->create($data);

        $this->auditLog->record(
            $request->user(),
            'offboarding.task_added',
            "Menambahkan tugas offboarding '{$task->title}' ke checklist #{$checklist->id}.",
            $task
        );

        return back()->with('success', "Tugas offboarding '{$task->title}' berhasil ditambahkan.");
    }

    public function updateTaskStatus(UpdateOffboardingTaskStatusRequest $request, OffboardingTask $task): RedirectResponse
    {
        $validated = $request->validated();
        $isCompleted = in_array($validated['status'], ['completed', 'waived']);

        $task->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $task->notes,
            'completed_at' => $isCompleted ? now() : null,
            'completed_by_user_id' => $isCompleted ? $request->user()->id : null,
        ]);

        $this->auditLog->record(
            $request->user(),
            'offboarding.task_status_updated',
            "Memperbarui status tugas offboarding '{$task->title}' menjadi {$task->status}.",
            $task
        );

        return back()->with('success', "Status tugas offboarding berhasil diperbarui.");
    }

    public function completeExit(CompleteExitInterviewRequest $request, OffboardingChecklist $checklist): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $checklist, $request) {
            $checklist->update([
                'status' => 'completed',
                'completed_date' => now()->toDateString(),
                'exit_reason_detail' => $validated['exit_reason_detail'] ?? null,
                'handover_notes' => $validated['handover_notes'] ?? null,
                'overall_experience_rating' => $validated['overall_experience_rating'] ?? null,
                'eligible_for_rehire' => $validated['eligible_for_rehire'],
            ]);

            // Deactivate employee gracefully if checked
            if (!empty($validated['deactivate_employee'])) {
                $employee = $checklist->employee;
                $oldStatus = $employee->employment_status;

                $employee->update([
                    'is_active' => false,
                    'employment_status' => $checklist->reason === 'terminated' ? 'terminated' : 'resigned',
                    'end_date' => $checklist->last_working_date,
                ]);

                $employee->changeLogs()->create([
                    'changed_by_user_id' => $request->user()?->id,
                    'event_type' => 'status_changed',
                    'summary' => "Penonaktifan pegawai karena offboarding selesai ({$checklist->reason}).",
                    'changes' => [
                        'employment_status' => ['old' => $oldStatus, 'new' => $employee->employment_status],
                        'is_active' => ['old' => true, 'new' => false],
                        'end_date' => ['old' => null, 'new' => $checklist->last_working_date->toDateString()],
                    ],
                    'created_at' => now(),
                ]);
            }
        });

        $this->auditLog->record(
            $request->user(),
            'offboarding.completed',
            "Menyelesaikan exit clearance dan evaluasi offboarding untuk pegawai {$checklist->employee->full_name}.",
            $checklist
        );

        return back()->with('success', "Proses offboarding dan exit record untuk {$checklist->employee->full_name} berhasil diselesaikan.");
    }
}
