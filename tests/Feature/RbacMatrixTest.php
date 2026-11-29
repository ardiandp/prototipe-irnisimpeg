<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use App\Services\DataScopeService;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RbacMatrixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    /**
     * @return array<string, array{0: string, 1: bool, 2: bool}>
     */
    public static function organizationAccessProvider(): array
    {
        return [
            'super_admin' => ['admin@simpeg-irnis.test', true, true],
            'hr_manager' => ['hr.manager@simpeg-irnis.test', true, true],
            'hr_staff' => ['hr.staff@simpeg-irnis.test', true, false],
            'department_manager' => ['manager@simpeg-irnis.test', false, false],
            'recruiter' => ['recruiter@simpeg-irnis.test', false, false],
            'payroll_officer' => ['payroll@simpeg-irnis.test', false, false],
            'asset_officer' => ['asset@simpeg-irnis.test', false, false],
            'employee' => ['employee@simpeg-irnis.test', false, false],
        ];
    }

    public function test_all_eight_demo_accounts_can_login_and_access_dashboard(): void
    {
        foreach (DemoUserSeeder::accounts() as $account) {
            $this->post('/login', [
                'email' => $account['email'],
                'password' => DemoUserSeeder::DEMO_PASSWORD,
            ])->assertRedirect('/dashboard');

            $this->get('/dashboard')->assertOk();
            $this->post('/logout')->assertRedirect('/login');
        }
    }

    #[DataProvider('organizationAccessProvider')]
    public function test_organization_route_and_action_access_matrix(
        string $email,
        bool $canView,
        bool $canManage
    ): void {
        $user = User::where('email', $email)->firstOrFail();
        $company = Company::firstOrFail();

        $viewResponse = $this->actingAs($user)->get('/organization/branches');
        $canView ? $viewResponse->assertOk() : $viewResponse->assertForbidden();

        $createResponse = $this->actingAs($user)->post('/organization/branches', [
            'company_id' => $company->id,
            'code' => 'BR-TEST-' . $user->id,
            'name' => 'Cabang Uji ' . $user->id,
        ]);

        if ($canManage) {
            $createResponse->assertRedirect('/organization/branches');
            $this->assertDatabaseHas('branches', ['code' => 'BR-TEST-' . $user->id]);
        } else {
            $createResponse->assertForbidden();
        }
    }

    public function test_functional_roles_respect_module_boundaries(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $payroll = User::where('email', 'payroll@simpeg-irnis.test')->firstOrFail();
        $asset = User::where('email', 'asset@simpeg-irnis.test')->firstOrFail();

        $this->assertFalse($hrManager->hasPermission('admin.manage'));
        $this->assertTrue($hrManager->hasPermission('employee.manage'));

        $this->assertTrue($recruiter->hasPermission('recruitment.manage'));
        $this->assertFalse($recruiter->hasPermission('payroll.view'));
        $this->assertFalse($recruiter->hasPermission('employee.view'));

        $this->assertTrue($payroll->hasPermission('payroll.view'));
        $this->assertFalse($payroll->hasPermission('admin.manage'));

        $this->assertTrue($asset->hasPermission('asset.manage'));
        $this->assertFalse($asset->hasPermission('payroll.view'));
    }

    public function test_cross_department_and_cross_employee_data_isolation(): void
    {
        $dataScope = app(DataScopeService::class);

        $manager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $employeeA = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $employeeB = User::where('email', 'asset@simpeg-irnis.test')->firstOrFail();

        $itDept = Department::where('code', 'IT')->firstOrFail();
        $hrDept = Department::where('code', 'HR')->firstOrFail();

        // Manager only manages IT, not HR
        $this->assertTrue($dataScope->canAccessDepartment($manager, $itDept->id));
        $this->assertFalse($dataScope->canAccessDepartment($manager, $hrDept->id));
        $this->assertTrue($dataScope->canAccessUserRecord($manager, $employeeA->id, $itDept->id));
        $this->assertFalse($dataScope->canAccessUserRecord($manager, $employeeA->id, $hrDept->id));

        // Employee A cannot access Employee B's record
        $this->assertTrue($dataScope->canAccessUserRecord($employeeA, $employeeA->id, $itDept->id));
        $this->assertFalse($dataScope->canAccessUserRecord($employeeA, $employeeB->id, $itDept->id));
    }
}
