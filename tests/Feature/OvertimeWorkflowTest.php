<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OvertimeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_user_can_submit_overtime_request_and_manager_approves_it(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'user_id' => $employeeUser->id,
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-OT-001',
            'full_name' => 'Rahmat Lembur',
            'email' => 'rahmat.ot@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        // 1. Visit index
        $this->actingAs($employeeUser)->get(route('overtime.index'))->assertOk();

        // 2. Submit Overtime Request (17:30 to 20:30 = 180 minutes)
        $today = now()->toDateString();
        $postResponse = $this->actingAs($employeeUser)->post(route('overtime.store'), [
            'employee_id' => $employee->id,
            'overtime_date' => $today,
            'start_time' => '17:30',
            'end_time' => '20:30',
            'simulated_rate_multiplier' => 1.5,
            'task_description' => 'Deploy rilis modul SIMPEG ke server staging.',
        ]);

        $postResponse->assertRedirect();

        $this->assertDatabaseHas('overtime_requests', [
            'employee_id' => $employee->id,
            'duration_minutes' => 180,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('approval_requests', [
            'request_type' => 'overtime_request',
            'status' => 'pending',
        ]);

        $approval = ApprovalRequest::where('request_type', 'overtime_request')->firstOrFail();

        // 3. Department manager approves overtime
        $approveResponse = $this->actingAs($deptManager)->post(route('approvals.decide', $approval), [
            'decision' => 'approved',
            'notes' => 'Disetujui untuk deploy rilis malam ini.',
        ]);

        $approveResponse->assertRedirect();

        $this->assertDatabaseHas('overtime_requests', [
            'id' => $approval->requestable_id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'overtime.submitted',
        ]);
    }
}
