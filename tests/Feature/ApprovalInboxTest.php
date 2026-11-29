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

class ApprovalInboxTest extends TestCase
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

    public function test_assigned_approver_can_view_and_approve_or_reject_with_notes(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $managerUser = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        /** @var ApprovalWorkflowService $workflow */
        $workflow = app(ApprovalWorkflowService::class);
        $approval = $workflow->submit($employeeUser, 'leave', 'Cuti Tahunan Demo', 'Libur keluarga');

        $this->actingAs($managerUser)
            ->get('/approvals')
            ->assertOk()
            ->assertSee('Cuti Tahunan Demo');

        // Rejecting without notes fails validation
        $this->actingAs($managerUser)
            ->from('/approvals')
            ->post(route('approvals.decide', $approval), [
                'decision' => 'rejected',
                'decision_notes' => '',
            ])
            ->assertSessionHasErrors('decision_notes');

        // Approve succeeds
        $this->actingAs($managerUser)
            ->post(route('approvals.decide', $approval), [
                'decision' => 'approved',
                'decision_notes' => 'Disetujui untuk 2 hari.',
            ])
            ->assertRedirect('/approvals');

        $approval->refresh();
        $this->assertSame(ApprovalRequest::STATUS_APPROVED, $approval->status);
        $this->assertSame('Disetujui untuk 2 hari.', $approval->decision_notes);
        $this->assertNotNull($approval->decided_at);
    }

    public function test_unauthorized_user_cannot_view_or_decide_approval(): void
    {
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $otherManager = User::factory()->create();

        /** @var ApprovalWorkflowService $workflow */
        $workflow = app(ApprovalWorkflowService::class);
        $approval = $workflow->submit($employeeUser, 'overtime', 'Lembur Rilis');

        // Employee cannot view approval inbox
        $this->actingAs($employeeUser)->get('/approvals')->assertForbidden();

        // HR Staff can view inbox, but cannot act (no approval.act permission)
        $this->actingAs($hrStaff)->get('/approvals')->assertOk();
        $this->actingAs($hrStaff)->post(route('approvals.decide', $approval), [
            'decision' => 'approved',
        ])->assertForbidden();

        // Unassigned user cannot act
        $this->actingAs($otherManager)->post(route('approvals.decide', $approval), [
            'decision' => 'approved',
        ])->assertForbidden();
    }
}
