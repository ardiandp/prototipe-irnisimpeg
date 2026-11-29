<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leave\StoreLeaveRequestRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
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
        $employeeId = $request->query('employee_id');

        $query = LeaveRequest::with(['employee.department', 'employee.position', 'leaveType', 'requester', 'approvalRequest']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId));
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $requests = $query->orderByDesc('id')->paginate(15)->withQueryString();

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $leaveTypes = LeaveType::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::active()->orderBy('full_name')->get();

        return view('leaves.requests.index', compact(
            'requests',
            'departments',
            'leaveTypes',
            'employees',
            'status',
            'departmentId',
            'employeeId'
        ));
    }

    public function store(StoreLeaveRequestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $startDate = Carbon::parse($data['start_date']);
        $endDate = Carbon::parse($data['end_date']);

        // Hitung durasi hari kerja (exclude hari Sabtu & Minggu)
        $durationDays = 0;
        foreach (CarbonPeriod::create($startDate, $endDate) as $d) {
            if (! $d->isWeekend()) {
                $durationDays++;
            }
        }
        $durationDays = max(1, $durationDays);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $employee = Employee::findOrFail($data['employee_id']);
        $leaveType = LeaveType::findOrFail($data['leave_type_id']);

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'duration_days' => $durationDays,
            'reason' => $data['reason'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
            'requested_by_user_id' => $request->user()->id,
        ]);

        // Submit to Approval Workflow (direct manager or HR manager fallback)
        $approver = $employee->manager?->user ?? User::whereHas('roles', fn ($q) => $q->where('name', 'hr_manager'))->first();

        $this->workflow->submit(
            requester: $request->user(),
            requestType: 'leave_request',
            title: "Pengajuan Cuti {$employee->full_name} ({$leaveType->name} - {$durationDays} hari)",
            description: $data['reason'],
            requestable: $leave,
            explicitApprover: $approver
        );

        $this->auditLog->record(
            $request->user(),
            'leave.submitted',
            "Mengajukan cuti {$leaveType->name} ({$durationDays} hari) untuk pegawai {$employee->full_name}.",
            $leave
        );

        return redirect()
            ->route('leaves.requests.index')
            ->with('success', "Permohonan cuti {$employee->full_name} ({$durationDays} hari) berhasil diajukan ke atasan.");
    }
}
