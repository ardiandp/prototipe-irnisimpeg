<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InAppNotificationTest extends TestCase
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

    public function test_approval_submit_and_decision_create_in_app_notifications(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        /** @var ApprovalWorkflowService $workflow */
        $workflow = app(ApprovalWorkflowService::class);
        $approval = $workflow->submit($employeeUser, 'leave', 'Cuti Melahirkan / Tahunan');

        $this->assertSame(1, $managerUser->appNotifications()->unread()->count());

        $workflow->decide($approval, $managerUser, 'approved', 'OK');

        $this->assertSame(1, $employeeUser->appNotifications()->unread()->count());
        $this->actingAs($employeeUser)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('Keputusan Approval: Disetujui');

        $notif = $employeeUser->appNotifications()->firstOrFail();
        $this->actingAs($employeeUser)
            ->patch(route('notifications.read', $notif))
            ->assertRedirect();

        $this->assertSame(0, $employeeUser->appNotifications()->unread()->count());
    }

    public function test_user_cannot_mark_other_users_notification_as_read(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $notif = AppNotification::create([
            'user_id' => $managerUser->id,
            'type' => 'info',
            'title' => 'Private Manager Notification',
            'created_at' => now(),
        ]);

        $this->actingAs($employeeUser)
            ->patch(route('notifications.read', $notif))
            ->assertForbidden();
    }
}
