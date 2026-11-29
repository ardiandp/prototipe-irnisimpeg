<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\PerformanceIndicator;
use App\Models\PerformancePeriod;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\PerformancePeriodSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformancePeriodAndIndicatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            PerformancePeriodSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_performance_periods_and_indicators_index(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('performance.periods.index'));
        $response->assertOk();
        $response->assertSee('Periode &amp; Indikator Kinerja', false);
        $response->assertSee('Penilaian Kinerja Semester II 2026');
        $response->assertSee('KPI-CORE-01');

        $responseMgr = $this->actingAs($deptManager)->get(route('performance.periods.index'));
        $responseMgr->assertOk();
    }

    public function test_unauthorized_user_cannot_view_performance_index(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('performance.periods.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_performance_period(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('performance.periods.store'), [
            'name' => 'Penilaian Kinerja Semester I 2027',
            'period_type' => 'semester',
            'year' => 2027,
            'start_date' => '2027-01-01',
            'end_date' => '2027-06-30',
            'appraisal_due_date' => '2027-07-15',
            'status' => 'draft',
            'description' => 'Evaluasi semester pertama 2027 untuk seluruh divisi.',
        ]);

        $response->assertRedirect(route('performance.periods.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('performance_periods', [
            'name' => 'Penilaian Kinerja Semester I 2027',
            'year' => 2027,
            'status' => 'draft',
            'created_by_user_id' => $hrManager->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.period_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_update_performance_period_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $period = PerformancePeriod::where('status', 'draft')->firstOrFail();

        $response = $this->actingAs($hrManager)->patch(route('performance.periods.status', $period), [
            'status' => 'active',
        ]);

        $response->assertRedirect(route('performance.periods.index'));
        $this->assertSame('active', $period->fresh()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.period_status_updated',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_create_kpi_indicator(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::where('code', 'IT')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('performance.indicators.store'), [
            'code' => 'KPI-IT-SEC-01',
            'name' => 'Zero Security Breach & Kepatuhan Audit Keamanan IT',
            'category' => 'functional',
            'department_id' => $dept->id,
            'measurement_unit' => 'numeric',
            'target_value' => '0 Insiden',
            'default_weight' => 25,
            'description' => 'Tidak adanya insiden kebocoran data sensitif dan kepatuhan ISO 27001.',
        ]);

        $response->assertRedirect(route('performance.periods.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('performance_indicators', [
            'code' => 'KPI-IT-SEC-01',
            'department_id' => $dept->id,
            'default_weight' => 25,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.indicator_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_toggle_indicator_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $indicator = PerformanceIndicator::firstOrFail();
        $initialStatus = $indicator->is_active;

        $response = $this->actingAs($hrManager)->patch(route('performance.indicators.toggle', $indicator));
        $response->assertRedirect(route('performance.periods.index'));

        $this->assertSame(! $initialStatus, $indicator->fresh()->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.indicator_status_toggled',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_assign_indicators_to_period(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $period = PerformancePeriod::where('status', 'draft')->firstOrFail();
        $indicators = PerformanceIndicator::take(2)->get();

        $payload = [
            'indicators' => [
                [
                    'indicator_id' => $indicators[0]->id,
                    'weight_percentage' => 40,
                    'target_value' => 'Target 1 Khusus',
                ],
                [
                    'indicator_id' => $indicators[1]->id,
                    'weight_percentage' => 60,
                    'target_value' => 'Target 2 Khusus',
                ],
            ],
        ];

        $response = $this->actingAs($hrManager)->post(route('performance.periods.assign_indicators', $period), $payload);
        $response->assertRedirect(route('performance.periods.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('performance_period_indicators', [
            'performance_period_id' => $period->id,
            'performance_indicator_id' => $indicators[0]->id,
            'weight_percentage' => 40,
            'target_value' => 'Target 1 Khusus',
        ]);

        $this->assertDatabaseHas('performance_period_indicators', [
            'performance_period_id' => $period->id,
            'performance_indicator_id' => $indicators[1]->id,
            'weight_percentage' => 60,
            'target_value' => 'Target 2 Khusus',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'performance.indicators_assigned',
            'actor_user_id' => $hrManager->id,
        ]);
    }
}
