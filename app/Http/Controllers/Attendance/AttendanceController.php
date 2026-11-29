<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\CheckInOutDemoRequest;
use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeShiftSchedule;
use App\Models\Shift;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $selectedDate = $request->query('date', now()->toDateString());
        $departmentId = $request->query('department_id');
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = AttendanceRecord::with(['employee.department', 'employee.position', 'shift'])
            ->where('attendance_date', $selectedDate)
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->whereHas('employee', fn ($sq) => $sq->where('department_id', $departmentId));
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('employee', function ($sq) use ($search) {
                    $sq->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%");
                });
            });

        $records = $query->orderBy('check_in_time')->paginate(20)->withQueryString();

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $employees = Employee::active()->orderBy('full_name')->get();
        $defaultShifts = Shift::where('is_active', true)->get();

        // Daily stats summary
        $stats = [
            'total' => AttendanceRecord::where('attendance_date', $selectedDate)->count(),
            'present' => AttendanceRecord::where('attendance_date', $selectedDate)->whereIn('status', ['present', 'late', 'early_leave'])->count(),
            'late' => AttendanceRecord::where('attendance_date', $selectedDate)->where('status', 'late')->count(),
            'absent' => AttendanceRecord::where('attendance_date', $selectedDate)->where('status', 'absent')->count(),
        ];

        return view('attendance.index', compact(
            'records',
            'departments',
            'employees',
            'defaultShifts',
            'selectedDate',
            'departmentId',
            'status',
            'search',
            'stats'
        ));
    }

    public function processCheckInOut(CheckInOutDemoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $employeeId = $data['employee_id'];
        $date = $data['attendance_date'];
        $type = $data['type'];
        $timeStr = $data['time'] ?? now()->format('H:i');
        $location = $data['location'] ?? 'Kantor Pusat SIMPEG IRNIS (Demo Web)';
        $notes = $data['notes'] ?? null;

        $employee = Employee::findOrFail($employeeId);

        // Find assigned shift or fallback to first active shift
        $scheduled = EmployeeShiftSchedule::where('employee_id', $employeeId)
            ->where('schedule_date', $date)
            ->first();

        $shift = $scheduled?->shift ?? Shift::where('is_active', true)->first();

        $record = DB::transaction(function () use ($employee, $shift, $date, $type, $timeStr, $location, $notes) {
            $formattedDate = Carbon::parse($date)->toDateString();
            $att = AttendanceRecord::where('employee_id', $employee->id)
                ->whereDate('attendance_date', $formattedDate)
                ->first();

            if (! $att) {
                $att = new AttendanceRecord([
                    'employee_id' => $employee->id,
                    'attendance_date' => $formattedDate,
                ]);
            }

            $att->shift_id = $att->shift_id ?? $shift?->id;

            if ($type === 'check_in') {
                $att->check_in_time = $timeStr;
                $att->check_in_location = $location;

                // Hitung keterlambatan jika ada shift
                if ($shift && $shift->start_time) {
                    $shiftStart = Carbon::createFromFormat('H:i', substr($shift->start_time, 0, 5));
                    $actualIn = Carbon::createFromFormat('H:i', substr($timeStr, 0, 5));

                    if ($actualIn->greaterThan($shiftStart)) {
                        $att->late_minutes = abs($actualIn->diffInMinutes($shiftStart, false));
                        $att->status = 'late';
                    } else {
                        $att->late_minutes = 0;
                        $att->status = 'present';
                    }
                } else {
                    $att->status = 'present';
                }
            } elseif ($type === 'check_out') {
                $att->check_out_time = $timeStr;
                $att->check_out_location = $location;

                // Hitung pulang cepat
                if ($shift && $shift->end_time) {
                    $shiftEnd = Carbon::createFromFormat('H:i', substr($shift->end_time, 0, 5));
                    $actualOut = Carbon::createFromFormat('H:i', substr($timeStr, 0, 5));

                    if ($actualOut->lessThan($shiftEnd) && $att->status !== 'late') {
                        $att->early_leave_minutes = abs($shiftEnd->diffInMinutes($actualOut, false));
                        $att->status = 'early_leave';
                    }
                }

                // Hitung jam kerja
                if ($att->check_in_time) {
                    $in = Carbon::createFromFormat('H:i', substr($att->check_in_time, 0, 5));
                    $out = Carbon::createFromFormat('H:i', substr($timeStr, 0, 5));
                    $diffMin = abs($out->diffInMinutes($in, false));
                    $att->work_hours_minutes = max(0, $diffMin - ($shift?->break_minutes ?? 0));
                }
            }

            if ($notes) {
                $att->notes = $notes;
            }

            $att->save();

            return $att;
        });

        $actionLabel = $type === 'check_in' ? 'Check-In' : 'Check-Out';
        $this->auditLog->record(
            $request->user(),
            'attendance.check_demo',
            "Melakukan demo {$actionLabel} untuk pegawai {$employee->full_name} pada {$date} ({$timeStr}).",
            $record
        );

        return redirect()
            ->route('attendance.index', ['date' => $date])
            ->with('success', "{$actionLabel} berhasil dicatat untuk {$employee->full_name} pukul {$timeStr}.");
    }
}
