<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceRecordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_view_attendance_and_process_check_in_check_out_demo(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ATT-001',
            'full_name' => 'Budi Santoso Presensi',
            'email' => 'budi.presensi@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $shift = Shift::create([
            'code' => 'SH-STD',
            'name' => 'Shift Standar',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'break_minutes' => 60,
            'is_active' => true,
        ]);

        // 1. Visit index
        $today = now()->toDateString();
        $this->actingAs($hrManager)->get(route('attendance.index', ['date' => $today]))->assertOk();

        // 2. Process Check-In (tepat waktu)
        $inResponse = $this->actingAs($hrManager)->post(route('attendance.demo-check'), [
            'employee_id' => $employee->id,
            'attendance_date' => $today,
            'type' => 'check_in',
            'time' => '07:55',
            'location' => 'Kantor Pusat SIMPEG IRNIS',
            'notes' => 'Tepat waktu',
        ]);

        $inResponse->assertRedirect();

        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'check_in_time' => '07:55',
            'status' => 'present',
            'late_minutes' => 0,
        ]);

        // 3. Process Check-Out
        $outResponse = $this->actingAs($hrManager)->post(route('attendance.demo-check'), [
            'employee_id' => $employee->id,
            'attendance_date' => $today,
            'type' => 'check_out',
            'time' => '17:05',
            'location' => 'Kantor Pusat SIMPEG IRNIS',
        ]);

        $outResponse->assertRedirect();

        $record = AttendanceRecord::where('employee_id', $employee->id)->firstOrFail();
        $this->assertEquals('17:05', substr($record->check_out_time, 0, 5));
        $this->assertGreaterThan(0, $record->work_hours_minutes);

        // 4. Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'attendance.check_demo',
        ]);
    }

    public function test_late_check_in_calculates_late_minutes(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ATT-002',
            'full_name' => 'Citra Lestari',
            'email' => 'citra.att@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        Shift::create([
            'code' => 'SH-0800',
            'name' => 'Shift 8 Pagi',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'break_minutes' => 60,
            'is_active' => true,
        ]);

        $today = now()->toDateString();

        // Check-in at 08:35 (terlambat 35 menit)
        $this->actingAs($hrStaff)->post(route('attendance.demo-check'), [
            'employee_id' => $employee->id,
            'attendance_date' => $today,
            'type' => 'check_in',
            'time' => '08:35',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'status' => 'late',
            'late_minutes' => 35,
        ]);
    }

    public function test_employee_without_manage_permission_cannot_trigger_demo_check(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employeeUser)->post(route('attendance.demo-check'), [
            'employee_id' => 1,
            'attendance_date' => now()->toDateString(),
            'type' => 'check_in',
        ])->assertForbidden();
    }
}
