<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DataScopeService
{
    public const SCOPE_ALL = 'all';
    public const SCOPE_DEPARTMENT = 'department';
    public const SCOPE_SELF = 'self';

    public function resolveScope(User $user): string
    {
        if ($this->hasGlobalEmployeeScope($user)) {
            return self::SCOPE_ALL;
        }

        if ($user->hasRole('department_manager')) {
            return self::SCOPE_DEPARTMENT;
        }

        return self::SCOPE_SELF;
    }

    public function hasGlobalEmployeeScope(User $user): bool
    {
        return $user->hasRole(['super_admin', 'hr_manager', 'hr_staff']);
    }

    /**
     * @return array<int, int>
     */
    public function managedDepartmentIds(User $user): array
    {
        return $user->managedDepartments()->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    public function canAccessDepartment(User $user, ?int $departmentId): bool
    {
        if ($this->hasGlobalEmployeeScope($user)) {
            return true;
        }

        if ($user->hasRole('department_manager') && $departmentId !== null) {
            return in_array($departmentId, $this->managedDepartmentIds($user), true);
        }

        return false;
    }

    public function canAccessUserRecord(User $user, int $targetUserId, ?int $targetDepartmentId = null): bool
    {
        if ($this->hasGlobalEmployeeScope($user) || $user->id === $targetUserId) {
            return true;
        }

        if ($user->hasRole('department_manager') && $targetDepartmentId !== null) {
            return in_array($targetDepartmentId, $this->managedDepartmentIds($user), true);
        }

        return false;
    }

    public function applyDepartmentOrSelfScope(
        Builder $query,
        User $user,
        string $departmentColumn = 'department_id',
        string $userColumn = 'user_id'
    ): Builder {
        if ($this->hasGlobalEmployeeScope($user)) {
            return $query;
        }

        if ($user->hasRole('department_manager')) {
            $deptIds = $this->managedDepartmentIds($user);

            return $query->where(function (Builder $sub) use ($deptIds, $departmentColumn, $userColumn, $user) {
                if ($deptIds !== []) {
                    $sub->whereIn($departmentColumn, $deptIds);
                }
                $sub->orWhere($userColumn, $user->id);
            });
        }

        return $query->where($userColumn, $user->id);
    }
}
