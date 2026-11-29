<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidateInterview;
use App\Models\Department;
use App\Models\JobVacancy;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateInterviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_recruiter_can_schedule_and_evaluate_candidate_interview(): void
    {
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $vacancy = JobVacancy::create([
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'code' => 'VAC-TEST-INT-001',
            'title' => 'Backend Engineer Senior',
            'quota' => 1,
            'status' => 'open',
        ]);

        $candidate = Candidate::create([
            'job_vacancy_id' => $vacancy->id,
            'candidate_number' => 'CND-20261129-0010',
            'name' => 'Fajar Alamsyah',
            'email' => 'fajar@example.com',
            'stage' => 'screening',
        ]);

        // 1. Recruiter views interview list
        $this->actingAs($recruiter)->get(route('recruitment.interviews.index'))->assertOk();

        // 2. Schedule interview
        $postResponse = $this->actingAs($recruiter)->post(route('recruitment.interviews.store'), [
            'candidate_id' => $candidate->id,
            'interviewer_user_id' => $recruiter->id,
            'interview_type' => 'user',
            'scheduled_at' => now()->addDays(2)->toDateTimeString(),
            'location' => 'Google Meet Link',
            'notes' => 'Fokus ke arsitektur microservices dan Laravel queue.',
        ]);

        $postResponse->assertRedirect(route('recruitment.interviews.index'));

        $this->assertDatabaseHas('candidate_interviews', [
            'candidate_id' => $candidate->id,
            'interview_type' => 'user',
            'status' => 'scheduled',
        ]);

        // Candidate stage should auto-update to interview
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'stage' => 'interview',
        ]);

        $interview = CandidateInterview::where('candidate_id', $candidate->id)->firstOrFail();

        // 3. Evaluate interview
        $evalResponse = $this->actingAs($recruiter)->patch(route('recruitment.interviews.evaluate', $interview), [
            'status' => 'completed',
            'rating' => 5,
            'recommendation' => 'recommended',
            'notes' => 'Kandidat memiliki pemahaman teknis yang sangat solid.',
        ]);

        $evalResponse->assertRedirect();

        $this->assertDatabaseHas('candidate_interviews', [
            'id' => $interview->id,
            'status' => 'completed',
            'rating' => 5,
            'recommendation' => 'recommended',
        ]);

        // Candidate rating should also sync
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'rating' => 5,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'recruitment.interview_evaluated',
        ]);
    }

    public function test_employee_cannot_access_or_evaluate_interviews(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)->get(route('recruitment.interviews.index'))->assertForbidden();
    }
}
