<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\OffboardingChecklist;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OffboardingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_create_offboarding_checklist_with_default_template(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-OFFB-001',
            'full_name' => 'Hendro Santoso',
            'email' => 'hendro@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->subYears(2)->toDateString(),
            'is_active' => true,
        ]);

        // 1. Visit offboarding index
        $this->actingAs($hrManager)->get(route('offboarding.index'))->assertOk();

        // 2. Create offboarding
        $response = $this->actingAs($hrManager)->post(route('offboarding.store'), [
            'employee_id' => $employee->id,
            'reason' => 'resigned',
            'notice_date' => now()->toDateString(),
            'last_working_date' => now()->addDays(30)->toDateString(),
            'use_template' => 1,
        ]);

        $checklist = OffboardingChecklist::where('employee_id', $employee->id)->firstOrFail();
        $response->assertRedirect(route('offboarding.show', $checklist));

        $this->assertDatabaseHas('offboarding_checklists', [
            'id' => $checklist->id,
            'employee_id' => $employee->id,
            'reason' => 'resigned',
            'status' => 'in_progress',
        ]);

        $this->assertCount(6, $checklist->tasks);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'offboarding.checklist_created',
        ]);
    }

    public function test_hr_can_update_task_status_and_complete_exit_with_graceful_deactivation(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-OFFB-002',
            'full_name' => 'Maya Indah',
            'email' => 'maya@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->subYears(3)->toDateString(),
            'is_active' => true,
        ]);

        $checklist = OffboardingChecklist::create([
            'employee_id' => $employee->id,
            'reason' => 'resigned',
            'last_working_date' => now()->addDays(7)->toDateString(),
            'status' => 'in_progress',
        ]);

        $task = $checklist->tasks()->create([
            'category' => 'Asset & Fasilitas Kantor',
            'title' => 'Pengembalian Laptop ThinkPad & Charger',
            'status' => 'pending',
        ]);

        // Complete the task
        $taskResponse = $this->actingAs($hrStaff)->patch(route('offboarding.tasks.status', $task), [
            'status' => 'completed',
            'notes' => 'Laptop diterima lengkap tanpa kerusakan fisik.',
        ]);
        $taskResponse->assertRedirect();

        $this->assertDatabaseHas('offboarding_tasks', [
            'id' => $task->id,
            'status' => 'completed',
            'completed_by_user_id' => $hrStaff->id,
        ]);

        // Submit Exit Interview and complete clearance
        $completeResponse = $this->actingAs($hrStaff)->patch(route('offboarding.complete-exit', $checklist), [
            'exit_reason_detail' => 'Melanjutkan studi S2 di luar negeri.',
            'handover_notes' => 'Repositori dan dokumentasi diserahkan ke Lead Developer.',
            'overall_experience_rating' => 5,
            'eligible_for_rehire' => 1,
            'deactivate_employee' => 1,
        ]);

        $completeResponse->assertRedirect();

        // Verify offboarding checklist is completed
        $this->assertDatabaseHas('offboarding_checklists', [
            'id' => $checklist->id,
            'status' => 'completed',
            'overall_experience_rating' => 5,
            'eligible_for_rehire' => true,
        ]);

        // Verify employee deactivated gracefully without losing data
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'is_active' => false,
            'employment_status' => 'resigned',
        ]);

        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $employee->id,
            'event_type' => 'status_changed',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'offboarding.completed',
        ]);
    }

    public function test_unauthorized_user_cannot_access_offboarding(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)->get(route('offboarding.index'))->assertForbidden();
    }
}
