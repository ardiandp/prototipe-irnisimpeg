<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DisciplinaryAction;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\DisciplinaryActionSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisciplinaryActionTest extends TestCase
{
    use RefreshDatabase;

    protected User $hrManager;
    protected User $hrStaff;
    protected User $deptManager;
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
            DisciplinaryActionSeeder::class,
        ]);

        $this->hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $this->hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $this->deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $this->employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        // Target employee in IT department (managed by deptManager)
        $itDept = Department::where('code', 'IT')->firstOrFail();
        $this->employee = Employee::where('department_id', $itDept->id)->firstOrFail();
    }

    public function test_unauthorized_user_cannot_access_discipline_index(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('discipline.index'));
        $response->assertStatus(403);
    }

    public function test_authorized_hr_can_view_discipline_index(): void
    {
        $response = $this->actingAs($this->hrManager)->get(route('discipline.index'));
        $response->assertStatus(200);
        $response->assertSee('Disiplin');
        $response->assertSee('Total Tindakan Disiplin');
        $response->assertSee('Sanksi SP Aktif');

        $staffResponse = $this->actingAs($this->hrStaff)->get(route('discipline.index'));
        $staffResponse->assertStatus(200);
        $staffResponse->assertSee('Disiplin');
    }

    public function test_hr_can_create_disciplinary_action(): void
    {
        $payload = [
            'employee_id' => $this->employee->id,
            'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_2,
            'letter_number' => 'SP/2026/06/9999',
            'incident_date' => '2026-06-01',
            'start_date' => '2026-06-02',
            'end_date' => '2026-12-02',
            'violation_category' => 'code_of_conduct',
            'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
            'description' => 'Melakukan pelanggaran berat terhadap kode etik dan keselamatan kerja.',
            'penalty_details' => 'Diberikan SP 2 dan pemotongan tunjangan operasional selama 2 bulan.',
            'status' => DisciplinaryAction::STATUS_ACTIVE,
            'follow_up_notes' => 'Akan dievaluasi setiap bulan oleh HRD.',
        ];

        $response = $this->actingAs($this->hrManager)->post(route('discipline.store'), $payload);

        $response->assertRedirect(route('discipline.index'));
        $this->assertDatabaseHas('disciplinary_actions', [
            'employee_id' => $this->employee->id,
            'letter_number' => 'SP/2026/06/9999',
            'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_2,
            'status' => DisciplinaryAction::STATUS_ACTIVE,
        ]);
    }

    public function test_hr_can_update_disciplinary_action_status(): void
    {
        $action = DisciplinaryAction::where('status', DisciplinaryAction::STATUS_ACTIVE)->firstOrFail();

        $response = $this->actingAs($this->hrManager)->patch(route('discipline.status', $action), [
            'status' => DisciplinaryAction::STATUS_RESOLVED,
            'follow_up_notes' => 'Pegawai telah menyelesaikan masa pembinaan dengan baik.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('disciplinary_actions', [
            'id' => $action->id,
            'status' => DisciplinaryAction::STATUS_RESOLVED,
            'follow_up_notes' => 'Pegawai telah menyelesaikan masa pembinaan dengan baik.',
        ]);
    }

    public function test_disciplinary_tab_is_only_visible_to_authorized_roles_on_employee_detail(): void
    {
        $action = DisciplinaryAction::create([
            'employee_id' => $this->employee->id,
            'action_type' => DisciplinaryAction::TYPE_SUSPENSION,
            'letter_number' => 'SK/SKORSING/2026/999',
            'incident_date' => '2026-04-01',
            'start_date' => '2026-04-02',
            'end_date' => '2026-04-07',
            'violation_category' => 'code_of_conduct',
            'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
            'description' => 'Sanksi skorsing akibat perkelahian di area kerja.',
            'status' => DisciplinaryAction::STATUS_RESOLVED,
            'authorized_by_user_id' => $this->hrManager->id,
        ]);

        // 1. HR Manager (has discipline.view & global employee.view) can see tab and records
        $responseHr = $this->actingAs($this->hrManager)->get(route('employees.show', $this->employee));
        $responseHr->assertStatus(200);
        $responseHr->assertSee('Catatan Disiplin');
        $responseHr->assertSee('SK/SKORSING/2026/999');

        // 2. Department Manager (can view employee in their IT department, but DOES NOT have discipline.view)
        $responseDept = $this->actingAs($this->deptManager)->get(route('employees.show', $this->employee));
        $responseDept->assertStatus(200);
        $responseDept->assertDontSee('Catatan Disiplin');
        $responseDept->assertDontSee('SK/SKORSING/2026/999');

        // 3. Regular employee without discipline.view cannot see discipline index
        $responseEmp = $this->actingAs($this->employeeUser)->get(route('discipline.index'));
        $responseEmp->assertStatus(403);
    }
}
