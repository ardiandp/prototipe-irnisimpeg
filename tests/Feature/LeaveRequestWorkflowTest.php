<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_employee_can_submit_leave_request_and_manager_approves_it(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'user_id' => $employeeUser->id,
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-LEAVE-001',
            'full_name' => 'Budi Permohonan Cuti',
            'email' => 'budi.leave@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $leaveType = LeaveType::create([
            'code' => 'CT-TAHUNAN-01',
            'name' => 'Cuti Tahunan',
            'default_quota' => 12,
            'is_paid' => true,
            'is_active' => true,
        ]);

        EmployeeLeaveBalance::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'year' => now()->year,
            'beginning_balance' => 12,
            'used_balance' => 0,
            'remaining_balance' => 12,
        ]);

        // 1. Visit index
        $this->actingAs($employeeUser)->get(route('leaves.requests.index'))->assertOk();

        // 2. Submit leave request (Monday to Tuesday next week = 2 working days)
        $nextMonday = now()->next(\Carbon\Carbon::MONDAY);
        $nextTuesday = (clone $nextMonday)->addDay();

        $postResponse = $this->actingAs($employeeUser)->post(route('leaves.requests.store'), [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => $nextMonday->toDateString(),
            'end_date' => $nextTuesday->toDateString(),
            'reason' => 'Keperluan keluarga di luar kota.',
        ]);

        $postResponse->assertRedirect(route('leaves.requests.index'));

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => 'pending',
            'duration_days' => 2,
        ]);

        $this->assertDatabaseHas('approval_requests', [
            'request_type' => 'leave_request',
            'status' => 'pending',
        ]);

        $approval = ApprovalRequest::where('request_type', 'leave_request')->firstOrFail();

        // 3. HR Manager approves leave request
        $approveResponse = $this->actingAs($hrManager)->post(route('approvals.decide', $approval), [
            'decision' => 'approved',
            'notes' => 'Selamat berlibur, jaga kesehatan.',
        ]);

        $approveResponse->assertRedirect();

        // 4. Verify leave request is approved
        $this->assertDatabaseHas('leave_requests', [
            'id' => $approval->requestable_id,
            'status' => 'approved',
        ]);

        // 5. Verify employee balance is deducted (12 - 2 = 10)
        $this->assertDatabaseHas('employee_leave_balances', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'used_balance' => 2,
            'remaining_balance' => 10,
        ]);

        // 6. Verify attendance records set to 'on_leave'
        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'status' => 'on_leave',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'leave.submitted',
        ]);
    }
}
