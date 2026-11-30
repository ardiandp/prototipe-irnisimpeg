<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\AssetSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $hrManager;
    protected User $assetOfficer;
    protected User $employeeUser;
    protected Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
            AssetSeeder::class,
        ]);

        $this->hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $this->assetOfficer = User::where('email', 'asset@simpeg-irnis.test')->firstOrFail();
        $this->employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->employee = Employee::firstOrFail();
    }

    public function test_unauthorized_user_cannot_view_asset_assignments(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('assets.assignments.index'));
        $response->assertStatus(403);
    }

    public function test_authorized_officer_can_view_asset_assignments(): void
    {
        $response = $this->actingAs($this->assetOfficer)->get(route('assets.assignments.index'));
        $response->assertStatus(200);
        $response->assertSee('Log Serah Terima &amp; Pengembalian Aset', false);
        $response->assertSee('Total Transaksi Alokasi');
        $response->assertSee('Sedang Dipinjamkan');
        $response->assertSee('Sudah Dikembalikan');
    }

    public function test_asset_officer_can_handover_available_asset_to_employee(): void
    {
        $availableAsset = Asset::where('status', Asset::STATUS_AVAILABLE)->firstOrFail();

        $payload = [
            'asset_id' => $availableAsset->id,
            'employee_id' => $this->employee->id,
            'handover_number' => 'BAST-HO-TEST-9999',
            'assigned_date' => '2026-11-20',
            'condition_on_assignment' => Asset::CONDITION_GOOD,
            'assignment_notes' => 'Penyerahan laptop cadangan kantor.',
        ];

        $response = $this->actingAs($this->assetOfficer)->post(route('assets.assignments.handover'), $payload);

        $response->assertRedirect(route('assets.assignments.index'));
        $this->assertDatabaseHas('asset_assignments', [
            'asset_id' => $availableAsset->id,
            'employee_id' => $this->employee->id,
            'handover_number' => 'BAST-HO-TEST-9999',
            'status' => AssetAssignment::STATUS_ACTIVE,
        ]);

        $this->assertDatabaseHas('assets', [
            'id' => $availableAsset->id,
            'status' => Asset::STATUS_ASSIGNED,
            'current_employee_id' => $this->employee->id,
        ]);
    }

    public function test_cannot_handover_already_assigned_asset(): void
    {
        $assignedAsset = Asset::where('status', Asset::STATUS_ASSIGNED)->firstOrFail();

        $payload = [
            'asset_id' => $assignedAsset->id,
            'employee_id' => $this->employee->id,
            'handover_number' => 'BAST-FAIL-001',
            'assigned_date' => '2026-11-20',
            'condition_on_assignment' => Asset::CONDITION_GOOD,
        ];

        $response = $this->actingAs($this->assetOfficer)->post(route('assets.assignments.handover'), $payload);
        $response->assertSessionHasErrors(['asset_id']);
    }

    public function test_asset_officer_can_process_return_of_assigned_asset(): void
    {
        $activeAssignment = AssetAssignment::where('status', AssetAssignment::STATUS_ACTIVE)->firstOrFail();
        $asset = $activeAssignment->asset;

        $payload = [
            'return_number' => 'BAST-RET-TEST-0001',
            'returned_date' => '2026-11-30',
            'condition_on_return' => Asset::CONDITION_GOOD,
            'next_asset_status' => Asset::STATUS_AVAILABLE,
            'return_notes' => 'Aset dikembalikan dalam keadaan bersih dan normal.',
        ];

        $response = $this->actingAs($this->assetOfficer)->put(route('assets.assignments.return', $activeAssignment), $payload);

        $response->assertRedirect(route('assets.assignments.index'));
        $this->assertDatabaseHas('asset_assignments', [
            'id' => $activeAssignment->id,
            'status' => AssetAssignment::STATUS_RETURNED,
            'return_number' => 'BAST-RET-TEST-0001',
            'condition_on_return' => Asset::CONDITION_GOOD,
        ]);

        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'status' => Asset::STATUS_AVAILABLE,
            'current_employee_id' => null,
            'condition' => Asset::CONDITION_GOOD,
        ]);
    }

    public function test_process_return_with_maintenance_status_updates_asset_correctly(): void
    {
        $activeAssignment = AssetAssignment::where('status', AssetAssignment::STATUS_ACTIVE)->firstOrFail();
        $asset = $activeAssignment->asset;

        $payload = [
            'return_number' => 'BAST-RET-MAINT-0002',
            'returned_date' => '2026-11-30',
            'condition_on_return' => Asset::CONDITION_DAMAGED,
            'next_asset_status' => Asset::STATUS_MAINTENANCE,
            'return_notes' => 'Layar bergaris, dialihkan ke divisi servis.',
        ];

        $response = $this->actingAs($this->assetOfficer)->put(route('assets.assignments.return', $activeAssignment), $payload);

        $response->assertRedirect(route('assets.assignments.index'));
        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'status' => Asset::STATUS_MAINTENANCE,
            'current_employee_id' => null,
            'condition' => Asset::CONDITION_DAMAGED,
        ]);
    }
}
