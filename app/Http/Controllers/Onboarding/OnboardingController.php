<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Onboarding\StoreOnboardingChecklistRequest;
use App\Http\Requests\Onboarding\StoreOnboardingTaskRequest;
use App\Http\Requests\Onboarding\UpdateOnboardingTaskStatusRequest;
use App\Models\Employee;
use App\Models\OnboardingChecklist;
use App\Models\OnboardingTask;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $employeeId = $request->query('employee_id');

        $query = OnboardingChecklist::with(['employee.department', 'employee.position', 'tasks']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $checklists = $query->orderByDesc('id')->paginate(12)->withQueryString();
        $employees = Employee::active()->orderBy('full_name')->get();

        return view('onboarding.index', compact('checklists', 'employees', 'status', 'employeeId'));
    }

    public function show(OnboardingChecklist $checklist): View
    {
        $checklist->load(['employee.department', 'employee.position', 'employee.branch', 'tasks.assignedUser', 'tasks.completedByUser']);
        $users = User::orderBy('name')->get();

        return view('onboarding.show', compact('checklist', 'users'));
    }

    public function store(StoreOnboardingChecklistRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $useTemplate = $request->boolean('use_template', true);

        $checklist = DB::transaction(function () use ($data, $useTemplate, $request) {
            $cl = OnboardingChecklist::create([
                'employee_id' => $data['employee_id'],
                'title' => $data['title'],
                'start_date' => $data['start_date'],
                'target_completion_date' => $data['target_completion_date'] ?? null,
                'status' => 'in_progress',
                'notes' => $data['notes'] ?? null,
            ]);

            if ($useTemplate) {
                $defaultTasks = [
                    ['category' => 'Administrasi & HR', 'title' => 'Pengisian formulir kelengkapan berkas & tanda tangan kontrak'],
                    ['category' => 'Administrasi & HR', 'title' => 'Pendaftaran BPJS Ketenagakerjaan & Kesehatan'],
                    ['category' => 'Fasilitas & IT Hardware', 'title' => 'Penyerahan laptop/PC, kartu akses, dan perlengkapan kerja'],
                    ['category' => 'Akses Sistem & Akun', 'title' => 'Pembuatan email perusahaan, akun SIMPEG, dan workspace chat'],
                    ['category' => 'Pengenalan Tim & Kantor', 'title' => 'Office tour dan perkenalan dengan pimpinan tim / rekan kerja'],
                    ['category' => 'Pelatihan Awal & SOP', 'title' => 'Sosialisasi company profile, budaya kerja, dan peraturan perusahaan'],
                ];

                foreach ($defaultTasks as $task) {
                    $cl->tasks()->create([
                        'category' => $task['category'],
                        'title' => $task['title'],
                        'due_date' => $data['target_completion_date'] ?? now()->addDays(7)->toDateString(),
                        'status' => 'pending',
                    ]);
                }
            }

            return $cl;
        });

        $this->auditLog->record(
            $request->user(),
            'onboarding.checklist_created',
            "Membuat checklist onboarding ({$checklist->title}) untuk pegawai {$checklist->employee->full_name}.",
            $checklist
        );

        return redirect()
            ->route('onboarding.show', $checklist)
            ->with('success', "Program onboarding untuk {$checklist->employee->full_name} berhasil dibuat.");
    }

    public function storeTask(StoreOnboardingTaskRequest $request, OnboardingChecklist $checklist): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'pending';

        $task = $checklist->tasks()->create($data);

        $this->auditLog->record(
            $request->user(),
            'onboarding.task_added',
            "Menambahkan tugas onboarding '{$task->title}' ke checklist #{$checklist->id}.",
            $task
        );

        return back()->with('success', "Tugas onboarding '{$task->title}' berhasil ditambahkan.");
    }

    public function updateTaskStatus(UpdateOnboardingTaskStatusRequest $request, OnboardingTask $task): RedirectResponse
    {
        $validated = $request->validated();
        $isCompleted = in_array($validated['status'], ['completed', 'skipped']);

        $task->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $task->notes,
            'completed_at' => $isCompleted ? now() : null,
            'completed_by_user_id' => $isCompleted ? $request->user()->id : null,
        ]);

        $checklist = $task->checklist;
        $remainingPending = $checklist->tasks()->where('status', 'pending')->count();

        if ($remainingPending === 0) {
            $checklist->update([
                'status' => 'completed',
                'completed_date' => now()->toDateString(),
            ]);
        } else {
            $checklist->update([
                'status' => 'in_progress',
                'completed_date' => null,
            ]);
        }

        $this->auditLog->record(
            $request->user(),
            'onboarding.task_status_updated',
            "Memperbarui status tugas onboarding '{$task->title}' menjadi {$task->status}.",
            $task
        );

        return back()->with('success', "Status tugas onboarding berhasil diperbarui.");
    }
}
