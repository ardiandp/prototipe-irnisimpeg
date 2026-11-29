<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovalWorkflowModelTest extends TestCase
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

    public function test_submitting_approval_request_resolves_manager_and_timestamps(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        /** @var ApprovalWorkflowService $service */
        $service = app(ApprovalWorkflowService::class);

        $approval = $service->submit(
            requester: $employeeUser,
            requestType: 'leave',
            title: 'Pengajuan Cuti Tahunan 2 Hari',
            description: 'Keperluan keluarga'
        );

        $this->assertSame(ApprovalRequest::STATUS_PENDING, $approval->status);
        $this->assertSame($employeeUser->id, $approval->requester_user_id);
        $this->assertSame($managerUser->id, $approval->approver_user_id);
        $this->assertNotNull($approval->submitted_at);
        $this->assertNull($approval->decided_at);

        $this->assertSame(1, ApprovalRequest::pending()->forApprover($managerUser)->count());
    }
}
