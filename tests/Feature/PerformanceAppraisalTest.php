<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\PerformanceAppraisal;
use App\Models\PerformancePeriod;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\PerformanceAppraisalSeeder;
use Database\Seeders\PerformancePeriodSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceAppraisalTest extends TestCase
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
            PerformancePeriodSeeder::class,
            PerformanceAppraisalSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_appraisals_index(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('performance.appraisals.index'));
        $response->assertOk();
        $response->assertSee('Daftar Evaluasi Kinerja Pegawai');
        $response->assertSee('Total Evaluasi');
    }

    public function test_unauthorized_user_cannot_view_appraisals_index(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('performance.appraisals.index'))
            ->assertForbidden();
    }

    public function test_user_can_view_appraisal_detail(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $appraisal = PerformanceAppraisal::firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('performance.appraisals.show', $appraisal));
        $response->assertOk();
        $response->assertSee($appraisal->employee->full_name);
        $response->assertSee('Rincian Indikator KPI');
    }

    public function test_employee_can_submit_self_assessment(): void
    {
        $appraisal = PerformanceAppraisal::where('status', PerformanceAppraisal::STATUS_DRAFT)->firstOrFail();
        $employeeUser = $appraisal->employee->user ?? User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $itemsPayload = [];
        foreach ($appraisal->items as $item) {
            $itemsPayload[] = [
                'id' => $item->id,
                'actual_value' => '98%',
                'self_score' => 4.5,
                'self_notes' => 'Pencapaian target sangat memuaskan.',
            ];
        }

        $response = $this->actingAs($employeeUser)->post(
            route('performance.appraisals.self_assessment', $appraisal),
            [
                'self_summary' => 'Saya telah bekerja maksimal melampaui target KPI utama.',
                'items' => $itemsPayload,
            ]
        );

        $response->assertRedirect(route('performance.appraisals.show', $appraisal));
        $response->assertSessionHas('success');

        $fresh = $appraisal->fresh();
        $this->assertSame(PerformanceAppraisal::STATUS_SELF_REVIEW, $fresh->status);
        $this->assertNotNull($fresh->self_rating);
        $this->assertNotNull($fresh->self_submitted_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.self_assessment_submitted',
            'actor_user_id' => $employeeUser->id,
        ]);
    }

    public function test_manager_can_submit_manager_evaluation_and_complete_appraisal(): void
    {
        $appraisal = PerformanceAppraisal::where('status', PerformanceAppraisal::STATUS_SELF_REVIEW)->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $itemsPayload = [];
        foreach ($appraisal->items as $item) {
            $itemsPayload[] = [
                'id' => $item->id,
                'manager_score' => 4.5,
                'manager_notes' => 'Terverifikasi kinerja melampaui ekspektasi.',
            ];
        }

        $response = $this->actingAs($hrManager)->post(
            route('performance.appraisals.manager_evaluation', $appraisal),
            [
                'manager_summary' => 'Pegawai menunjukkan performa unggul dan kepemimpinan yang baik.',
                'strengths' => 'Disiplin tinggi, inisiatif mandiri, dan kolaborasi tim baik.',
                'improvements' => 'Siap untuk promosi jabatan ke jenjang senior.',
                'status' => PerformanceAppraisal::STATUS_COMPLETED,
                'items' => $itemsPayload,
            ]
        );

        $response->assertRedirect(route('performance.appraisals.show', $appraisal));
        $response->assertSessionHas('success');

        $fresh = $appraisal->fresh();
        $this->assertSame(PerformanceAppraisal::STATUS_COMPLETED, $fresh->status);
        $this->assertNotNull($fresh->final_score);
        $this->assertSame('A', $fresh->final_grade);
        $this->assertNotNull($fresh->completed_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.manager_evaluation_submitted',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_generate_batch_appraisals(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $period = PerformancePeriod::where('status', PerformancePeriod::STATUS_ACTIVE)->firstOrFail();

        // Delete any appraisal in that period to allow fresh generation
        PerformanceAppraisal::where('performance_period_id', $period->id)->delete();

        $response = $this->actingAs($hrManager)->post(route('performance.appraisals.generate_batch'), [
            'performance_period_id' => $period->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $count = PerformanceAppraisal::where('performance_period_id', $period->id)->count();
        $this->assertGreaterThan(0, $count);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.appraisals_batch_generated',
            'actor_user_id' => $hrManager->id,
        ]);
    }
}
