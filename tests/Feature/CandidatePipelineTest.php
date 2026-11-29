<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\Department;
use App\Models\JobVacancy;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatePipelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_recruiter_can_view_candidate_pipeline_and_add_candidate(): void
    {
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $pos = Position::where('code', 'IT-DEV')->firstOrFail();
        $branch = Branch::first();

        $vacancy = JobVacancy::create([
            'department_id' => $itDept->id,
            'position_id' => $pos->id,
            'branch_id' => $branch->id,
            'code' => 'VAC-TEST-001',
            'title' => 'Software Engineer Lead',
            'quota' => 2,
            'status' => 'open',
        ]);

        $response = $this->actingAs($recruiter)->get(route('recruitment.candidates.index'));
        $response->assertOk();
        $response->assertSee('Pipeline Rekrutmen');

        $postResponse = $this->actingAs($recruiter)->post(route('recruitment.candidates.store'), [
            'job_vacancy_id' => $vacancy->id,
            'name' => 'Dimas Pratama',
            'email' => 'dimas.pratama@example.com',
            'phone' => '081299887766',
            'source' => 'LinkedIn',
            'stage' => 'applied',
            'rating' => 4,
            'expected_salary' => 'Rp 12.000.000',
            'notes' => 'Pengalaman Laravel 5 tahun.',
        ]);

        $postResponse->assertRedirect();
        $this->assertDatabaseHas('candidates', [
            'job_vacancy_id' => $vacancy->id,
            'name' => 'Dimas Pratama',
            'email' => 'dimas.pratama@example.com',
            'stage' => 'applied',
            'rating' => 4,
        ]);
    }

    public function test_recruiter_can_update_candidate_stage_and_rating(): void
    {
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $pos = Position::where('code', 'IT-DEV')->firstOrFail();

        $vacancy = JobVacancy::create([
            'department_id' => $itDept->id,
            'position_id' => $pos->id,
            'code' => 'VAC-TEST-002',
            'title' => 'HR Specialist',
            'quota' => 1,
            'status' => 'open',
        ]);

        $candidate = Candidate::create([
            'job_vacancy_id' => $vacancy->id,
            'candidate_number' => 'CND-20261129-0001',
            'name' => 'Siti Annisa',
            'email' => 'siti@example.com',
            'stage' => 'applied',
            'rating' => 3,
        ]);

        $response = $this->actingAs($recruiter)->patch(route('recruitment.candidates.stage', $candidate), [
            'stage' => 'interview',
            'rating' => 5,
            'notes' => 'Lolos screening, lanjut user interview.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'stage' => 'interview',
            'rating' => 5,
            'notes' => 'Lolos screening, lanjut user interview.',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'recruitment.candidate_stage_updated',
        ]);
    }

    public function test_employee_without_permission_cannot_access_or_manage_candidates(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $pos = Position::where('code', 'IT-DEV')->firstOrFail();

        $vacancy = JobVacancy::create([
            'department_id' => $itDept->id,
            'position_id' => $pos->id,
            'code' => 'VAC-TEST-003',
            'title' => 'Operator Gudang',
            'quota' => 1,
            'status' => 'open',
        ]);

        $this->actingAs($employee)
            ->get(route('recruitment.candidates.index'))
            ->assertForbidden();

        $this->actingAs($employee)
            ->post(route('recruitment.candidates.store'), [
                'job_vacancy_id' => $vacancy->id,
                'name' => 'Budi Unauthorized',
                'email' => 'budi@example.com',
            ])
            ->assertForbidden();
    }
}
