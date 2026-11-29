<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\StoreAttendanceCorrectionRequest;
use App\Models\AttendanceCorrection;
use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceCorrectionController extends Controller
{
    public function __construct(
        private readonly ApprovalWorkflowService $workflow,
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $departmentId = $request->query('department_id');

        $query = AttendanceCorrection::with(['employee.department', 'employee.position', 'requester', 'approvalRequest']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId));
        }

        $corrections = $query->orderByDesc('id')->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $employees = Employee::active()->orderBy('full_name')->get();

        return view('attendance.corrections.index', compact('corrections', 'departments', 'employees', 'status', 'departmentId'));
    }

    public function store(StoreAttendanceCorrectionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $employee = Employee::findOrFail($data['employee_id']);
        $date = Carbon::parse($data['attendance_date'])->toDateString();

        // Cari data absensi aktual bila ada
        $existingRecord = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $date)
            ->first();

        $correction = AttendanceCorrection::create([
            'employee_id' => $employee->id,
            'attendance_date' => $date,
            'original_check_in' => $existingRecord?->check_in_time,
            'original_check_out' => $existingRecord?->check_out_time,
            'corrected_check_in' => $data['corrected_check_in'] ?? null,
            'corrected_check_out' => $data['corrected_check_out'] ?? null,
            'reason' => $data['reason'],
            'status' => 'pending',
            'requested_by_user_id' => $request->user()->id,
        ]);

        // Submit to Approval Workflow
        $approver = $employee->manager?->user ?? User::whereHas('roles', fn ($q) => $q->where('name', 'hr_manager'))->first();

        $this->workflow->submit(
            requester: $request->user(),
            requestType: 'attendance_correction',
            title: "Koreksi Absensi {$employee->full_name} ({$date})",
            description: $data['reason'],
            requestable: $correction,
            explicitApprover: $approver
        );

        $this->auditLog->record(
            $request->user(),
            'attendance.correction_requested',
            "Mengajukan koreksi absensi untuk {$employee->full_name} pada {$date}.",
            $correction
        );

        return redirect()
            ->route('attendance.corrections.index')
            ->with('success', "Pengajuan koreksi presensi untuk {$employee->full_name} berhasil diajukan ke alur approval.");
    }
}
