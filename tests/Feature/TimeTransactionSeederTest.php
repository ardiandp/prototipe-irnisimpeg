<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\AttendanceCorrection;
use App\Models\AttendanceRecord;
use App\Models\EmployeeLeaveBalance;
use App\Models\EmployeeShiftSchedule;
use App\Models\HolidayCalendar;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\OvertimeRequest;
use App\Models\Shift;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\TimeTransactionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimeTransactionSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
        ]);
    }

    public function test_time_transaction_seeder_populates_expected_domain_records(): void
    {
        $this->seed(TimeTransactionSeeder::class);

        // 1. Shifts
        $this->assertGreaterThanOrEqual(4, Shift::count());
        $this->assertDatabaseHas('shifts', ['code' => 'SH-NORM']);
        $this->assertDatabaseHas('shifts', ['code' => 'SH-PAGI']);
        $this->assertDatabaseHas('shifts', ['code' => 'SH-SIANG']);
        $this->assertDatabaseHas('shifts', ['code' => 'SH-MALAM']);

        // 2. Holidays
        $this->assertGreaterThanOrEqual(5, HolidayCalendar::count());

        // 3. Leave Types & Balances
        $this->assertGreaterThanOrEqual(5, LeaveType::count());
        $this->assertDatabaseHas('leave_types', ['code' => 'CT-TAHUNAN']);
        $this->assertGreaterThan(0, EmployeeLeaveBalance::count());

        // 4. Shift Schedules & Attendance Records
        $this->assertGreaterThan(500, EmployeeShiftSchedule::count());
        $this->assertGreaterThan(500, AttendanceRecord::count());

        // Verify status variety
        $this->assertTrue(AttendanceRecord::where('status', 'present')->exists());
        $this->assertTrue(AttendanceRecord::where('status', 'day_off')->exists());
        $this->assertTrue(AttendanceRecord::where('status', 'late')->exists());
        $this->assertTrue(AttendanceRecord::where('status', 'early_leave')->exists());

        // 5. Leave Requests
        $this->assertGreaterThanOrEqual(4, LeaveRequest::count());
        $this->assertTrue(LeaveRequest::where('status', 'approved')->exists());
        $this->assertTrue(LeaveRequest::where('status', 'pending')->exists());

        // 6. Attendance Corrections
        $this->assertGreaterThanOrEqual(3, AttendanceCorrection::count());
        $this->assertTrue(AttendanceCorrection::where('status', 'pending')->exists());

        // 7. Overtime Requests
        $this->assertGreaterThanOrEqual(4, OvertimeRequest::count());
        $this->assertTrue(OvertimeRequest::where('status', 'approved')->exists());
        $this->assertTrue(OvertimeRequest::where('status', 'pending')->exists());

        // 8. Approval Requests
        $this->assertGreaterThan(5, ApprovalRequest::count());
    }

    public function test_time_transaction_seeder_is_idempotent(): void
    {
        $this->seed(TimeTransactionSeeder::class);
        $initialRecordCount = AttendanceRecord::count();
        $initialScheduleCount = EmployeeShiftSchedule::count();
        $initialLeaveReqCount = LeaveRequest::count();

        // Run second time
        $this->seed(TimeTransactionSeeder::class);

        $this->assertSame($initialRecordCount, AttendanceRecord::count());
        $this->assertSame($initialScheduleCount, EmployeeShiftSchedule::count());
        $this->assertSame($initialLeaveReqCount, LeaveRequest::count());
    }
}
