<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_all_eight_demo_roles_are_seeded_and_assigned(): void
    {
        $this->assertSame(8, Role::count());

        $admin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->assertTrue($admin->hasRole('super_admin'));
        $this->assertTrue($admin->hasPermission('admin.manage'));

        $this->assertTrue($hrManager->hasRole('hr_manager'));
        $this->assertTrue($hrManager->hasPermission('employee.manage'));
        $this->assertFalse($hrManager->hasPermission('admin.manage'));

        $this->assertTrue($employee->hasRole('employee'));
        $this->assertTrue($employee->hasPermission('ess.view'));
        $this->assertFalse($employee->hasPermission('organization.view'));
    }

    public function test_unauthorized_roles_receive_403_on_organization_routes(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)->get('/organization/branches')->assertForbidden();
        $this->actingAs($recruiter)->get('/organization/departments')->assertForbidden();

        // HR Staff can view organization, but cannot create/manage organization
        $this->actingAs($hrStaff)->get('/organization/branches')->assertOk();
        $this->actingAs($hrStaff)->post('/organization/branches', [])->assertForbidden();
    }

    public function test_sidebar_menu_is_filtered_by_user_permissions(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $admin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Employee Self Service', false)
            ->assertDontSee('Master Pegawai', false)
            ->assertDontSee('Administrasi Sistem', false);

        $this->actingAs($recruiter)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Rekrutmen', false)
            ->assertDontSee('Master Pegawai', false)
            ->assertDontSee('Administrasi Sistem', false);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Administrasi Sistem', false)
            ->assertSee('Master Pegawai', false);
    }
}
