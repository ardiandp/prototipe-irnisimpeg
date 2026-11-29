<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeShiftSchedule;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftRosterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_view_roster_and_assign_shifts_to_employees(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ROSTER-001',
            'full_name' => 'Aditya Wijaya',
            'email' => 'aditya@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $shift = Shift::create([
            'code' => 'SH-PAGI-1',
            'name' => 'Shift Pagi Reguler',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'break_minutes' => 60,
            'is_active' => true,
        ]);

        // 1. Visit roster index
        $this->actingAs($hrManager)->get(route('shifts.roster.index'))->assertOk();

        // 2. Assign shift for a 5-day week
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = (clone $startOfWeek)->addDays(4); // Mon to Fri

        $postResponse = $this->actingAs($hrManager)->post(route('shifts.roster.assign'), [
            'employee_ids' => [$employee->id],
            'start_date' => $startOfWeek->toDateString(),
            'end_date' => $endOfWeek->toDateString(),
            'shift_id' => $shift->id,
            'days_of_week' => [1, 2, 3, 4, 5],
            'notes' => 'Penugasan shift reguler',
        ]);

        $postResponse->assertRedirect();

        // 3. Verify schedule created
        $this->assertDatabaseHas('employee_shift_schedules', [
            'employee_id' => $employee->id,
            'shift_id' => $shift->id,
            'is_day_off' => 0,
        ]);

        // 4. Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shift.schedule_assigned',
        ]);
    }

    public function test_hr_can_assign_day_off_roster(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ROSTER-002',
            'full_name' => 'Fitri Handayani',
            'email' => 'fitri@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $weekendDay = now()->endOfWeek(); // Sunday

        $postResponse = $this->actingAs($hrStaff)->post(route('shifts.roster.assign'), [
            'employee_ids' => [$employee->id],
            'start_date' => $weekendDay->toDateString(),
            'end_date' => $weekendDay->toDateString(),
            'is_day_off' => 1,
            'days_of_week' => [0],
            'notes' => 'Hari Libur Roster',
        ]);

        $postResponse->assertRedirect();

        $this->assertDatabaseHas('employee_shift_schedules', [
            'employee_id' => $employee->id,
            'is_day_off' => 1,
        ]);
    }

    public function test_employee_cannot_assign_shift_schedules(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employeeUser)->post(route('shifts.roster.assign'), [
            'employee_ids' => [1],
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
        ])->assertForbidden();
    }
}
