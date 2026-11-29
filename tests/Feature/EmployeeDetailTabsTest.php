<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeDetailTabsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_employee_detail_displays_all_seven_tabs(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($hrStaff)->get(route('employees.show', $employee));

        $response->assertOk()
            ->assertSee('Personal', false)
            ->assertSee('Employment', false)
            ->assertSee('Family', false)
            ->assertSee('Education', false)
            ->assertSee('Work History', false)
            ->assertSee('Documents', false)
            ->assertSee('Attendance &amp; Leave', false);
    }

    public function test_hr_staff_can_add_family_education_and_work_history(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::factory()->create();

        $this->actingAs($hrStaff)->post(route('employees.families.store', $employee), [
            'name' => 'Rina Demo',
            'relationship' => 'spouse',
            'is_dependent' => true,
        ])->assertRedirect(route('employees.show', ['employee' => $employee, 'tab' => 'family']));

        $this->actingAs($hrStaff)->post(route('employees.educations.store', $employee), [
            'level' => 'S1',
            'institution' => 'Institut Teknologi Demo',
            'major' => 'Sistem Informasi',
            'graduation_year' => 2021,
        ])->assertRedirect(route('employees.show', ['employee' => $employee, 'tab' => 'education']));

        $this->actingAs($hrStaff)->post(route('employees.work-histories.store', $employee), [
            'company_name' => 'PT Sebelumnya',
            'position_title' => 'Developer',
        ])->assertRedirect(route('employees.show', ['employee' => $employee, 'tab' => 'work-history']));

        $this->assertDatabaseHas('employee_families', ['employee_id' => $employee->id, 'name' => 'Rina Demo']);
        $this->assertDatabaseHas('employee_educations', ['employee_id' => $employee->id, 'institution' => 'Institut Teknologi Demo']);
        $this->assertDatabaseHas('employee_work_histories', ['employee_id' => $employee->id, 'company_name' => 'PT Sebelumnya']);
    }

    public function test_department_manager_cannot_add_employee_profile_subrecords(): void
    {
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $employee = Employee::factory()->create(['department_id' => $itDept->id]);

        $this->actingAs($deptManager)
            ->post(route('employees.families.store', $employee), [
                'name' => 'Unauthorized',
                'relationship' => 'spouse',
            ])
            ->assertForbidden();
    }
}
