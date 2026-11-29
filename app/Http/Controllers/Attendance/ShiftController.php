<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shift\StoreHolidayRequest;
use App\Http\Requests\Shift\StoreShiftRequest;
use App\Models\HolidayCalendar;
use App\Models\Shift;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $shifts = Shift::orderBy('start_time')->get();

        $selectedMonth = $request->query('month', now()->format('Y-m'));
        $startOfMonth = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $endOfMonth = (clone $startOfMonth)->endOfMonth();

        $holidays = HolidayCalendar::whereBetween('holiday_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->orderBy('holiday_date')
            ->get();

        return view('shifts.index', compact('shifts', 'holidays', 'selectedMonth', 'startOfMonth', 'endOfMonth'));
    }

    public function store(StoreShiftRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_night_shift'] = $request->boolean('is_night_shift');
        $data['color'] = $data['color'] ?? '#0d6efd';
        $data['is_active'] = true;

        $shift = Shift::create($data);

        $this->auditLog->record(
            $request->user(),
            'shift.created',
            "Membuat master shift baru {$shift->code} - {$shift->name} ({$shift->start_time} - {$shift->end_time}).",
            $shift
        );

        return redirect()
            ->route('shifts.index')
            ->with('success', "Master Shift {$shift->name} ({$shift->code}) berhasil ditambahkan.");
    }

    public function toggleStatus(Request $request, Shift $shift): RedirectResponse
    {
        $shift->update([
            'is_active' => ! $shift->is_active,
        ]);

        $this->auditLog->record(
            $request->user(),
            'shift.status_toggled',
            "Mengubah status master shift {$shift->code} menjadi " . ($shift->is_active ? 'Aktif' : 'Nonaktif') . ".",
            $shift
        );

        return back()->with('success', "Status shift {$shift->name} berhasil diperbarui.");
    }

    public function storeHoliday(StoreHolidayRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $holiday = HolidayCalendar::create($data);

        $this->auditLog->record(
            $request->user(),
            'holiday.created',
            "Menambahkan hari libur kalender {$holiday->holiday_date->format('d/m/Y')} - {$holiday->name}.",
            $holiday
        );

        return redirect()
            ->route('shifts.index', ['month' => $holiday->holiday_date->format('Y-m')])
            ->with('success', "Hari libur {$holiday->name} ({$holiday->holiday_date->format('d/m/Y')}) berhasil ditambahkan.");
    }
}
