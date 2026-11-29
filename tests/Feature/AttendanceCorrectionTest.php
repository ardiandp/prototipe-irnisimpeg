<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\AttendanceCorrection;
use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceCorrectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_submit_attendance_correction_and_approver_can_approve_it(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-CORR-001',
            'full_name' => 'Eko Prasetyo',
            'email' => 'eko.corr@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $yesterday = now()->subDay()->toDateString();

        // 1. Visit index
        $this->actingAs($hrStaff)->get(route('attendance.corrections.index'))->assertOk();

        // 2. Submit correction
        $postResponse = $this->actingAs($hrStaff)->post(route('attendance.corrections.store'), [
            'employee_id' => $employee->id,
            'attendance_date' => $yesterday,
            'corrected_check_in' => '08:00',
            'corrected_check_out' => '17:00',
            'reason' => 'Alat biometric maintenance pagi hari kemarin.',
        ]);

        $postResponse->assertRedirect(route('attendance.corrections.index'));

        $this->assertDatabaseHas('attendance_corrections', [
            'employee_id' => $employee->id,
            'status' => 'pending',
            'corrected_check_in' => '08:00',
            'corrected_check_out' => '17:00',
        ]);

        // Approval request must be submitted
        $this->assertDatabaseHas('approval_requests', [
            'request_type' => 'attendance_correction',
            'status' => 'pending',
        ]);

        $approval = ApprovalRequest::where('request_type', 'attendance_correction')->firstOrFail();

        // 3. HR Manager approves via Approval Inbox
        $approveResponse = $this->actingAs($hrManager)->post(route('approvals.decide', $approval), [
            'decision' => 'approved',
            'notes' => 'Disetujui sesuai konfirmasi atasan.',
        ]);

        $approveResponse->assertRedirect();

        // 4. Verify correction status updated to approved
        $this->assertDatabaseHas('attendance_corrections', [
            'id' => $approval->requestable_id,
            'status' => 'approved',
        ]);

        // 5. Verify attendance record is created/updated with corrected time
        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'check_in_time' => '08:00',
            'check_out_time' => '17:00',
            'status' => 'present',
            'late_minutes' => 0,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'attendance.correction_requested',
        ]);
    }

    public function test_employee_without_permission_cannot_submit_attendance_correction(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employeeUser)->post(route('attendance.corrections.store'), [
            'employee_id' => 1,
            'attendance_date' => now()->toDateString(),
            'reason' => 'Unauthorized submission',
        ])->assertForbidden();
    }
}
