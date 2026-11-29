<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobGrade;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeSchemaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_employee_schema_relations_and_active_scopes_work(): void
    {
        $company = Company::firstOrFail();
        $branch = Branch::firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $position = Position::where('code', 'IT-DEV')->firstOrFail();
        $grade = JobGrade::where('code', 'G2')->firstOrFail();

        $manager = Employee::factory()->create([
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'department_id' => $itDept->id,
            'is_active' => true,
        ]);

        $employee = Employee::factory()->create([
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'department_id' => $itDept->id,
            'position_id' => $position->id,
            'job_grade_id' => $grade->id,
            'manager_id' => $manager->id,
            'is_active' => true,
        ]);

        $inactive = Employee::factory()->inactive()->create([
            'company_id' => $company->id,
            'department_id' => $itDept->id,
        ]);

        $employee->families()->create(['name' => 'Siti Demo', 'relationship' => 'spouse', 'is_dependent' => true]);
        $employee->educations()->create(['level' => 'S1', 'institution' => 'Universitas Contoh', 'major' => 'Informatika', 'graduation_year' => 2020]);
        $employee->workHistories()->create(['company_name' => 'PT Lama', 'position_title' => 'Junior Dev']);

        $this->assertSame($company->id, $employee->company->id);
        $this->assertSame($itDept->id, $employee->department->id);
        $this->assertSame($manager->id, $employee->manager->id);
        $this->assertCount(1, $manager->subordinates);
        $this->assertCount(1, $employee->families);
        $this->assertCount(1, $employee->educations);
        $this->assertCount(1, $employee->workHistories);

        $this->assertSame(2, Employee::active()->count());
        $this->assertSame(1, Employee::inactive()->count());
        $this->assertFalse($inactive->is_active);
    }

    public function test_employee_policy_enforces_data_scope(): void
    {
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $hrDept = Department::where('code', 'HR')->firstOrFail();

        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();

        $itEmployee = Employee::factory()->create([
            'user_id' => $employeeUser->id,
            'department_id' => $itDept->id,
        ]);
        $hrEmployee = Employee::factory()->create([
            'department_id' => $hrDept->id,
        ]);

        // HR Staff can view both
        $this->assertTrue($hrStaff->can('view', $itEmployee));
        $this->assertTrue($hrStaff->can('view', $hrEmployee));

        // Department Manager (IT) can view IT employee, not HR employee
        $this->assertTrue($deptManager->can('view', $itEmployee));
        $this->assertFalse($deptManager->can('view', $hrEmployee));

        // Employee can only view self
        $this->assertTrue($employeeUser->can('view', $itEmployee));
        $this->assertFalse($employeeUser->can('view', $hrEmployee));
    }
}
