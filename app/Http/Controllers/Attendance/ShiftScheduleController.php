<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shift\AssignShiftScheduleRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeShiftSchedule;
use App\Models\Shift;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShiftScheduleController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $startDateStr = $request->query('start_date', now()->startOfWeek()->toDateString());
        $startDate = Carbon::parse($startDateStr);
        $endDate = (clone $startDate)->addDays(6);

        $departmentId = $request->query('department_id');

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $shifts = Shift::where('is_active', true)->orderBy('name')->get();

        $employeeQuery = Employee::active()->with(['department', 'position']);
        if ($departmentId) {
            $employeeQuery->where('department_id', $departmentId);
        }

        $employees = $employeeQuery->orderBy('full_name')->paginate(15)->withQueryString();

        $employeeIds = $employees->pluck('id')->toArray();

        $schedules = EmployeeShiftSchedule::with('shift')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('schedule_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->groupBy(fn ($item) => $item->employee_id . '_' . $item->schedule_date->toDateString());

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $days[] = (clone $startDate)->addDays($i);
        }

        return view('shifts.roster', compact(
            'employees',
            'departments',
            'shifts',
            'startDate',
            'endDate',
            'days',
            'schedules',
            'departmentId'
        ));
    }

    public function assign(AssignShiftScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $employeeIds = $data['employee_ids'];
        $startDate = Carbon::parse($data['start_date']);
        $endDate = Carbon::parse($data['end_date']);
        $isDayOff = $request->boolean('is_day_off');
        $shiftId = $isDayOff ? null : ($data['shift_id'] ?? null);
        $daysOfWeek = $data['days_of_week'] ?? [1, 2, 3, 4, 5]; // Default Mon-Fri if not specified

        $period = CarbonPeriod::create($startDate, $endDate);

        $countAssigned = 0;

        DB::transaction(function () use ($period, $employeeIds, $daysOfWeek, $isDayOff, $shiftId, $data, &$countAssigned) {
            foreach ($period as $date) {
                // If days_of_week filter provided, check if date dayOfWeek matches
                if (!empty($daysOfWeek) && !in_array($date->dayOfWeek, $daysOfWeek)) {
                    continue;
                }

                foreach ($employeeIds as $empId) {
                    EmployeeShiftSchedule::updateOrCreate(
                        [
                            'employee_id' => $empId,
                            'schedule_date' => $date->toDateString(),
                        ],
                        [
                            'shift_id' => $shiftId,
                            'is_day_off' => $isDayOff,
                            'notes' => $data['notes'] ?? null,
                        ]
                    );
                    $countAssigned++;
                }
            }
        });

        $this->auditLog->record(
            $request->user(),
            'shift.schedule_assigned',
            "Menugaskan roster shift untuk " . count($employeeIds) . " pegawai periode {$data['start_date']} s/d {$data['end_date']} ($countAssigned jadwal diupdate)."
        );

        return redirect()
            ->route('shifts.roster.index', [
                'start_date' => $startDate->startOfWeek()->toDateString(),
            ])
            ->with('success', "Penugasan jadwal shift ($countAssigned slot) berhasil disimpan.");
    }
}
