<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\ApprovalRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowService
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }

    public function resolveApproverForUser(User $requester): ?User
    {
        $employee = $requester->employee()->with(['manager.user', 'department.manager'])->first();

        if ($employee?->manager?->user !== null) {
            return $employee->manager->user;
        }

        if ($employee?->department?->manager !== null && $employee->department->manager->id !== $requester->id) {
            return $employee->department->manager;
        }

        return User::whereHas('roles', fn ($q) => $q->where('name', 'hr_manager'))->first();
    }

    public function submit(
        User $requester,
        string $requestType,
        string $title,
        ?string $description = null,
        ?Model $requestable = null,
        ?User $explicitApprover = null
    ): ApprovalRequest {
        $employee = $requester->employee;
        $approver = $explicitApprover ?? $this->resolveApproverForUser($requester);

        $approval = ApprovalRequest::create([
            'request_type' => $requestType,
            'requestable_type' => $requestable?->getMorphClass(),
            'requestable_id' => $requestable?->getKey(),
            'title' => $title,
            'description' => $description,
            'status' => ApprovalRequest::STATUS_PENDING,
            'requester_user_id' => $requester->id,
            'requester_employee_id' => $employee?->id,
            'department_id' => $employee?->department_id,
            'approver_user_id' => $approver?->id,
            'submitted_at' => now(),
        ]);

        if ($approver !== null) {
            AppNotification::create([
                'user_id' => $approver->id,
                'type' => 'approval_submitted',
                'title' => 'Pengajuan Approval Baru',
                'message' => "{$requester->name} mengajukan: {$title}",
                'url' => route('approvals.index'),
                'created_at' => now(),
            ]);
        }

        $this->auditLog->record(
            $requester,
            'approval.submitted',
            "Pengajuan approval ({$requestType}): {$title}",
            $approval,
            ['request_type' => $requestType, 'approver_user_id' => $approver?->id]
        );

        return $approval;
    }

    public function decide(
        ApprovalRequest $approval,
        User $actor,
        string $decision,
        ?string $notes = null
    ): ApprovalRequest {
        $approval->update([
            'status' => $decision,
            'approver_user_id' => $approval->approver_user_id ?? $actor->id,
            'decision_notes' => $notes,
            'decided_at' => now(),
        ]);

        $statusLabel = $decision === ApprovalRequest::STATUS_APPROVED ? 'Disetujui' : 'Ditolak';
        $message = "Pengajuan \"{$approval->title}\" telah {$statusLabel} oleh {$actor->name}.";
        if ($notes) {
            $message .= " Catatan: {$notes}";
        }

        AppNotification::create([
            'user_id' => $approval->requester_user_id,
            'type' => 'approval_decided',
            'title' => "Keputusan Approval: {$statusLabel}",
            'message' => $message,
            'url' => route('notifications.index'),
            'created_at' => now(),
        ]);

        $this->auditLog->record(
            $actor,
            'approval.' . $decision,
            "Approval \"{$approval->title}\" {$statusLabel}.",
            $approval,
            ['decision' => $decision, 'notes' => $notes]
        );

        return $approval->fresh();
    }
}
