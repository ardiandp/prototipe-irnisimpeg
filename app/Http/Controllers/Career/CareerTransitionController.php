<?php

namespace App\Http\Controllers\Career;

use App\Http\Controllers\Controller;
use App\Http\Requests\Career\StoreCareerTransitionRequest;
use App\Models\Branch;
use App\Models\CareerTransition;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeChangeLog;
use App\Models\JobGrade;
use App\Models\Position;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CareerTransitionController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_transitions' => CareerTransition::count(),
            'total_promotions' => CareerTransition::where('transition_type', CareerTransition::TYPE_PROMOTION)->count(),
            'total_mutations' => CareerTransition::where('transition_type', CareerTransition::TYPE_MUTATION)->count(),
            'total_demotions' => CareerTransition::where('transition_type', CareerTransition::TYPE_DEMOTION)->count(),
        ];

        // 2. Query Career Transitions with filters
        $query = CareerTransition::query()->with([
            'employee.department',
            'employee.position',
            'oldBranch',
            'newBranch',
            'oldDepartment',
            'newDepartment',
            'oldPosition',
            'newPosition',
            'oldJobGrade',
            'newJobGrade',
            'oldManager',
            'newManager',
            'createdBy',
            'approvedBy',
        ]);

        if ($request->filled('type')) {
            $query->where('transition_type', $request->query('type'));
        }

        if ($request->filled('department_id')) {
            $deptId = $request->query('department_id');
            $query->where(function ($q) use ($deptId) {
                $q->where('new_department_id', $deptId)
                    ->orWhere('old_department_id', $deptId);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($empQ) use ($search) {
                        $empQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        $transitions = $query->orderByDesc('effective_date')->orderByDesc('id')->paginate(15)->withQueryString();

        // 3. Dropdowns for Form & Filter
        $employees = Employee::where('is_active', true)
            ->with(['branch', 'department', 'position', 'jobGrade', 'manager'])
            ->orderBy('full_name')
            ->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $positions = Position::where('is_active', true)->orderBy('title')->get();
        $jobGrades = JobGrade::orderBy('level')->get();

        return view('career.index', compact(
            'metrics',
            'transitions',
            'employees',
            'branches',
            'departments',
            'positions',
            'jobGrades'
        ));
    }

    public function store(StoreCareerTransitionRequest $request): RedirectResponse
    {
        $employee = Employee::with(['branch', 'department', 'position', 'jobGrade', 'manager'])
            ->findOrFail($request->employee_id);

        $oldData = [
            'branch_id' => $employee->branch_id,
            'department_id' => $employee->department_id,
            'position_id' => $employee->position_id,
            'job_grade_id' => $employee->job_grade_id,
            'manager_id' => $employee->manager_id,
        ];

        $newData = [
            'new_branch_id' => $request->filled('new_branch_id') ? $request->new_branch_id : $employee->branch_id,
            'new_department_id' => $request->filled('new_department_id') ? $request->new_department_id : $employee->department_id,
            'new_position_id' => $request->filled('new_position_id') ? $request->new_position_id : $employee->position_id,
            'new_job_grade_id' => $request->filled('new_job_grade_id') ? $request->new_job_grade_id : $employee->job_grade_id,
            'new_manager_id' => $request->filled('new_manager_id') ? $request->new_manager_id : $employee->manager_id,
        ];

        $transition = null;

        DB::transaction(function () use ($employee, $request, $oldData, $newData, &$transition) {
            $transition = CareerTransition::create([
                'employee_id' => $employee->id,
                'transition_type' => $request->transition_type,
                'letter_number' => $request->letter_number,
                'effective_date' => $request->effective_date,
                'old_branch_id' => $oldData['branch_id'],
                'old_department_id' => $oldData['department_id'],
                'old_position_id' => $oldData['position_id'],
                'old_job_grade_id' => $oldData['job_grade_id'],
                'old_manager_id' => $oldData['manager_id'],
                'new_branch_id' => $newData['new_branch_id'],
                'new_department_id' => $newData['new_department_id'],
                'new_position_id' => $newData['new_position_id'],
                'new_job_grade_id' => $newData['new_job_grade_id'],
                'new_manager_id' => $newData['new_manager_id'],
                'reason' => $request->reason,
                'notes' => $request->notes,
                'status' => CareerTransition::STATUS_APPROVED,
                'created_by_user_id' => $request->user()?->id,
                'approved_by_user_id' => $request->user()?->id,
            ]);

            // Update data pegawai terkini
            $employee->update([
                'branch_id' => $newData['new_branch_id'],
                'department_id' => $newData['new_department_id'],
                'position_id' => $newData['new_position_id'],
                'job_grade_id' => $newData['new_job_grade_id'],
                'manager_id' => $newData['new_manager_id'],
            ]);

            // Catat ke EmployeeChangeLog
            EmployeeChangeLog::create([
                'employee_id' => $employee->id,
                'changed_by_user_id' => $request->user()?->id,
                'event_type' => 'career_' . $request->transition_type,
                'summary' => "Keputusan {$transition->type_label} SK: {$transition->letter_number}",
                'changes' => [
                    'transition_id' => $transition->id,
                    'transition_type' => $transition->transition_type,
                    'letter_number' => $transition->letter_number,
                    'effective_date' => $transition->effective_date->format('Y-m-d'),
                    'old' => $oldData,
                    'new' => $newData,
                ],
                'created_at' => now(),
            ]);
        });

        $this->auditLog->record(
            $request->user(),
            'career.transition_created',
            "Pencatatan {$transition->type_label} pegawai {$employee->full_name} SK: {$transition->letter_number}",
            $transition,
            $request->validated()
        );

        return redirect()->route('career.index')
            ->with('success', "Keputusan {$transition->type_label} untuk {$employee->full_name} berhasil dicatat dan diaplikasikan.");
    }
}
