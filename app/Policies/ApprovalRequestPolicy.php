<?php

namespace App\Policies;

use App\Models\ApprovalRequest;
use App\Models\User;

class ApprovalRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('approval.view');
    }

    public function act(User $user, ApprovalRequest $approvalRequest): bool
    {
        if (! $user->hasPermission('approval.act')) {
            return false;
        }

        if ($user->hasRole(['super_admin', 'hr_manager'])) {
            return true;
        }

        return $approvalRequest->approver_user_id === $user->id;
    }
}
