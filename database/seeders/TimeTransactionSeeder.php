<?php

namespace Database\Seeders;

use App\Models\ApprovalRequest;
use App\Models\AttendanceCorrection;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\EmployeeShiftSchedule;
use App\Models\HolidayCalendar;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\OvertimeRequest;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimeTransactionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Master Shifts
        $shiftsData = [
            [
                'code' => 'SH-NORM',
                'name' => 'Normal Office (08:00 - 17:00)',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'break_minutes' => 60,
                'is_night_shift' => false,
                'color' => '#0d6efd',
                'description' => 'Shift kerja standar hari Senin - Jumat',
                'is_active' => true,
            ],
            [
                'code' => 'SH-PAGI',
                'name' => 'Shift Pagi (07:00 - 15:30)',
                'start_time' => '07:00:00',
                'end_time' => '15:30:00',
                'break_minutes' => 60,
                'is_night_shift' => false,
                'color' => '#198754',
                'description' => 'Shift operasional pagi produksi dan warehouse',
                'is_active' => true,
            ],
            [
                'code' => 'SH-SIANG',
                'name' => 'Shift Siang (15:00 - 23:30)',
                'start_time' => '15:00:00',
                'end_time' => '23:30:00',
                'break_minutes' => 60,
                'is_night_shift' => false,
                'color' => '#fd7e14',
                'description' => 'Shift operasional siang produksi dan warehouse',
                'is_active' => true,
            ],
            [
                'code' => 'SH-MALAM',
                'name' => 'Shift Malam (23:00 - 07:00)',
                'start_time' => '23:00:00',
                'end_time' => '07:00:00',
                'break_minutes' => 60,
                'is_night_shift' => true,
                'color' => '#6f42c1',
                'description' => 'Shift operasional malam fasilitas & security',
                'is_active' => true,
            ],
        ];

        $shifts = [];
        foreach ($shiftsData as $s) {
            $shifts[$s['code']] = Shift::updateOrCreate(['code' => $s['code']], $s);
        }

        // 2. Seed Master Holiday Calendar
        $holidaysData = [
            ['holiday_date' => '2026-08-17', 'name' => 'Hari Kemerdekaan Republik Indonesia', 'type' => 'national_holiday', 'description' => 'Libur Nasional'],
            ['holiday_date' => '2026-09-05', 'name' => 'Maulid Nabi Muhammad SAW', 'type' => 'national_holiday', 'description' => 'Libur Nasional'],
            ['holiday_date' => '2026-10-28', 'name' => 'Hari Sumpah Pemuda (Company Holiday)', 'type' => 'company_holiday', 'description' => 'Hari Libur Bersama Perusahaan IRNIS'],
            ['holiday_date' => '2026-11-10', 'name' => 'Hari Pahlawan Nasional', 'type' => 'national_holiday', 'description' => 'Peringatan Hari Pahlawan'],
            ['holiday_date' => '2026-12-25', 'name' => 'Hari Raya Natal', 'type' => 'national_holiday', 'description' => 'Libur Nasional'],
        ];

        $holidayDates = [];
        foreach ($holidaysData as $h) {
            $existingHoliday = HolidayCalendar::whereDate('holiday_date', $h['holiday_date'])->first();
            if ($existingHoliday) {
                $existingHoliday->update($h);
            } else {
                HolidayCalendar::create($h);
            }
            $holidayDates[] = $h['holiday_date'];
        }

        // 3. Seed Master Leave Types
        $leaveTypesData = [
            [
                'code' => 'CT-TAHUNAN',
                'name' => 'Cuti Tahunan',
                'default_quota' => 12,
                'is_paid' => true,
                'requires_attachment' => false,
                'description' => 'Hak cuti tahunan reguler bagi seluruh pegawai tetap dan kontrak.',
                'is_active' => true,
            ],
            [
                'code' => 'CT-SAKIT',
                'name' => 'Cuti Sakit',
                'default_quota' => 14,
                'is_paid' => true,
                'requires_attachment' => true,
                'description' => 'Izin tidak masuk kerja karena sakit dengan surat keterangan dokter.',
                'is_active' => true,
            ],
            [
                'code' => 'CT-MELAHIRKAN',
                'name' => 'Cuti Melahirkan',
                'default_quota' => 90,
                'is_paid' => true,
                'requires_attachment' => true,
                'description' => 'Hak cuti bersalin bagi karyawati hingga 3 bulan.',
                'is_active' => true,
            ],
            [
                'code' => 'CT-BESAR',
                'name' => 'Cuti Besar / Ibadah',
                'default_quota' => 30,
                'is_paid' => true,
                'requires_attachment' => true,
                'description' => 'Cuti ibadah keagamaan (Haji / Umroh / Ziarah rohani).',
                'is_active' => true,
            ],
            [
                'code' => 'CT-KHUSUS',
                'name' => 'Cuti Khusus / Alasan Penting',
                'default_quota' => 3,
                'is_paid' => true,
                'requires_attachment' => false,
                'description' => 'Izin keperluan menikah, keluarga inti berduka, atau khitanan.',
                'is_active' => true,
            ],
        ];

        $leaveTypes = [];
        foreach ($leaveTypesData as $lt) {
            $leaveTypes[$lt['code']] = LeaveType::updateOrCreate(['code' => $lt['code']], $lt);
        }

        // 4. Seed Leave Balances for all active employees for year 2026
        $activeEmployees = Employee::where('is_active', true)->with(['user', 'department', 'manager.user'])->get();
        $currentYear = 2026;

        foreach ($activeEmployees as $emp) {
            foreach ($leaveTypes as $code => $lt) {
                EmployeeLeaveBalance::firstOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'leave_type_id' => $lt->id,
                        'year' => $currentYear,
                    ],
                    [
                        'beginning_balance' => $lt->default_quota,
                        'used_balance' => 0,
                        'remaining_balance' => $lt->default_quota,
                    ]
                );
            }
        }

        // 5. Select 30 representative employees (all demo accounts + department staff)
        $demoEmployees = $activeEmployees->take(30);

        // Date range: 75 days (approx 2.5 months) up to today
        $totalDays = 75;
        $endDate = Carbon::today();
        $startDate = (clone $endDate)->subDays($totalDays - 1);

        $adminUser = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->first() ?? $adminUser;
        $hrManagerUser = User::where('email', 'hr.manager@simpeg-irnis.test')->first() ?? $adminUser;

        DB::transaction(function () use (
            $demoEmployees,
            $shifts,
            $holidayDates,
            $startDate,
            $endDate
        ) {
            $cursorDate = clone $startDate;

            while ($cursorDate->lte($endDate)) {
                $dateStr = $cursorDate->toDateString();
                $isWeekend = $cursorDate->isWeekend();
                $isHoliday = in_array($dateStr, $holidayDates, true);
                $dayOfYear = $cursorDate->dayOfYear;

                foreach ($demoEmployees as $emp) {
                    $deptCode = $emp->department?->code ?? 'IT';

                    // 1) Employee Shift Schedule
                    $existingSched = EmployeeShiftSchedule::where('employee_id', $emp->id)
                        ->whereDate('schedule_date', $dateStr)
                        ->first();

                    // 2) Attendance Record
                    $existingAtt = AttendanceRecord::where('employee_id', $emp->id)
                        ->whereDate('attendance_date', $dateStr)
                        ->first();

                    if ($isWeekend || $isHoliday) {
                        $schedPayload = [
                            'shift_id' => null,
                            'is_day_off' => true,
                            'notes' => $isHoliday ? 'Libur Nasional / Hari Libur Bersama' : 'Off Akhir Pekan',
                        ];

                        if ($existingSched) {
                            $existingSched->update($schedPayload);
                        } else {
                            EmployeeShiftSchedule::create(array_merge([
                                'employee_id' => $emp->id,
                                'schedule_date' => $dateStr,
                            ], $schedPayload));
                        }

                        $attPayload = [
                            'shift_id' => null,
                            'check_in_time' => null,
                            'check_out_time' => null,
                            'status' => 'day_off',
                            'late_minutes' => 0,
                            'early_leave_minutes' => 0,
                            'work_hours_minutes' => 0,
                            'notes' => $isHoliday ? 'Libur Nasional' : 'Hari Libur',
                        ];

                        if ($existingAtt) {
                            $existingAtt->update($attPayload);
                        } else {
                            AttendanceRecord::create(array_merge([
                                'employee_id' => $emp->id,
                                'attendance_date' => $dateStr,
                            ], $attPayload));
                        }
                    } else {
                        // Workday
                        $assignedShift = in_array($deptCode, ['PRD', 'WHS'], true)
                            ? ($dayOfYear % 2 === 0 ? $shifts['SH-PAGI'] : $shifts['SH-SIANG'])
                            : $shifts['SH-NORM'];

                        $schedPayload = [
                            'shift_id' => $assignedShift->id,
                            'is_day_off' => false,
                            'notes' => 'Jadwal Kerja Reguler',
                        ];

                        if ($existingSched) {
                            $existingSched->update($schedPayload);
                        } else {
                            EmployeeShiftSchedule::create(array_merge([
                                'employee_id' => $emp->id,
                                'schedule_date' => $dateStr,
                            ], $schedPayload));
                        }

                        // Deterministic pseudo-random variation
                        $hashVal = ($emp->id * 37 + $dayOfYear * 13) % 100;

                        if ($hashVal < 80) {
                            // Present: on time
                            $checkIn = Carbon::parse($assignedShift->start_time)->subMinutes(($hashVal % 15) + 2)->toTimeString();
                            $checkOut = Carbon::parse($assignedShift->end_time)->addMinutes(($hashVal % 20) + 5)->toTimeString();

                            $attPayload = [
                                'shift_id' => $assignedShift->id,
                                'check_in_time' => $checkIn,
                                'check_out_time' => $checkOut,
                                'status' => 'present',
                                'late_minutes' => 0,
                                'early_leave_minutes' => 0,
                                'work_hours_minutes' => 480,
                                'check_in_location' => 'Kantor - Presensi Biometrik Utama',
                                'check_out_location' => 'Kantor - Presensi Biometrik Utama',
                                'notes' => 'Hadir tepat waktu',
                            ];
                        } elseif ($hashVal < 89) {
                            // Late: 10 - 40 minutes late
                            $lateMin = ($hashVal % 30) + 10;
                            $checkIn = Carbon::parse($assignedShift->start_time)->addMinutes($lateMin)->toTimeString();
                            $checkOut = Carbon::parse($assignedShift->end_time)->addMinutes(10)->toTimeString();

                            $attPayload = [
                                'shift_id' => $assignedShift->id,
                                'check_in_time' => $checkIn,
                                'check_out_time' => $checkOut,
                                'status' => 'late',
                                'late_minutes' => $lateMin,
                                'early_leave_minutes' => 0,
                                'work_hours_minutes' => max(0, 480 - $lateMin),
                                'check_in_location' => 'Kantor - Biometrik Lobby',
                                'check_out_location' => 'Kantor - Biometrik Lobby',
                                'notes' => 'Keterlambatan karena kemacetan lalu lintas',
                            ];
                        } elseif ($hashVal < 93) {
                            // Early Leave: pulang 30 - 60 menit lebih cepat
                            $earlyMin = ($hashVal % 30) + 30;
                            $checkIn = Carbon::parse($assignedShift->start_time)->subMinutes(5)->toTimeString();
                            $checkOut = Carbon::parse($assignedShift->end_time)->subMinutes($earlyMin)->toTimeString();

                            $attPayload = [
                                'shift_id' => $assignedShift->id,
                                'check_in_time' => $checkIn,
                                'check_out_time' => $checkOut,
                                'status' => 'early_leave',
                                'late_minutes' => 0,
                                'early_leave_minutes' => $earlyMin,
                                'work_hours_minutes' => max(0, 480 - $earlyMin),
                                'check_in_location' => 'Kantor - Biometrik Lobby',
                                'check_out_location' => 'Kantor - Biometrik Lobby',
                                'notes' => 'Pulang lebih awal dengan izin pimpinan',
                            ];
                        } elseif ($hashVal < 96) {
                            // Absent: Alpha
                            $attPayload = [
                                'shift_id' => $assignedShift->id,
                                'check_in_time' => null,
                                'check_out_time' => null,
                                'status' => 'absent',
                                'late_minutes' => 0,
                                'early_leave_minutes' => 0,
                                'work_hours_minutes' => 0,
                                'notes' => 'Tidak hadir tanpa keterangan',
                            ];
                        } else {
                            // On Leave: Cuti
                            $attPayload = [
                                'shift_id' => $assignedShift->id,
                                'check_in_time' => null,
                                'check_out_time' => null,
                                'status' => 'on_leave',
                                'late_minutes' => 0,
                                'early_leave_minutes' => 0,
                                'work_hours_minutes' => 0,
                                'notes' => 'Cuti Resmi',
                            ];
                        }

                        if ($existingAtt) {
                            $existingAtt->update($attPayload);
                        } else {
                            AttendanceRecord::create(array_merge([
                                'employee_id' => $emp->id,
                                'attendance_date' => $dateStr,
                            ], $attPayload));
                        }
                    }
                }

                $cursorDate->addDay();
            }
        });

        // 6. Seed Realistic Historical Leave Requests & Update Balances
        $demoStaff = Employee::where('email', 'employee@simpeg-irnis.test')->first() ?? $demoEmployees->first();
        $hrStaff = Employee::where('email', 'hr.staff@simpeg-irnis.test')->first() ?? $demoEmployees->get(1);

        $leavesSeedSpec = [
            [
                'employee' => $demoStaff,
                'leave_type' => $leaveTypes['CT-TAHUNAN'],
                'start_date' => Carbon::today()->subDays(40)->toDateString(),
                'end_date' => Carbon::today()->subDays(39)->toDateString(),
                'duration_days' => 2,
                'reason' => 'Keperluan keluarga di luar kota',
                'status' => 'approved',
                'approver' => $managerUser,
            ],
            [
                'employee' => $demoStaff,
                'leave_type' => $leaveTypes['CT-SAKIT'],
                'start_date' => Carbon::today()->subDays(20)->toDateString(),
                'end_date' => Carbon::today()->subDays(20)->toDateString(),
                'duration_days' => 1,
                'reason' => 'Demam dan flu berat, istirahat dokter',
                'status' => 'approved',
                'approver' => $managerUser,
            ],
            [
                'employee' => $demoStaff,
                'leave_type' => $leaveTypes['CT-TAHUNAN'],
                'start_date' => Carbon::today()->addDays(5)->toDateString(),
                'end_date' => Carbon::today()->addDays(6)->toDateString(),
                'duration_days' => 2,
                'reason' => 'Liburan keluarga akhir pekan panjang',
                'status' => 'pending',
                'approver' => $managerUser,
            ],
            [
                'employee' => $hrStaff,
                'leave_type' => $leaveTypes['CT-KHUSUS'],
                'start_date' => Carbon::today()->subDays(12)->toDateString(),
                'end_date' => Carbon::today()->subDays(11)->toDateString(),
                'duration_days' => 2,
                'reason' => 'Menghadiri pernikahan saudara kandung',
                'status' => 'approved',
                'approver' => $hrManagerUser,
            ],
            [
                'employee' => $hrStaff,
                'leave_type' => $leaveTypes['CT-TAHUNAN'],
                'start_date' => Carbon::today()->subDays(50)->toDateString(),
                'end_date' => Carbon::today()->subDays(48)->toDateString(),
                'duration_days' => 3,
                'reason' => 'Cuti rekreasi tahunan',
                'status' => 'rejected',
                'approver' => $hrManagerUser,
            ],
        ];

        foreach ($leavesSeedSpec as $spec) {
            $existingLeave = LeaveRequest::where('employee_id', $spec['employee']->id)
                ->whereDate('start_date', $spec['start_date'])
                ->first();

            $leavePayload = [
                'leave_type_id' => $spec['leave_type']->id,
                'end_date' => $spec['end_date'],
                'duration_days' => $spec['duration_days'],
                'reason' => $spec['reason'],
                'status' => $spec['status'],
                'requested_by_user_id' => $spec['employee']->user_id ?? $adminUser->id,
            ];

            if ($existingLeave) {
                $existingLeave->update($leavePayload);
                $leaveReq = $existingLeave;
            } else {
                $leaveReq = LeaveRequest::create(array_merge([
                    'employee_id' => $spec['employee']->id,
                    'start_date' => $spec['start_date'],
                ], $leavePayload));
            }

            // If approved, deduct balance
            if ($spec['status'] === 'approved') {
                $bal = EmployeeLeaveBalance::firstOrCreate(
                    [
                        'employee_id' => $spec['employee']->id,
                        'leave_type_id' => $spec['leave_type']->id,
                        'year' => $currentYear,
                    ],
                    [
                        'beginning_balance' => $spec['leave_type']->default_quota,
                        'used_balance' => 0,
                        'remaining_balance' => $spec['leave_type']->default_quota,
                    ]
                );

                if ($bal->used_balance < $bal->beginning_balance) {
                    $bal->increment('used_balance', $spec['duration_days']);
                    $bal->decrement('remaining_balance', $spec['duration_days']);
                }
            }

            // Sync with ApprovalRequest
            ApprovalRequest::updateOrCreate(
                [
                    'request_type' => 'leave_request',
                    'requestable_type' => LeaveRequest::class,
                    'requestable_id' => $leaveReq->id,
                ],
                [
                    'title' => "Pengajuan Cuti ({$spec['leave_type']->name}) - {$spec['employee']->full_name}",
                    'description' => "Pengajuan cuti {$spec['duration_days']} hari ({$spec['start_date']} s/d {$spec['end_date']}). Alasan: {$spec['reason']}",
                    'status' => $spec['status'],
                    'requester_user_id' => $spec['employee']->user_id ?? $adminUser->id,
                    'requester_employee_id' => $spec['employee']->id,
                    'department_id' => $spec['employee']->department_id,
                    'approver_user_id' => $spec['approver']->id,
                    'submitted_at' => Carbon::parse($spec['start_date'])->subDays(3),
                    'decided_at' => $spec['status'] !== 'pending' ? Carbon::parse($spec['start_date'])->subDays(2) : null,
                    'decision_notes' => $spec['status'] === 'approved' ? 'Disetujui sesuai kuota cuti' : ($spec['status'] === 'rejected' ? 'Mohon jadwal ulang karena beban kerja tim tinggi' : null),
                ]
            );
        }

        // 7. Seed Attendance Corrections
        $correctionDates = [
            [
                'employee' => $demoStaff,
                'date' => Carbon::today()->subDays(3)->toDateString(),
                'orig_in' => '07:55:00',
                'orig_out' => null,
                'corr_in' => '07:55:00',
                'corr_out' => '17:15:00',
                'reason' => 'Lupa tap-out saat pulang karena terburu-buru dinas',
                'status' => 'pending',
                'approver' => $managerUser,
            ],
            [
                'employee' => $demoStaff,
                'date' => Carbon::today()->subDays(25)->toDateString(),
                'orig_in' => null,
                'orig_out' => null,
                'corr_in' => '08:00:00',
                'corr_out' => '17:05:00',
                'reason' => 'Mesin biometrik lobby sempat offline di pagi hari',
                'status' => 'approved',
                'approver' => $managerUser,
            ],
            [
                'employee' => $hrStaff,
                'date' => Carbon::today()->subDays(15)->toDateString(),
                'orig_in' => '08:45:00',
                'orig_out' => '17:00:00',
                'corr_in' => '08:00:00',
                'corr_out' => '17:00:00',
                'reason' => 'Penyesuaian jam hadir dinas koordinasi cabang',
                'status' => 'rejected',
                'approver' => $hrManagerUser,
            ],
        ];

        foreach ($correctionDates as $c) {
            $existingCorr = AttendanceCorrection::where('employee_id', $c['employee']->id)
                ->whereDate('attendance_date', $c['date'])
                ->first();

            $corrPayload = [
                'original_check_in' => $c['orig_in'],
                'original_check_out' => $c['orig_out'],
                'corrected_check_in' => $c['corr_in'],
                'corrected_check_out' => $c['corr_out'],
                'reason' => $c['reason'],
                'status' => $c['status'],
                'requested_by_user_id' => $c['employee']->user_id ?? $adminUser->id,
            ];

            if ($existingCorr) {
                $existingCorr->update($corrPayload);
                $correction = $existingCorr;
            } else {
                $correction = AttendanceCorrection::create(array_merge([
                    'employee_id' => $c['employee']->id,
                    'attendance_date' => $c['date'],
                ], $corrPayload));
            }

            // Sync with ApprovalRequest
            ApprovalRequest::updateOrCreate(
                [
                    'request_type' => 'attendance_correction',
                    'requestable_type' => AttendanceCorrection::class,
                    'requestable_id' => $correction->id,
                ],
                [
                    'title' => "Koreksi Absensi - {$c['employee']->full_name} ({$c['date']})",
                    'description' => "Pengajuan koreksi presensi: {$c['reason']}",
                    'status' => $c['status'],
                    'requester_user_id' => $c['employee']->user_id ?? $adminUser->id,
                    'requester_employee_id' => $c['employee']->id,
                    'department_id' => $c['employee']->department_id,
                    'approver_user_id' => $c['approver']->id,
                    'submitted_at' => Carbon::parse($c['date'])->addDay(),
                    'decided_at' => $c['status'] !== 'pending' ? Carbon::parse($c['date'])->addDays(2) : null,
                    'decision_notes' => $c['status'] === 'approved' ? 'Koreksi diverifikasi dan disetujui' : ($c['status'] === 'rejected' ? 'Data tidak sesuai log access door' : null),
                ]
            );
        }

        // 8. Seed Overtime Requests
        $overtimeData = [
            [
                'employee' => $demoStaff,
                'date' => Carbon::today()->subDays(5)->toDateString(),
                'start_time' => '17:30:00',
                'end_time' => '20:30:00',
                'duration_minutes' => 180,
                'rate_multiplier' => 1.5,
                'simulated_amount' => 225000,
                'task_description' => 'Deploy hotfix modul absensi dan pengujian integrasi database',
                'status' => 'approved',
                'approver' => $managerUser,
            ],
            [
                'employee' => $demoStaff,
                'date' => Carbon::today()->subDays(1)->toDateString(),
                'start_time' => '17:30:00',
                'end_time' => '19:30:00',
                'duration_minutes' => 120,
                'rate_multiplier' => 1.5,
                'simulated_amount' => 150000,
                'task_description' => 'Pendampingan live demo sistem SIMPEG kepada tim operasional',
                'status' => 'pending',
                'approver' => $managerUser,
            ],
            [
                'employee' => $hrStaff,
                'date' => Carbon::today()->subDays(8)->toDateString(),
                'start_time' => '17:30:00',
                'end_time' => '21:30:00',
                'duration_minutes' => 240,
                'rate_multiplier' => 2.0,
                'simulated_amount' => 360000,
                'task_description' => 'Rekapitulasi berkas calon pegawai dan verifikasi dokumen massal',
                'status' => 'approved',
                'approver' => $hrManagerUser,
            ],
            [
                'employee' => $hrStaff,
                'date' => Carbon::today()->subDays(18)->toDateString(),
                'start_time' => '17:30:00',
                'end_time' => '19:00:00',
                'duration_minutes' => 90,
                'rate_multiplier' => 1.5,
                'simulated_amount' => 112500,
                'task_description' => 'Penyusunan draft laporan KPI triwulan',
                'status' => 'rejected',
                'approver' => $hrManagerUser,
            ],
        ];

        foreach ($overtimeData as $ot) {
            $existingOt = OvertimeRequest::where('employee_id', $ot['employee']->id)
                ->whereDate('overtime_date', $ot['date'])
                ->first();

            $otPayload = [
                'start_time' => $ot['start_time'],
                'end_time' => $ot['end_time'],
                'duration_minutes' => $ot['duration_minutes'],
                'simulated_rate_multiplier' => $ot['rate_multiplier'],
                'simulated_amount' => $ot['simulated_amount'],
                'task_description' => $ot['task_description'],
                'status' => $ot['status'],
                'requested_by_user_id' => $ot['employee']->user_id ?? $adminUser->id,
            ];

            if ($existingOt) {
                $existingOt->update($otPayload);
                $overtimeReq = $existingOt;
            } else {
                $overtimeReq = OvertimeRequest::create(array_merge([
                    'employee_id' => $ot['employee']->id,
                    'overtime_date' => $ot['date'],
                ], $otPayload));
            }

            // Sync with ApprovalRequest
            ApprovalRequest::updateOrCreate(
                [
                    'request_type' => 'overtime_request',
                    'requestable_type' => OvertimeRequest::class,
                    'requestable_id' => $overtimeReq->id,
                ],
                [
                    'title' => "Pengajuan Lembur - {$ot['employee']->full_name} ({$ot['date']})",
                    'description' => "Pengajuan lembur {$ot['duration_minutes']} menit ({$ot['start_time']} - {$ot['end_time']}). Tugas: {$ot['task_description']}",
                    'status' => $ot['status'],
                    'requester_user_id' => $ot['employee']->user_id ?? $adminUser->id,
                    'requester_employee_id' => $ot['employee']->id,
                    'department_id' => $ot['employee']->department_id,
                    'approver_user_id' => $ot['approver']->id,
                    'submitted_at' => Carbon::parse($ot['date'])->subHours(2),
                    'decided_at' => $ot['status'] !== 'pending' ? Carbon::parse($ot['date'])->addHours(4) : null,
                    'decision_notes' => $ot['status'] === 'approved' ? 'Disetujui untuk lembur penyelesaian tugas kritis' : ($ot['status'] === 'rejected' ? 'Pekerjaan dapat dilanjutkan pada jam kerja reguler' : null),
                ]
            );
        }
    }
}
