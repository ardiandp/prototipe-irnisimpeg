<?php

namespace App\Http\Controllers\Ess;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ess\StoreProfileChangeRequest;
use App\Models\ApprovalRequest;
use App\Models\Employee;
use App\Models\EmployeeProfileRequest;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EssProfileController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $employee = $user?->employee;

        if (! $employee) {
            $employee = Employee::first();
        }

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
            'documents' => function ($q) {
                $q->where('status', 'verified')->with('category');
            },
            'assignedAssets.category',
        ]);

        // Daftar permohonan perubahan data mandiri
        $profileRequests = EmployeeProfileRequest::where('employee_id', $employee->id)
            ->with('reviewer')
            ->orderByDesc('id')
            ->get();

        return view('ess.profile.show', compact('employee', 'profileRequests'));
    }

    public function storeRequest(StoreProfileChangeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $employee = $user?->employee;

        if (! $employee) {
            $employee = Employee::firstOrFail();
        }

        $changes = [];
        $fields = ['phone', 'address', 'marital_status', 'emergency_contact_name', 'emergency_contact_phone'];

        foreach ($fields as $field) {
            if ($request->filled($field) && $request->input($field) !== $employee->$field) {
                $changes[$field] = [
                    'old' => $employee->$field,
                    'new' => $request->input($field),
                ];
            }
        }

        if (empty($changes)) {
            return redirect()->back()
                ->with('error', 'Tidak ada perbedaan nilai antara data yang diajukan dengan data profil Anda saat ini.');
        }

        $profileRequest = EmployeeProfileRequest::create([
            'employee_id' => $employee->id,
            'user_id' => $user->id,
            'request_type' => 'personal_data',
            'proposed_changes' => $changes,
            'reason' => $request->reason,
            'status' => EmployeeProfileRequest::STATUS_PENDING,
        ]);

        // Integrasi Workflow Approval Request
        ApprovalRequest::create([
            'request_type' => 'profile_change',
            'requestable_type' => EmployeeProfileRequest::class,
            'requestable_id' => $profileRequest->id,
            'title' => "Permohonan Pembaruan Profil Mandiri: {$employee->full_name}",
            'description' => "Pengajuan perubahan kontak/alamat oleh pegawai: {$request->reason}",
            'status' => 'pending',
            'requester_user_id' => $user->id,
            'requester_employee_id' => $employee->id,
            'department_id' => $employee->department_id,
            'submitted_at' => now(),
        ]);

        $this->auditLog->record(
            $user,
            'ess.profile_change_requested',
            "Pegawai {$employee->full_name} mengajukan perubahan profil mandiri",
            $profileRequest,
            $changes
        );

        return redirect()->route('ess.profile.show')
            ->with('success', 'Permohonan perubahan data profil berhasil dikirimkan ke HR untuk ditinjau.');
    }
}
