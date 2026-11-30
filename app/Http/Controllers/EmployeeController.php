<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobGrade;
use App\Models\Position;
use App\Services\AuditLogService;
use App\Services\DataScopeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly DataScopeService $dataScope,
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Employee::class);

        $search = trim((string) $request->query('q', ''));
        $branchId = $request->query('branch_id');
        $departmentId = $request->query('department_id');
        $status = $request->query('status');

        $query = Employee::with(['branch', 'department', 'position', 'jobGrade'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false));

        $this->dataScope->applyDepartmentOrSelfScope($query, $request->user());

        $employees = $query->orderBy('employee_number')
            ->paginate(15)
            ->withQueryString();

        $branches = Branch::orderBy('name')->pluck('name', 'id')->toArray();
        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();

        return view('employees.index', compact(
            'employees',
            'branches',
            'departments',
            'search',
            'branchId',
            'departmentId',
            'status'
        ));
    }

    public function create(): View
    {
        Gate::authorize('create', Employee::class);

        return view('employees.create', $this->formOptions());
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        Gate::authorize('create', Employee::class);

        $data = $request->validated();
        $data['is_active'] = $data['employment_status'] === 'active';

        $employee = Employee::create($data);

        $employee->changeLogs()->create([
            'changed_by_user_id' => $request->user()?->id,
            'event_type' => 'created',
            'summary' => 'Data pegawai dibuat (' . $employee->employee_number . ').',
            'changes' => [
                'employment_status' => ['old' => null, 'new' => $employee->employment_status],
                'department_id' => ['old' => null, 'new' => $employee->department_id],
                'position_id' => ['old' => null, 'new' => $employee->position_id],
            ],
            'created_at' => now(),
        ]);

        $this->auditLog->record(
            $request->user(),
            'employee.created',
            "Menambahkan pegawai {$employee->full_name} ({$employee->employee_number}).",
            $employee
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(Employee $employee): View
    {
        Gate::authorize('view', $employee);

        $employee->load([
            'company',
            'branch',
            'department',
            'position',
            'jobGrade',
            'manager',
            'families',
            'educations',
            'workHistories',
            'documents.category',
            'documents.verifiedBy',
            'changeLogs.changedBy',
            'careerTransitions.oldBranch',
            'careerTransitions.newBranch',
            'careerTransitions.oldDepartment',
            'careerTransitions.newDepartment',
            'careerTransitions.oldPosition',
            'careerTransitions.newPosition',
            'careerTransitions.oldJobGrade',
            'careerTransitions.newJobGrade',
            'careerTransitions.approvedBy',
            'disciplinaryActions.authorizedBy',
            'assignedAssets.category',
        ]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        Gate::authorize('update', $employee);

        return view('employees.edit', array_merge(
            ['employee' => $employee],
            $this->formOptions($employee->id)
        ));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('update', $employee);

        $trackedFields = [
            'full_name',
            'branch_id',
            'department_id',
            'position_id',
            'job_grade_id',
            'manager_id',
            'employment_type',
            'employment_status',
            'is_active',
        ];
        $before = $employee->only($trackedFields);

        $data = $request->validated();
        $data['is_active'] = $data['employment_status'] === 'active';
        if (! $data['is_active'] && $employee->end_date === null) {
            $data['end_date'] = now()->toDateString();
        }

        $employee->update($data);

        $diff = [];
        foreach ($trackedFields as $field) {
            $oldVal = $before[$field] ?? null;
            $newVal = $employee->{$field};
            if ($oldVal != $newVal) {
                $diff[$field] = ['old' => $oldVal, 'new' => $newVal];
            }
        }

        if ($diff !== []) {
            $employee->changeLogs()->create([
                'changed_by_user_id' => $request->user()?->id,
                'event_type' => 'updated',
                'summary' => 'Perubahan data pegawai (' . implode(', ', array_keys($diff)) . ').',
                'changes' => $diff,
                'created_at' => now(),
            ]);

            $this->auditLog->record(
                $request->user(),
                'employee.updated',
                "Memperbarui data pegawai {$employee->full_name} (" . implode(', ', array_keys($diff)) . ').',
                $employee,
                ['changed_fields' => array_keys($diff)]
            );
        }

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function deactivate(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('deactivate', $employee);

        if (! $employee->is_active) {
            return redirect()
                ->route('employees.show', $employee)
                ->with('info', 'Pegawai sudah berstatus nonaktif.');
        }

        $oldStatus = $employee->employment_status;
        $employee->update([
            'is_active' => false,
            'employment_status' => 'inactive',
            'end_date' => $employee->end_date ?? now()->toDateString(),
        ]);

        $employee->changeLogs()->create([
            'changed_by_user_id' => $request->user()?->id,
            'event_type' => 'deactivated',
            'summary' => 'Pegawai dinonaktifkan (tanpa penghapusan historis).',
            'changes' => [
                'employment_status' => ['old' => $oldStatus, 'new' => 'inactive'],
                'is_active' => ['old' => true, 'new' => false],
            ],
            'created_at' => now(),
        ]);

        $this->auditLog->record(
            $request->user(),
            'employee.deactivated',
            "Menonaktifkan pegawai {$employee->full_name} ({$employee->employee_number}).",
            $employee
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Pegawai berhasil dinonaktifkan dan histori tetap tersimpan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(?int $excludeEmployeeId = null): array
    {
        return [
            'company' => Company::first(),
            'branches' => Branch::orderBy('name')->pluck('name', 'id')->toArray(),
            'departments' => Department::orderBy('name')->pluck('name', 'id')->toArray(),
            'positions' => Position::orderBy('title')->pluck('title', 'id')->toArray(),
            'grades' => JobGrade::orderBy('level')->get()
                ->mapWithKeys(fn ($g) => [$g->id => "{$g->code} - {$g->name}"])
                ->toArray(),
            'managers' => Employee::active()
                ->when($excludeEmployeeId, fn ($q) => $q->where('id', '!=', $excludeEmployeeId))
                ->orderBy('full_name')
                ->pluck('full_name', 'id')
                ->toArray(),
        ];
    }
}
