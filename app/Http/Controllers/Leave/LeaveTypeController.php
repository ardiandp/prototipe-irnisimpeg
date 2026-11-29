<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leave\AdjustLeaveBalanceRequest;
use App\Http\Requests\Leave\StoreLeaveTypeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveType;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveTypeController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $selectedYear = (int) $request->query('year', now()->year);
        $departmentId = $request->query('department_id');
        $search = trim((string) $request->query('q', ''));

        $leaveTypes = LeaveType::orderBy('code')->get();

        $query = EmployeeLeaveBalance::with(['employee.department', 'employee.position', 'leaveType'])
            ->where('year', $selectedYear)
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('employee', function ($sq) use ($search) {
                    $sq->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%");
                });
            });

        $balances = $query->orderBy('employee_id')->paginate(15)->withQueryString();

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $employees = Employee::active()->orderBy('full_name')->get();

        return view('leaves.types_and_balances', compact(
            'leaveTypes',
            'balances',
            'departments',
            'employees',
            'selectedYear',
            'departmentId',
            'search'
        ));
    }

    public function store(StoreLeaveTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_paid'] = $request->boolean('is_paid', true);
        $data['requires_attachment'] = $request->boolean('requires_attachment');
        $data['is_active'] = true;

        $type = LeaveType::create($data);

        $this->auditLog->record(
            $request->user(),
            'leave_type.created',
            "Membuat jenis cuti baru {$type->code} - {$type->name} (kuota: {$type->default_quota} hari).",
            $type
        );

        return redirect()
            ->route('leaves.types.index')
            ->with('success', "Jenis cuti {$type->name} ({$type->code}) berhasil ditambahkan.");
    }

    public function toggleStatus(Request $request, LeaveType $type): RedirectResponse
    {
        $type->update([
            'is_active' => ! $type->is_active,
        ]);

        $this->auditLog->record(
            $request->user(),
            'leave_type.status_toggled',
            "Mengubah status jenis cuti {$type->code} menjadi " . ($type->is_active ? 'Aktif' : 'Nonaktif') . ".",
            $type
        );

        return back()->with('success', "Status jenis cuti {$type->name} berhasil diperbarui.");
    }

    public function adjustBalance(AdjustLeaveBalanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $beginning = (int) $data['beginning_balance'];
        $used = (int) $data['used_balance'];
        $remaining = max(0, $beginning - $used);

        $balance = EmployeeLeaveBalance::updateOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'leave_type_id' => $data['leave_type_id'],
                'year' => $data['year'],
            ],
            [
                'beginning_balance' => $beginning,
                'used_balance' => $used,
                'remaining_balance' => $remaining,
            ]
        );

        $this->auditLog->record(
            $request->user(),
            'leave_balance.adjusted',
            "Menyesuaikan saldo cuti ({$balance->leaveType?->name}) pegawai {$balance->employee?->full_name} tahun {$balance->year}: Awal {$beginning}, Terpakai {$used}, Sisa {$remaining}.",
            $balance
        );

        return redirect()
            ->route('leaves.types.index', ['year' => $balance->year])
            ->with('success', "Saldo cuti {$balance->employee?->full_name} berhasil diperbarui.");
    }
}
