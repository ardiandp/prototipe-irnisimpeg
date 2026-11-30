<?php

namespace App\Http\Controllers\Discipline;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discipline\StoreDisciplinaryActionRequest;
use App\Http\Requests\Discipline\UpdateDisciplinaryActionStatusRequest;
use App\Models\Department;
use App\Models\DisciplinaryAction;
use App\Models\Employee;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisciplinaryActionController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_actions' => DisciplinaryAction::count(),
            'active_sanctions' => DisciplinaryAction::where('status', DisciplinaryAction::STATUS_ACTIVE)->count(),
            'severe_violations' => DisciplinaryAction::where('severity_level', DisciplinaryAction::SEVERITY_SEVERE)->count(),
            'resolved_actions' => DisciplinaryAction::whereIn('status', [
                DisciplinaryAction::STATUS_RESOLVED,
                DisciplinaryAction::STATUS_EXPIRED,
            ])->count(),
        ];

        // 2. Query Disciplinary Actions with filters
        $query = DisciplinaryAction::query()->with([
            'employee.department',
            'employee.position',
            'authorizedBy',
            'createdBy',
        ]);

        if ($request->filled('action_type')) {
            $query->where('action_type', $request->query('action_type'));
        }

        if ($request->filled('violation_category')) {
            $query->where('violation_category', $request->query('violation_category'));
        }

        if ($request->filled('severity_level')) {
            $query->where('severity_level', $request->query('severity_level'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('department_id')) {
            $deptId = $request->query('department_id');
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $deptId));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($empQ) use ($search) {
                        $empQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        $actions = $query->orderByDesc('incident_date')->orderByDesc('id')->paginate(15)->withQueryString();

        // 3. Dropdowns
        $employees = Employee::where('is_active', true)->orderBy('full_name')->get();
        $departments = Department::orderBy('name')->get();

        return view('discipline.index', compact(
            'metrics',
            'actions',
            'employees',
            'departments'
        ));
    }

    public function store(StoreDisciplinaryActionRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->employee_id);

        $action = DisciplinaryAction::create([
            'employee_id' => $employee->id,
            'action_type' => $request->action_type,
            'letter_number' => $request->letter_number,
            'incident_date' => $request->incident_date,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'violation_category' => $request->violation_category,
            'severity_level' => $request->severity_level,
            'description' => $request->description,
            'penalty_details' => $request->penalty_details,
            'status' => $request->input('status', DisciplinaryAction::STATUS_ACTIVE),
            'follow_up_notes' => $request->follow_up_notes,
            'authorized_by_user_id' => $request->user()?->id,
            'created_by_user_id' => $request->user()?->id,
        ]);

        $this->auditLog->record(
            $request->user(),
            'discipline.action_created',
            "Menerbitkan sanksi {$action->action_type_label} untuk {$employee->full_name} No. SK: {$action->letter_number}",
            $action,
            $request->validated()
        );

        return redirect()->route('discipline.index')
            ->with('success', "Catatan sanksi disiplin '{$action->action_type_label}' untuk {$employee->full_name} berhasil dicatat.");
    }

    public function updateStatus(UpdateDisciplinaryActionStatusRequest $request, DisciplinaryAction $discipline): RedirectResponse
    {
        $oldStatus = $discipline->status;
        $newStatus = $request->status;

        $discipline->update([
            'status' => $newStatus,
            'follow_up_notes' => $request->follow_up_notes ?? $discipline->follow_up_notes,
        ]);

        $this->auditLog->record(
            $request->user(),
            'discipline.status_updated',
            "Memperbarui status sanksi disiplin {$discipline->letter_number} dari '{$oldStatus}' menjadi '{$newStatus}'",
            $discipline,
            $request->validated()
        );

        return redirect()->back()
            ->with('success', "Status catatan disiplin No. {$discipline->letter_number} berhasil diperbarui.");
    }
}
