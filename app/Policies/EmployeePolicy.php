<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;
use App\Services\DataScopeService;

class EmployeePolicy
{
    public function __construct(private readonly DataScopeService $dataScope)
    {
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('employee.view');
    }

    public function view(User $user, Employee $employee): bool
    {
        if ($this->dataScope->hasGlobalEmployeeScope($user) && $user->hasPermission('employee.view')) {
            return true;
        }

        if ($employee->user_id !== null && $employee->user_id === $user->id) {
            return true;
        }

        if ($user->hasRole('department_manager') && $user->hasPermission('employee.view')) {
            return $this->dataScope->canAccessDepartment($user, $employee->department_id);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('employee.manage');
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employee.manage');
    }

    public function deactivate(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employee.manage');
    }
}
