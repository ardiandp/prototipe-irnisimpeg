<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;
use App\Services\DataScopeService;

class DepartmentPolicy
{
    public function __construct(private readonly DataScopeService $dataScope)
    {
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('organization.view');
    }

    public function view(User $user, Department $department): bool
    {
        if ($user->hasPermission('organization.view')) {
            return true;
        }

        return $this->dataScope->canAccessDepartment($user, $department->id);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('organization.manage');
    }

    public function update(User $user, Department $department): bool
    {
        return $user->hasPermission('organization.manage');
    }
}
