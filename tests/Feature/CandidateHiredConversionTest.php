<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobVacancy;
use App\Models\Position;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateHiredConversionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_admin_can_view_hire_form_and_convert_candidate_to_employee(): void
    {
        // hr.manager has recruitment.manage and employee.manage
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();
        $company = Company::firstOrFail();

        $vacancy = JobVacancy::create([
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'code' => 'VAC-TEST-HIRE-001',
            'title' => 'Senior Frontend Developer',
            'quota' => 1,
            'status' => 'open',
        ]);

        $candidate = Candidate::create([
            'job_vacancy_id' => $vacancy->id,
            'candidate_number' => 'CND-20261129-0088',
            'name' => 'Bambang Sudiro',
            'email' => 'bambang.sudiro@example.com',
            'phone' => '081234567800',
            'stage' => 'offered',
        ]);

        // 1. Visit hire form
        $response = $this->actingAs($hrManager)->get(route('recruitment.candidates.hire-form', $candidate));
        $response->assertOk();
        $response->assertSee('Master Data Pegawai Baru');
        $response->assertSee('Bambang Sudiro');

        // 2. Submit conversion to employee
        $postResponse = $this->actingAs($hrManager)->post(route('recruitment.candidates.hire', $candidate), [
            'company_id' => $company->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'employee_number' => 'EMP-TEST-HIRED-01',
            'full_name' => 'Bambang Sudiro',
            'email' => 'bambang.sudiro@example.com',
            'phone' => '081234567800',
            'gender' => 'male',
            'employment_type' => 'permanent',
            'join_date' => now()->toDateString(),
        ]);

        $newEmployee = Employee::where('employee_number', 'EMP-TEST-HIRED-01')->firstOrFail();
        $postResponse->assertRedirect(route('employees.show', $newEmployee));

        // 3. Verify candidate updated to hired and linked
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'stage' => 'hired',
            'hired_employee_id' => $newEmployee->id,
        ]);
        $this->assertNotNull($candidate->fresh()->hired_date);

        // 4. Verify employee change log recorded with source candidate
        $this->assertDatabaseHas('employee_change_logs', [
            'employee_id' => $newEmployee->id,
            'event_type' => 'created',
        ]);

        // 5. Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'recruitment.candidate_hired',
        ]);

        // 6. Candidate already hired cannot be hired again
        $repeatResponse = $this->actingAs($hrManager)->get(route('recruitment.candidates.hire-form', $candidate));
        $repeatResponse->assertStatus(400);
    }
}
