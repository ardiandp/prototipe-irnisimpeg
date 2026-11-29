<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\JobGrade;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_seeder_creates_demo_structure_with_hierarchy(): void
    {
        $this->seed([DemoUserSeeder::class, OrganizationSeeder::class]);

        $this->assertSame(1, Company::count());
        $this->assertSame(3, Branch::count());
        $this->assertSame(8, Department::count());
        $this->assertSame(5, JobGrade::count());
        $this->assertSame(24, Position::count());

        $itDev = Position::where('code', 'IT-DEV')->firstOrFail();
        $this->assertSame('Software Engineering Lead', $itDev->reportsTo?->title);
    }

    public function test_guests_cannot_access_organization_pages(): void
    {
        $this->get('/organization/branches')->assertRedirect('/login');
        $this->get('/organization/departments')->assertRedirect('/login');
        $this->get('/organization/positions')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_and_create_organization_entities(): void
    {
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
        $user = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();
        $company = Company::firstOrFail();

        $this->actingAs($user)
            ->get('/organization/branches')
            ->assertStatus(200)
            ->assertSee('Kantor Pusat Jakarta');

        $this->actingAs($user)
            ->post('/organization/branches', [
                'company_id' => $company->id,
                'code' => 'BR-SMG',
                'name' => 'Cabang Semarang',
                'city' => 'Semarang',
            ])
            ->assertRedirect('/organization/branches');

        $this->assertDatabaseHas('branches', ['code' => 'BR-SMG']);

        $this->actingAs($user)
            ->get('/organization/departments')
            ->assertStatus(200)
            ->assertSee('Human Resources');

        $this->actingAs($user)
            ->get('/organization/positions')
            ->assertStatus(200)
            ->assertSee('Managing Director');
    }

    public function test_branch_creation_validates_required_fields(): void
    {
        $this->seed([DemoUserSeeder::class, RbacSeeder::class]);
        $user = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($user)
            ->from('/organization/branches')
            ->post('/organization/branches', [])
            ->assertSessionHasErrors(['company_id', 'code', 'name']);
    }
}
