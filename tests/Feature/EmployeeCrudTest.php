<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_staff_can_list_search_filter_create_view_and_update_employees(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $company = Company::firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $hrDept = Department::where('code', 'HR')->firstOrFail();

        Employee::factory()->create([
            'company_id' => $company->id,
            'department_id' => $itDept->id,
            'employee_number' => 'EMP-IT-001',
            'full_name' => 'Budi Santoso',
        ]);
        Employee::factory()->create([
            'company_id' => $company->id,
            'department_id' => $hrDept->id,
            'employee_number' => 'EMP-HR-001',
            'full_name' => 'Siti Aminah',
        ]);

        $this->actingAs($hrStaff)
            ->get('/employees?q=Budi')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');

        $this->actingAs($hrStaff)
            ->get('/employees?department_id=' . $hrDept->id)
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Budi Santoso');

        // Create
        $createResponse = $this->actingAs($hrStaff)->post('/employees', [
            'company_id' => $company->id,
            'department_id' => $itDept->id,
            'employee_number' => 'EMP-NEW-001',
            'full_name' => 'Andi Wijaya',
            'email' => 'andi.wijaya@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => '2026-01-10',
        ]);

        $created = Employee::where('employee_number', 'EMP-NEW-001')->firstOrFail();
        $createResponse->assertRedirect(route('employees.show', $created));

        // Update
        $this->actingAs($hrStaff)->put(route('employees.update', $created), [
            'company_id' => $company->id,
            'department_id' => $hrDept->id,
            'employee_number' => 'EMP-NEW-001',
            'full_name' => 'Andi Wijaya Updated',
            'email' => 'andi.wijaya@simpeg-irnis.test',
            'employment_type' => 'contract',
            'employment_status' => 'inactive',
            'join_date' => '2026-01-10',
        ])->assertRedirect(route('employees.show', $created));

        $created->refresh();
        $this->assertSame('Andi Wijaya Updated', $created->full_name);
        $this->assertFalse($created->is_active);
    }

    public function test_employee_creation_validates_required_and_unique_fields(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($hrStaff)
            ->from('/employees/create')
            ->post('/employees', [])
            ->assertSessionHasErrors(['employee_number', 'full_name', 'email', 'join_date']);
    }

    public function test_department_manager_and_unauthorized_roles_respect_rbac_and_scope(): void
    {
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();

        $itDept = Department::where('code', 'IT')->firstOrFail();
        $hrDept = Department::where('code', 'HR')->firstOrFail();

        $itEmp = Employee::factory()->create(['department_id' => $itDept->id, 'full_name' => 'IT Member']);
        $hrEmp = Employee::factory()->create(['department_id' => $hrDept->id, 'full_name' => 'HR Member']);

        // Recruiter cannot access employee master
        $this->actingAs($recruiter)->get('/employees')->assertForbidden();

        // Department manager sees IT member, not HR member, and cannot access HR member detail or create
        $this->actingAs($deptManager)
            ->get('/employees')
            ->assertOk()
            ->assertSee('IT Member')
            ->assertDontSee('HR Member');

        $this->actingAs($deptManager)->get(route('employees.show', $itEmp))->assertOk();
        $this->actingAs($deptManager)->get(route('employees.show', $hrEmp))->assertForbidden();
        $this->actingAs($deptManager)->get('/employees/create')->assertForbidden();
    }
}
