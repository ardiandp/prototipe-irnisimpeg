<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use App\Services\DataScopeService;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataScopeTest extends TestCase
{
    use RefreshDatabase;

    private DataScopeService $dataScope;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
        $this->dataScope = app(DataScopeService::class);
    }

    public function test_super_admin_and_hr_have_global_data_scope(): void
    {
        $admin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $financeDept = Department::where('code', 'FIN')->firstOrFail();

        $this->assertSame(DataScopeService::SCOPE_ALL, $this->dataScope->resolveScope($admin));
        $this->assertSame(DataScopeService::SCOPE_ALL, $this->dataScope->resolveScope($hrManager));
        $this->assertTrue($this->dataScope->canAccessDepartment($hrManager, $financeDept->id));
        $this->assertTrue($this->dataScope->canAccessUserRecord($hrManager, $employee->id, $financeDept->id));
    }

    public function test_department_manager_is_scoped_to_managed_departments(): void
    {
        $manager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $itDept = Department::where('code', 'IT')->firstOrFail();
        $financeDept = Department::where('code', 'FIN')->firstOrFail();

        $this->assertSame(DataScopeService::SCOPE_DEPARTMENT, $this->dataScope->resolveScope($manager));
        $this->assertTrue($this->dataScope->canAccessDepartment($manager, $itDept->id));
        $this->assertFalse($this->dataScope->canAccessDepartment($manager, $financeDept->id));

        // Can access team member in IT, cannot access member in Finance
        $this->assertTrue($this->dataScope->canAccessUserRecord($manager, $employee->id, $itDept->id));
        $this->assertFalse($this->dataScope->canAccessUserRecord($manager, $employee->id, $financeDept->id));

        // DepartmentPolicy respects managed department scope
        $this->assertTrue($manager->can('view', $itDept));
        $this->assertFalse($manager->can('view', $financeDept));
    }

    public function test_employee_and_functional_roles_are_scoped_to_self_for_personal_records(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();

        $this->assertSame(DataScopeService::SCOPE_SELF, $this->dataScope->resolveScope($employee));
        $this->assertSame(DataScopeService::SCOPE_SELF, $this->dataScope->resolveScope($recruiter));

        $this->assertTrue($this->dataScope->canAccessUserRecord($employee, $employee->id, $itDept->id));
        $this->assertFalse($this->dataScope->canAccessUserRecord($employee, $recruiter->id, $itDept->id));
        $this->assertFalse($this->dataScope->canAccessDepartment($employee, $itDept->id));
    }
}
