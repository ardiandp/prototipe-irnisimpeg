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

class EmployeeHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_creating_updating_and_deactivating_employee_records_change_logs(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $company = Company::firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $hrDept = Department::where('code', 'HR')->firstOrFail();

        $this->actingAs($hrStaff)->post('/employees', [
            'company_id' => $company->id,
            'department_id' => $itDept->id,
            'employee_number' => 'EMP-LOG-001',
            'full_name' => 'Pegawai Histori',
            'email' => 'histori@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => '2026-01-15',
        ])->assertRedirect();

        $employee = Employee::where('employee_number', 'EMP-LOG-001')->firstOrFail();
        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $employee->id,
            'event_type' => 'created',
        ]);

        $this->actingAs($hrStaff)->put(route('employees.update', $employee), [
            'company_id' => $company->id,
            'department_id' => $hrDept->id,
            'employee_number' => 'EMP-LOG-001',
            'full_name' => 'Pegawai Histori',
            'email' => 'histori@simpeg-irnis.test',
            'employment_type' => 'permanent',
            'employment_status' => 'active',
            'join_date' => '2026-01-15',
        ])->assertRedirect();

        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $employee->id,
            'event_type' => 'updated',
        ]);

        // Deactivate instead of hard delete
        $this->actingAs($hrStaff)
            ->patch(route('employees.deactivate', $employee))
            ->assertRedirect(route('employees.show', $employee));

        $employee->refresh();
        $this->assertFalse($employee->is_active);
        $this->assertSame('inactive', $employee->employment_status);
        $this->assertNotNull($employee->end_date);

        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $employee->id,
            'event_type' => 'deactivated',
        ]);

        $this->actingAs($hrStaff)
            ->get(route('employees.show', $employee))
            ->assertOk()
            ->assertSee('History (3)', false);
    }

    public function test_unauthorized_roles_cannot_deactivate_employee(): void
    {
        $deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $employee = Employee::factory()->create(['department_id' => $itDept->id]);

        $this->actingAs($deptManager)
            ->patch(route('employees.deactivate', $employee))
            ->assertForbidden();

        $this->assertTrue($employee->fresh()->is_active);
    }
}
