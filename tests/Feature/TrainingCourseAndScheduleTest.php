<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\TrainingCourse;
use App\Models\TrainingSchedule;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\TrainingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingCourseAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            TrainingSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_training_index(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('training.index'));
        $response->assertOk();
        $response->assertSee('Katalog &amp; Jadwal Pelatihan', false);
        $response->assertSee('TRN-LEAD-01');
        $response->assertSee('BATCH-2026-01');

        $responseMgr = $this->actingAs($deptManager)->get(route('training.index'));
        $responseMgr->assertOk();
    }

    public function test_unauthorized_user_cannot_view_training_index(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('training.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_training_course(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::where('code', 'IT')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('training.courses.store'), [
            'code' => 'TRN-IT-SEC-01',
            'title' => 'Cybersecurity Essentials & Data Privacy Protection',
            'category' => 'technical',
            'department_id' => $dept->id,
            'provider_type' => 'external',
            'provider_name' => 'Cyber Defense Indonesia',
            'duration_hours' => 20,
            'cost_per_pax' => 1250000,
            'description' => 'Pelatihan keamanan siber, mitigasi ransomware, dan kepatuhan perlindungan data pribadi (UU PDP).',
            'prerequisites' => 'Staf IT dan administrator sistem.',
        ]);

        $response->assertRedirect(route('training.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('training_courses', [
            'code' => 'TRN-IT-SEC-01',
            'title' => 'Cybersecurity Essentials & Data Privacy Protection',
            'duration_hours' => 20,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.course_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_toggle_course_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $course = TrainingCourse::firstOrFail();
        $initialStatus = $course->is_active;

        $response = $this->actingAs($hrManager)->patch(route('training.courses.toggle', $course));
        $response->assertRedirect(route('training.index'));

        $this->assertSame(! $initialStatus, $course->fresh()->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.course_status_toggled',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_create_training_schedule(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $course = TrainingCourse::firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('training.schedules.store'), [
            'training_course_id' => $course->id,
            'batch_code' => 'BATCH-2027-01',
            'trainer_name' => 'Prof. Dr. Hendrawan',
            'start_date' => '2027-01-20',
            'end_date' => '2027-01-22',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'location' => 'Training Center Gedung Utama Lt. 4',
            'max_participants' => 30,
            'status' => 'scheduled',
            'notes' => 'Termasuk ujian sertifikasi di hari terakhir.',
        ]);

        $response->assertRedirect(route('training.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('training_schedules', [
            'batch_code' => 'BATCH-2027-01',
            'training_course_id' => $course->id,
            'trainer_name' => 'Prof. Dr. Hendrawan',
            'status' => 'scheduled',
            'created_by_user_id' => $hrManager->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.schedule_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_update_schedule_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $schedule = TrainingSchedule::where('status', 'scheduled')->firstOrFail();

        $response = $this->actingAs($hrManager)->patch(route('training.schedules.status', $schedule), [
            'status' => 'ongoing',
        ]);

        $response->assertRedirect(route('training.index'));
        $this->assertSame('ongoing', $schedule->fresh()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'training.schedule_status_updated',
            'actor_user_id' => $hrManager->id,
        ]);
    }
}
