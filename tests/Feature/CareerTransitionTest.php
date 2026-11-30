<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\CareerTransition;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeChangeLog;
use App\Models\JobGrade;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\CareerTransitionSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerTransitionTest extends TestCase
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
            CareerTransitionSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_career_index(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('career.index'));
        $response->assertOk();
        $response->assertSee('Mutasi &amp; Karier Pegawai', false);
        $response->assertSee('Total Transisi Karier');
        $response->assertSee('Promosi Jabatan');
        $response->assertSee('SK/DIR/PRO/2026/008');

        // Search test for earlier records
        $searchResponse = $this->actingAs($hrManager)->get(route('career.index', ['search' => 'SK/DIR/PRO/2026/001']));
        $searchResponse->assertOk();
        $searchResponse->assertSee('SK/DIR/PRO/2026/001');

        $responseMgr = $this->actingAs($deptManager)->get(route('career.index'));
        $responseMgr->assertOk();
    }

    public function test_unauthorized_user_cannot_view_career_index(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('career.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_promotion(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::where('is_active', true)->firstOrFail();
        $newPosition = Position::firstOrFail();
        $newGrade = JobGrade::orderByDesc('level')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('career.store'), [
            'employee_id' => $employee->id,
            'transition_type' => 'promotion',
            'letter_number' => 'SK/DIR/PRO/2026/TEST-01',
            'effective_date' => '2026-11-30',
            'new_position_id' => $newPosition->id,
            'new_job_grade_id' => $newGrade->id,
            'reason' => 'Promosi kenaikan jabatan atas prestasi luar biasa semester ini.',
            'notes' => 'Telah lolos masa percobaan kepemimpinan tim.',
        ]);

        $response->assertRedirect(route('career.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('career_transitions', [
            'employee_id' => $employee->id,
            'transition_type' => 'promotion',
            'letter_number' => 'SK/DIR/PRO/2026/TEST-01',
            'new_position_id' => $newPosition->id,
            'new_job_grade_id' => $newGrade->id,
            'status' => 'approved',
        ]);

        // Employee should be updated directly
        $employee->refresh();
        $this->assertSame($newPosition->id, $employee->position_id);
        $this->assertSame($newGrade->id, $employee->job_grade_id);

        // EmployeeChangeLog should be recorded
        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $employee->id,
            'event_type' => 'career_promotion',
        ]);

        // AuditLog should be recorded
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'career.transition_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_create_mutation(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::where('is_active', true)->firstOrFail();
        $targetBranch = Branch::where('id', '!=', $employee->branch_id)->firstOrFail();
        $targetDept = Department::where('id', '!=', $employee->department_id)->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('career.store'), [
            'employee_id' => $employee->id,
            'transition_type' => 'mutation',
            'letter_number' => 'SK/DIR/MUT/2026/TEST-02',
            'effective_date' => '2026-12-01',
            'new_branch_id' => $targetBranch->id,
            'new_department_id' => $targetDept->id,
            'reason' => 'Mutasi cabang dan divisi untuk penguatan koordinasi operasional.',
        ]);

        $response->assertRedirect(route('career.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('career_transitions', [
            'employee_id' => $employee->id,
            'transition_type' => 'mutation',
            'letter_number' => 'SK/DIR/MUT/2026/TEST-02',
            'new_branch_id' => $targetBranch->id,
            'new_department_id' => $targetDept->id,
        ]);

        $employee->refresh();
        $this->assertSame($targetBranch->id, $employee->branch_id);
        $this->assertSame($targetDept->id, $employee->department_id);
    }

    public function test_authorized_user_can_create_demotion(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::where('is_active', true)->firstOrFail();
        $lowerGrade = JobGrade::orderBy('level')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('career.store'), [
            'employee_id' => $employee->id,
            'transition_type' => 'demotion',
            'letter_number' => 'SK/DIR/DEM/2026/TEST-03',
            'effective_date' => '2026-12-01',
            'new_job_grade_id' => $lowerGrade->id,
            'reason' => 'Penyesuaian jenjang jabatan fungsional atas permohonan pribadi.',
        ]);

        $response->assertRedirect(route('career.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('career_transitions', [
            'employee_id' => $employee->id,
            'transition_type' => 'demotion',
            'letter_number' => 'SK/DIR/DEM/2026/TEST-03',
            'new_job_grade_id' => $lowerGrade->id,
        ]);

        $employee->refresh();
        $this->assertSame($lowerGrade->id, $employee->job_grade_id);
    }

    public function test_unauthorized_user_cannot_create_career_transition(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->post(route('career.store'), [
                'employee_id' => 1,
                'transition_type' => 'promotion',
                'letter_number' => 'SK/FAIL',
                'effective_date' => '2026-11-30',
                'reason' => 'Unauthorized attempt',
            ])
            ->assertForbidden();
    }

    public function test_validation_fails_when_required_fields_missing(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('career.store'), []);
        $response->assertSessionHasErrors(['employee_id', 'transition_type', 'letter_number', 'effective_date', 'reason']);
    }
}
