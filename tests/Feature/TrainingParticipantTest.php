<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\TrainingParticipant;
use App\Models\TrainingSchedule;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\TrainingParticipantSeeder;
use Database\Seeders\TrainingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingParticipantTest extends TestCase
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
            TrainingSeeder::class,
            TrainingParticipantSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_participants_list(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('training.participants.index'));
        $response->assertOk();
        $response->assertSee('Peserta &amp; Riwayat Pelatihan', false);
        $response->assertSee('Total Peserta');
        $response->assertSee('BATCH-2026-01');

        $responseMgr = $this->actingAs($deptManager)->get(route('training.participants.index'));
        $responseMgr->assertOk();
    }

    public function test_unauthorized_user_cannot_view_participants_list(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('training.participants.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_register_participants(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $schedule = TrainingSchedule::where('batch_code', 'BATCH-2026-06')->firstOrFail();

        // Get 2 employees who are not yet registered for this schedule
        $existingEmpIds = $schedule->participants()->pluck('employee_id')->toArray();
        $employeesToRegister = Employee::whereNotIn('id', $existingEmpIds)->take(2)->get();
        $this->assertCount(2, $employeesToRegister);

        $response = $this->actingAs($hrManager)->post(route('training.participants.store'), [
            'training_schedule_id' => $schedule->id,
            'registration_date' => '2026-11-28',
            'employee_ids' => $employeesToRegister->pluck('id')->toArray(),
            'notes' => 'Pendaftaran via HR talent development.',
        ]);

        $response->assertRedirect(route('training.participants.index', ['schedule_id' => $schedule->id]));
        $response->assertSessionHas('success');

        foreach ($employeesToRegister as $emp) {
            $this->assertDatabaseHas('training_participants', [
                'training_schedule_id' => $schedule->id,
                'employee_id' => $emp->id,
                'status' => TrainingParticipant::STATUS_REGISTERED,
            ]);
        }

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.participants_registered',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_registration_fails_when_exceeding_seats(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        
        // Buat jadwal dengan kuota kecil (1 orang)
        $schedule = TrainingSchedule::create([
            'training_course_id' => 1,
            'batch_code' => 'BATCH-TEST-QUOTA',
            'trainer_name' => 'Test Trainer',
            'location' => 'Training Room A',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-02',
            'max_participants' => 1,
            'status' => TrainingSchedule::STATUS_SCHEDULED,
        ]);

        $employees = Employee::take(2)->get();

        $response = $this->actingAs($hrManager)->from(route('training.participants.index'))->post(route('training.participants.store'), [
            'training_schedule_id' => $schedule->id,
            'registration_date' => '2026-11-28',
            'employee_ids' => $employees->pluck('id')->toArray(),
        ]);

        $response->assertRedirect(route('training.participants.index'));
        $response->assertSessionHasErrors('employee_ids');
    }

    public function test_authorized_user_can_update_participant_result_and_scores(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $participant = TrainingParticipant::where('status', TrainingParticipant::STATUS_REGISTERED)->firstOrFail();

        $response = $this->actingAs($hrManager)->put(route('training.participants.result', $participant), [
            'status' => TrainingParticipant::STATUS_PASSED,
            'attendance_percentage' => 100,
            'pre_test_score' => 65.5,
            'post_test_score' => 92.0,
            'certificate_number' => 'CERT/TEST/2026/999',
            'notes' => 'Lulus evaluasi dengan nilai sangat baik.',
        ]);

        $response->assertRedirect(route('training.participants.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('training_participants', [
            'id' => $participant->id,
            'status' => TrainingParticipant::STATUS_PASSED,
            'pre_test_score' => 65.5,
            'post_test_score' => 92.0,
            'certificate_number' => 'CERT/TEST/2026/999',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.participant_result_updated',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_user_can_submit_training_feedback(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $participant = TrainingParticipant::where('status', TrainingParticipant::STATUS_PASSED)->firstOrFail();

        $response = $this->actingAs($hrManager)->put(route('training.participants.feedback', $participant), [
            'feedback_rating' => 5,
            'feedback_notes' => 'Materi pelatihan sangat bermanfaat dan relevan untuk tim kami.',
        ]);

        $response->assertRedirect(route('training.participants.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('training_participants', [
            'id' => $participant->id,
            'feedback_rating' => 5,
            'feedback_notes' => 'Materi pelatihan sangat bermanfaat dan relevan untuk tim kami.',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.feedback_submitted',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_unauthorized_user_cannot_register_or_update_results(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $schedule = TrainingSchedule::firstOrFail();
        $participant = TrainingParticipant::firstOrFail();

        $this->actingAs($employee)
            ->post(route('training.participants.store'), [
                'training_schedule_id' => $schedule->id,
                'registration_date' => '2026-11-28',
                'employee_ids' => [$employee->employee?->id ?? 1],
            ])
            ->assertForbidden();

        $this->actingAs($employee)
            ->put(route('training.participants.result', $participant), [
                'status' => TrainingParticipant::STATUS_PASSED,
            ])
            ->assertForbidden();
    }
}
