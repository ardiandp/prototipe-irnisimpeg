<?php

namespace Tests\Feature;

use App\Models\CareerTransition;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\CareerTransitionSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationStructureAndHistoryTest extends TestCase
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
            CareerTransitionSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_organization_structure(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('organization.structure.index'));
        $response->assertOk();
        $response->assertSee('Bagan Struktur &amp; Histori Organisasi', false);
        $response->assertSee('Departemen Aktif');
        $response->assertSee('Bagan Hierarki Struktur Jabatan Perusahaan');
        $response->assertSee('Linimasa Pergerakan');

        $responseStaff = $this->actingAs($hrStaff)->get(route('organization.structure.index'));
        $responseStaff->assertOk();
    }

    public function test_unauthorized_user_cannot_view_organization_structure(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('organization.structure.index'))
            ->assertForbidden();

        $this->actingAs($deptManager)
            ->get(route('organization.structure.index'))
            ->assertForbidden();
    }

    public function test_employee_show_displays_career_transitions_history(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        // Get an employee who has a career transition
        $transition = CareerTransition::firstOrFail();
        $employee = $transition->employee;

        $response = $this->actingAs($hrManager)->get(route('employees.show', $employee));
        $response->assertOk();
        $response->assertSee('Riwayat Karier');
        $response->assertSee($transition->letter_number);
        $response->assertSee($transition->type_label);
    }

    public function test_organization_structure_shows_departments_and_headcount(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('organization.structure.index'));
        $response->assertOk();
        $response->assertSee('Unit Departemen &amp; Cabang', false);
        $response->assertSee('Pegawai');
    }
}
