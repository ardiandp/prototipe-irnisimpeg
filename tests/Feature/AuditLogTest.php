<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\AuditLogService;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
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
        ]);
    }

    public function test_audit_log_service_sanitizes_passwords_and_secrets(): void
    {
        $admin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();

        /** @var AuditLogService $audit */
        $audit = app(AuditLogService::class);
        $log = $audit->record($admin, 'test.action', 'Uji sanitasi metadata', $admin, [
            'password' => 'super-secret',
            'token' => 'abc-123',
            'safe_field' => 'allowed',
        ]);

        $this->assertArrayNotHasKey('password', $log->metadata);
        $this->assertArrayNotHasKey('token', $log->metadata);
        $this->assertSame('allowed', $log->metadata['safe_field']);
    }

    public function test_login_and_approval_actions_write_audit_logs_and_only_admin_can_view(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $admin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $this->post('/login', [
            'email' => $employeeUser->email,
            'password' => DemoUserSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('audit_logs', [
            'actor_user_id' => $employeeUser->id,
            'action' => 'auth.login',
        ]);

        /** @var ApprovalWorkflowService $workflow */
        $workflow = app(ApprovalWorkflowService::class);
        $approval = $workflow->submit($employeeUser, 'leave', 'Cuti Audit');
        $workflow->decide($approval, $managerUser, 'approved', 'Disetujui');

        $this->assertDatabaseHas('audit_logs', ['action' => 'approval.submitted']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'approval.approved']);

        // Only super_admin (with admin.view) can view audit logs
        $this->actingAs($employeeUser)->get('/admin/audit-logs')->assertForbidden();
        $this->actingAs($hrManager)->get('/admin/audit-logs')->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/audit-logs')
            ->assertOk()
            ->assertSee('approval.approved');
    }
}
