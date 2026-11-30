<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\AssetSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetTest extends TestCase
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

    public function test_unauthorized_user_cannot_view_assets_index(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('assets.index'));
        $response->assertStatus(403);
    }

    public function test_authorized_users_can_view_assets_index(): void
    {
        $response = $this->actingAs($this->assetOfficer)->get(route('assets.index'));
        $response->assertStatus(200);
        $response->assertSee('Master Aset');
        $response->assertSee('Total Aset Tercatat');
        $response->assertSee('Tersedia di Gudang');
        $response->assertSee('AST-LPT-2026-001');

        $hrResponse = $this->actingAs($this->hrManager)->get(route('assets.index'));
        $hrResponse->assertStatus(200);
        $hrResponse->assertSee('Master Aset');
    }

    public function test_asset_officer_can_create_new_asset(): void
    {
        $category = AssetCategory::firstOrFail();

        $payload = [
            'asset_code' => 'AST-NEW-2026-999',
            'name' => 'Mac Mini M4 Pro Workstation',
            'asset_category_id' => $category->id,
            'brand' => 'Apple',
            'model_type' => 'M4 Pro 24GB 512GB',
            'serial_number' => 'C02TEST999',
            'purchase_date' => '2026-11-01',
            'purchase_cost' => 22000000,
            'condition' => Asset::CONDITION_GOOD,
            'status' => Asset::STATUS_AVAILABLE,
            'specifications' => 'Thunderbolt 5, HDMI, 10Gbps Ethernet',
            'notes' => 'Aset workstation pengadaan baru',
        ];

        $response = $this->actingAs($this->assetOfficer)->post(route('assets.store'), $payload);

        $response->assertRedirect(route('assets.index'));
        $this->assertDatabaseHas('assets', [
            'asset_code' => 'AST-NEW-2026-999',
            'name' => 'Mac Mini M4 Pro Workstation',
            'status' => Asset::STATUS_AVAILABLE,
        ]);
    }

    public function test_asset_officer_can_update_asset(): void
    {
        $asset = Asset::where('status', Asset::STATUS_AVAILABLE)->firstOrFail();

        $response = $this->actingAs($this->assetOfficer)->put(route('assets.update', $asset), [
            'name' => $asset->name . ' (Updated)',
            'asset_category_id' => $asset->asset_category_id,
            'condition' => Asset::CONDITION_FAIR,
            'status' => Asset::STATUS_MAINTENANCE,
            'specifications' => 'Dalam perawatan berkala software/hardware',
            'notes' => 'Dikirim ke servis center',
        ]);

        $response->assertRedirect(route('assets.index'));
        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'condition' => Asset::CONDITION_FAIR,
            'status' => Asset::STATUS_MAINTENANCE,
        ]);
    }

    public function test_asset_officer_can_create_new_category(): void
    {
        $payload = [
            'name' => 'Peralatan Audio Visual & Proyektor',
            'code' => 'AUDIO-VIS',
            'description' => 'Proyektor ruang rapat dan mikrofon konferensi',
            'is_active' => true,
        ];

        $response = $this->actingAs($this->assetOfficer)->post(route('assets.categories.store'), $payload);

        $response->assertRedirect(route('assets.index'));
        $this->assertDatabaseHas('asset_categories', [
            'code' => 'AUDIO-VIS',
            'name' => 'Peralatan Audio Visual & Proyektor',
        ]);
    }

    public function test_assigned_asset_displays_on_employee_detail_page(): void
    {
        $asset = Asset::where('status', Asset::STATUS_ASSIGNED)
            ->whereNotNull('current_employee_id')
            ->firstOrFail();

        $employee = $asset->currentEmployee;

        $response = $this->actingAs($this->hrManager)->get(route('employees.show', $employee));
        $response->assertStatus(200);
        $response->assertSee('Aset &amp; Inventaris', false);
        $response->assertSee($asset->asset_code);
        $response->assertSee($asset->name);
    }
}
