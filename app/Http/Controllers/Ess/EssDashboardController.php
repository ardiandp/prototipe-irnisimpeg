<?php

namespace App\Http\Controllers\Ess;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\EmployeeShiftSchedule;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EssDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $employee = $user?->employee;

        // Jika user belum ditautkan dengan data pegawai (contohnya superadmin murni tanpa profil pegawai)
        // Ambil data pegawai fallback (contoh: pegawai pertama) agar tampilan demo tetap kaya dan tidak error
        if (! $employee) {
            $employee = Employee::with([
                'department',
                'position',
                'branch',
                'manager',
                'jobGrade',
            ])->first();
        } else {
            $employee->load([
                'department',
                'position',
                'branch',
                'manager',
                'jobGrade',
            ]);
        }

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 1. Jadwal Shift Hari Ini
        $todaySchedule = null;
        if ($employee) {
            $todaySchedule = EmployeeShiftSchedule::where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->with('shift')
                ->first();
        }

        // 2. Presensi Hari Ini
        $todayAttendance = null;
        if ($employee) {
            $todayAttendance = AttendanceRecord::where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->first();
        }

        // 3. Saldo Cuti Aktif
        $leaveBalances = collect();
        if ($employee) {
            $leaveBalances = EmployeeLeaveBalance::where('employee_id', $employee->id)
                ->with('leaveType')
                ->get();
        }

        // 4. Ringkasan Pengajuan Terakhir Pegawai (Cuti, Lembur)
        $recentLeaveRequests = collect();
        $recentOvertimeRequests = collect();
        if ($employee) {
            $recentLeaveRequests = LeaveRequest::where('employee_id', $employee->id)
                ->with('leaveType')
                ->orderByDesc('id')
                ->take(5)
                ->get();

            $recentOvertimeRequests = OvertimeRequest::where('employee_id', $employee->id)
                ->orderByDesc('id')
                ->take(5)
                ->get();
        }

        // 5. Statistik Kehadiran Bulan Berjalan
        $monthlyAttendanceStats = [
            'present' => 0,
            'late' => 0,
            'leave' => 0,
            'absent' => 0,
        ];

        if ($employee) {
            $monthlyRecords = AttendanceRecord::where('employee_id', $employee->id)
                ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->get();

            $monthlyAttendanceStats['present'] = $monthlyRecords->whereIn('status', ['present', 'on_time'])->count();
            $monthlyAttendanceStats['late'] = $monthlyRecords->where('status', 'late')->count();
            $monthlyAttendanceStats['leave'] = $monthlyRecords->whereIn('status', ['leave', 'permit', 'sick'])->count();
            $monthlyAttendanceStats['absent'] = $monthlyRecords->where('status', 'absent')->count();
        }

        // 6. Aset yang Dipegang
        $assignedAssets = collect();
        if ($employee) {
            $assignedAssets = $employee->assignedAssets()->with('category')->get();
        }

        // 7. Notifikasi In-App Belum Dibaca
        $unreadNotifications = $user->appNotifications()->whereNull('read_at')->take(5)->get();

        return view('ess.dashboard', compact(
            'employee',
            'todaySchedule',
            'todayAttendance',
            'leaveBalances',
            'recentLeaveRequests',
            'recentOvertimeRequests',
            'monthlyAttendanceStats',
            'assignedAssets',
            'unreadNotifications'
        ));
    }
}
