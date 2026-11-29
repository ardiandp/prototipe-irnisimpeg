<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\OnboardingChecklist;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_can_create_onboarding_checklist_with_template(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ONB-001',
            'full_name' => 'Kurniawan Pratama',
            'email' => 'kurniawan@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        // 1. Visit index
        $this->actingAs($hrManager)->get(route('onboarding.index'))->assertOk();

        // 2. Create checklist with default template
        $response = $this->actingAs($hrManager)->post(route('onboarding.store'), [
            'employee_id' => $employee->id,
            'title' => 'Program Onboarding Karyawan Baru Kurniawan',
            'start_date' => now()->toDateString(),
            'target_completion_date' => now()->addDays(14)->toDateString(),
            'use_template' => 1,
        ]);

        $checklist = OnboardingChecklist::where('employee_id', $employee->id)->firstOrFail();
        $response->assertRedirect(route('onboarding.show', $checklist));

        // 3. Verify checklist and template tasks created
        $this->assertDatabaseHas('onboarding_checklists', [
            'id' => $checklist->id,
            'employee_id' => $employee->id,
            'status' => 'in_progress',
        ]);

        $this->assertCount(6, $checklist->tasks);

        // 4. Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'onboarding.checklist_created',
        ]);
    }

    public function test_hr_can_add_custom_task_and_update_task_status(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $employee = Employee::create([
            'company_id' => 1,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-ONB-002',
            'full_name' => 'Dewi Anggraini',
            'email' => 'dewi@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => now()->toDateString(),
            'is_active' => true,
        ]);

        $checklist = OnboardingChecklist::create([
            'employee_id' => $employee->id,
            'title' => 'Onboarding Dewi Anggraini',
            'start_date' => now()->toDateString(),
            'status' => 'in_progress',
        ]);

        // Add task
        $taskResponse = $this->actingAs($hrStaff)->post(route('onboarding.tasks.store', $checklist), [
            'category' => 'Akses Sistem & Akun',
            'title' => 'Setting akun Github dan AWS SSO',
            'assigned_user_id' => $hrStaff->id,
            'due_date' => now()->addDays(3)->toDateString(),
            'description' => 'Berikan akses repo front-end.',
        ]);

        $taskResponse->assertRedirect();
        $task = $checklist->tasks()->firstOrFail();

        // Complete task
        $statusResponse = $this->actingAs($hrStaff)->patch(route('onboarding.tasks.status', $task), [
            'status' => 'completed',
        ]);

        $statusResponse->assertRedirect();

        $this->assertDatabaseHas('onboarding_tasks', [
            'id' => $task->id,
            'status' => 'completed',
            'completed_by_user_id' => $hrStaff->id,
        ]);

        // Since all tasks are completed, checklist should auto complete
        $this->assertDatabaseHas('onboarding_checklists', [
            'id' => $checklist->id,
            'status' => 'completed',
        ]);
    }

    public function test_unauthorized_user_cannot_manage_onboarding(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)->get(route('onboarding.index'))->assertForbidden();
    }
}
