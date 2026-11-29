<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveType;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveTypeAndBalanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_create_leave_type_and_adjust_employee_balance(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-LV-001',
            'full_name' => 'Gita Gutawa',
            'email' => 'gita@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        // 1. Visit index
        $this->actingAs($hrManager)->get(route('leaves.types.index'))->assertOk();

        // 2. Create Leave Type
        $postResponse = $this->actingAs($hrManager)->post(route('leaves.types.store'), [
            'code' => 'CT-TAHUNAN',
            'name' => 'Cuti Tahunan Reguler',
            'default_quota' => 12,
            'is_paid' => 1,
            'requires_attachment' => 0,
            'description' => 'Hak cuti tahunan pegawai tetap',
        ]);

        $postResponse->assertRedirect(route('leaves.types.index'));

        $this->assertDatabaseHas('leave_types', [
            'code' => 'CT-TAHUNAN',
            'name' => 'Cuti Tahunan Reguler',
            'default_quota' => 12,
            'is_active' => true,
        ]);

        $leaveType = LeaveType::where('code', 'CT-TAHUNAN')->firstOrFail();

        // 3. Toggle Status
        $toggleResponse = $this->actingAs($hrManager)->patch(route('leaves.types.toggle', $leaveType));
        $toggleResponse->assertRedirect();
        $this->assertFalse($leaveType->fresh()->is_active);

        // 4. Adjust Employee Balance
        $balanceResponse = $this->actingAs($hrManager)->post(route('leaves.balances.adjust'), [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'year' => now()->year,
            'beginning_balance' => 14,
            'used_balance' => 2,
        ]);

        $balanceResponse->assertRedirect();

        $this->assertDatabaseHas('employee_leave_balances', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'year' => now()->year,
            'beginning_balance' => 14,
            'used_balance' => 2,
            'remaining_balance' => 12,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'leave_balance.adjusted',
        ]);
    }

    public function test_employee_without_manage_permission_cannot_create_type_or_adjust_balance(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employeeUser)->post(route('leaves.types.store'), [
            'code' => 'CT-UNAUTH',
            'name' => 'Unauthorized Leave',
            'default_quota' => 10,
        ])->assertForbidden();

        $this->actingAs($employeeUser)->post(route('leaves.balances.adjust'), [
            'employee_id' => 1,
            'leave_type_id' => 1,
            'year' => now()->year,
            'beginning_balance' => 20,
            'used_balance' => 0,
        ])->assertForbidden();
    }
}
