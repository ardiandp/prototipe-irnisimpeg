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

        // Auto sync requestable model status if applicable
        if ($approval->requestable) {
            $req = $approval->requestable;
            if ($req instanceof \App\Models\ManpowerRequest) {
                $req->update(['status' => $decision]);
            } elseif ($req instanceof \App\Models\AttendanceCorrection) {
                $req->update(['status' => $decision]);
                if ($decision === ApprovalRequest::STATUS_APPROVED) {
                    $att = \App\Models\AttendanceRecord::firstOrNew([
                        'employee_id' => $req->employee_id,
                        'attendance_date' => $req->attendance_date->toDateString(),
                    ]);
                    if ($req->corrected_check_in) {
                        $att->check_in_time = $req->corrected_check_in;
                    }
                    if ($req->corrected_check_out) {
                        $att->check_out_time = $req->corrected_check_out;
                    }
                    $att->status = 'present';
                    $att->late_minutes = 0;
                    $att->early_leave_minutes = 0;
                    $att->notes = ($att->notes ? $att->notes . ' | ' : '') . 'Koreksi Disetujui: ' . $req->reason;
                    $att->save();
                }
            } elseif ($req instanceof \App\Models\LeaveRequest) {
                $req->update(['status' => $decision]);
                if ($decision === ApprovalRequest::STATUS_APPROVED) {
                    // Potong saldo cuti jika cuti mengurangi kuota (is_paid)
                    $year = $req->start_date->year;
                    $balance = \App\Models\EmployeeLeaveBalance::firstOrCreate(
                        [
                            'employee_id' => $req->employee_id,
                            'leave_type_id' => $req->leave_type_id,
                            'year' => $year,
                        ],
                        [
                            'beginning_balance' => $req->leaveType?->default_quota ?? 12,
                            'used_balance' => 0,
                            'remaining_balance' => $req->leaveType?->default_quota ?? 12,
                        ]
                    );

                    $balance->used_balance += $req->duration_days;
                    $balance->remaining_balance = max(0, $balance->beginning_balance - $balance->used_balance);
                    $balance->save();

                    // Generate record presensi berstatus 'on_leave' untuk rentang tanggal cuti
                    $period = \Carbon\CarbonPeriod::create($req->start_date, $req->end_date);
                    foreach ($period as $date) {
                        if ($date->isWeekend()) {
                            continue; // lewati akhir pekan
                        }
                        \App\Models\AttendanceRecord::updateOrCreate(
                            [
                                'employee_id' => $req->employee_id,
                                'attendance_date' => $date->toDateString(),
                            ],
                            [
                                'status' => 'on_leave',
                                'notes' => 'Cuti Disetujui: ' . $req->leaveType?->name . ' (' . $req->reason . ')',
                            ]
                        );
                    }
                }
            } elseif ($req instanceof \App\Models\OvertimeRequest) {
                $req->update(['status' => $decision]);
            }
        }

        return $approval->fresh();
    }
}
