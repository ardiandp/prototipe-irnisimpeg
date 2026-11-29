<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\StoreOvertimeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OvertimeController extends Controller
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
        $selectedMonth = $request->query('month', now()->format('Y-m'));

        $startOfMonth = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $endOfMonth = (clone $startOfMonth)->endOfMonth();

        $query = OvertimeRequest::with(['employee.department', 'employee.position', 'requester', 'approvalRequest'])
            ->whereBetween('overtime_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($departmentId) {
            $query->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId));
        }

        $requests = $query->orderByDesc('overtime_date')->paginate(15)->withQueryString();

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $employees = Employee::active()->orderBy('full_name')->get();

        // Rekapitulasi / Summary Statistik Lembur
        $approvedOvertime = OvertimeRequest::whereBetween('overtime_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->where('status', 'approved')
            ->when($departmentId, fn ($q) => $q->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId)))
            ->get();

        $recap = [
            'total_requests' => OvertimeRequest::whereBetween('overtime_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])->count(),
            'approved_count' => $approvedOvertime->count(),
            'total_hours' => round($approvedOvertime->sum('duration_minutes') / 60, 1),
            'total_simulated_amount' => $approvedOvertime->sum('simulated_amount'),
        ];

        return view('overtime.index', compact(
            'requests',
            'departments',
            'employees',
            'status',
            'departmentId',
            'selectedMonth',
            'recap'
        ));
    }

    public function store(StoreOvertimeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $start = Carbon::createFromFormat('H:i', $data['start_time']);
        $end = Carbon::createFromFormat('H:i', $data['end_time']);
        $durationMinutes = abs($end->diffInMinutes($start, false));

        $multiplier = (float) ($data['simulated_rate_multiplier'] ?? 1.50);
        // Simulasi dasar rate lembur demo: Rp 50.000 / jam * multiplier
        $hourlyRateDemo = 50000;
        $simulatedAmount = round(($durationMinutes / 60) * $hourlyRateDemo * $multiplier, 2);

        $employee = Employee::findOrFail($data['employee_id']);

        $overtime = OvertimeRequest::create([
            'employee_id' => $employee->id,
            'overtime_date' => $data['overtime_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'duration_minutes' => $durationMinutes,
            'simulated_rate_multiplier' => $multiplier,
            'simulated_amount' => $simulatedAmount,
            'task_description' => $data['task_description'],
            'status' => 'pending',
            'requested_by_user_id' => $request->user()->id,
        ]);

        // Submit ke Approval Workflow (Manager pegawai atau HR Manager)
        $approver = $employee->manager?->user ?? User::whereHas('roles', fn ($q) => $q->where('name', 'department_manager'))->first() ?? User::whereHas('roles', fn ($q) => $q->where('name', 'hr_manager'))->first();

        $hours = round($durationMinutes / 60, 1);
        $this->workflow->submit(
            requester: $request->user(),
            requestType: 'overtime_request',
            title: "Pengajuan Lembur {$employee->full_name} ({$hours} Jam - {$data['overtime_date']})",
            description: $data['task_description'],
            requestable: $overtime,
            explicitApprover: $approver
        );

        $this->auditLog->record(
            $request->user(),
            'overtime.submitted',
            "Mengajukan lembur {$hours} jam untuk pegawai {$employee->full_name} pada {$data['overtime_date']}.",
            $overtime
        );

        return redirect()
            ->route('overtime.index', ['month' => Carbon::parse($data['overtime_date'])->format('Y-m')])
            ->with('success', "Pengajuan lembur {$employee->full_name} ({$hours} jam) berhasil diajukan ke approval.");
    }
}
