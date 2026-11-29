<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\JobVacancy;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentVacancyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_recruiter_can_create_manpower_request_and_vacancy(): void
    {
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $pos = Position::where('code', 'IT-DEV')->firstOrFail();

        $this->actingAs($recruiter)->get('/recruitment')->assertOk();

        $this->actingAs($recruiter)->post('/recruitment/manpower-requests', [
            'department_id' => $itDept->id,
            'position_id' => $pos->id,
            'headcount_requested' => 2,
            'employment_type' => 'permanent',
            'justification' => 'Ekspansi tim pengembangan internal.',
        ])->assertRedirect('/recruitment');

        $this->assertDatabaseHas('manpower_requests', ['department_id' => $itDept->id, 'headcount_requested' => 2]);
        $this->assertDatabaseHas('approval_requests', ['request_type' => 'manpower_request']);

        $this->actingAs($recruiter)->post('/recruitment/vacancies', [
            'department_id' => $itDept->id,
            'position_id' => $pos->id,
            'title' => 'Full Stack Developer',
            'quota' => 2,
            'status' => 'open',
        ])->assertRedirect('/recruitment');

        $vacancy = JobVacancy::firstOrFail();
        $this->assertSame('open', $vacancy->status);

        $this->actingAs($recruiter)
            ->patch(route('recruitment.vacancies.status', $vacancy), ['status' => 'closed'])
            ->assertRedirect('/recruitment');

        $this->assertSame('closed', $vacancy->fresh()->status);
    }

    public function test_unauthorized_roles_cannot_access_recruitment(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $payroll = User::where('email', 'payroll@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)->get('/recruitment')->assertForbidden();
        $this->actingAs($payroll)->get('/recruitment')->assertForbidden();
    }
}
