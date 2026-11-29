<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\JobGrade;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::updateOrCreate(
            ['code' => 'IRNIS'],
            [
                'name' => 'PT Irnis Nusantara Sejahtera',
                'industry' => 'Manufaktur & Teknologi',
                'email' => 'info@simpeg-irnis.test',
                'phone' => '021-5550100',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
                'is_active' => true,
            ]
        );

        $branches = [
            [
                'code' => 'HQ-JKT',
                'name' => 'Kantor Pusat Jakarta',
                'city' => 'Jakarta',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
                'phone' => '021-5550100',
                'is_headquarters' => true,
            ],
            [
                'code' => 'BR-SBY',
                'name' => 'Cabang Surabaya',
                'city' => 'Surabaya',
                'address' => 'Jl. Basuki Rahmat No. 88, Surabaya',
                'phone' => '031-5550200',
                'is_headquarters' => false,
            ],
            [
                'code' => 'BR-BDG',
                'name' => 'Cabang Bandung',
                'city' => 'Bandung',
                'address' => 'Jl. Asia Afrika No. 45, Bandung',
                'phone' => '022-5550300',
                'is_headquarters' => false,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['code' => $branch['code']],
                array_merge($branch, ['company_id' => $company->id, 'is_active' => true])
            );
        }

        $deptManagerUser = User::where('email', 'manager@simpeg-irnis.test')->first();
        $hrManagerUser = User::where('email', 'hr.manager@simpeg-irnis.test')->first();

        $departmentsData = [
            ['code' => 'HR', 'name' => 'Human Resources', 'cost_center' => 'CC-100', 'manager_user_id' => $hrManagerUser?->id],
            ['code' => 'FIN', 'name' => 'Finance', 'cost_center' => 'CC-200', 'manager_user_id' => null],
            ['code' => 'IT', 'name' => 'IT', 'cost_center' => 'CC-300', 'manager_user_id' => $deptManagerUser?->id],
            ['code' => 'PRD', 'name' => 'Production', 'cost_center' => 'CC-400', 'manager_user_id' => null],
            ['code' => 'WHS', 'name' => 'Warehouse', 'cost_center' => 'CC-500', 'manager_user_id' => null],
            ['code' => 'SLS', 'name' => 'Sales', 'cost_center' => 'CC-600', 'manager_user_id' => null],
            ['code' => 'MKT', 'name' => 'Marketing', 'cost_center' => 'CC-700', 'manager_user_id' => null],
            ['code' => 'GA', 'name' => 'General Affairs', 'cost_center' => 'CC-800', 'manager_user_id' => null],
        ];

        $departments = [];
        foreach ($departmentsData as $dept) {
            $departments[$dept['code']] = Department::updateOrCreate(
                ['code' => $dept['code']],
                array_merge($dept, ['company_id' => $company->id, 'is_active' => true])
            );
        }

        $gradesData = [
            ['code' => 'G1', 'name' => 'Staff / Operator', 'level' => 1, 'description' => 'Pelaksana operasional & administrasi'],
            ['code' => 'G2', 'name' => 'Senior Staff', 'level' => 2, 'description' => 'Staf senior & spesialis'],
            ['code' => 'G3', 'name' => 'Supervisor / Lead', 'level' => 3, 'description' => 'Koordinator tim & pengawas lini'],
            ['code' => 'G4', 'name' => 'Manager', 'level' => 4, 'description' => 'Kepala departemen'],
            ['code' => 'G5', 'name' => 'Director', 'level' => 5, 'description' => 'Pimpinan eksekutif'],
        ];

        $grades = [];
        foreach ($gradesData as $grade) {
            $grades[$grade['code']] = JobGrade::updateOrCreate(
                ['code' => $grade['code']],
                array_merge($grade, ['is_active' => true])
            );
        }

        $director = Position::updateOrCreate(
            ['code' => 'DIR-01'],
            [
                'department_id' => null,
                'job_grade_id' => $grades['G5']->id,
                'reports_to_position_id' => null,
                'title' => 'Managing Director',
                'is_managerial' => true,
                'is_active' => true,
            ]
        );

        $positionsSpec = [
            // HR (3)
            ['code' => 'HR-MGR', 'title' => 'HR Manager', 'dept' => 'HR', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'HR-REC', 'title' => 'Talent Acquisition Specialist', 'dept' => 'HR', 'grade' => 'G2', 'reports_to' => 'HR-MGR', 'managerial' => false],
            ['code' => 'HR-STF', 'title' => 'HR Generalist Staff', 'dept' => 'HR', 'grade' => 'G1', 'reports_to' => 'HR-MGR', 'managerial' => false],
            // Finance (3)
            ['code' => 'FIN-MGR', 'title' => 'Finance Manager', 'dept' => 'FIN', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'FIN-PAY', 'title' => 'Payroll & Compensation Officer', 'dept' => 'FIN', 'grade' => 'G2', 'reports_to' => 'FIN-MGR', 'managerial' => false],
            ['code' => 'FIN-ACC', 'title' => 'Accounting Staff', 'dept' => 'FIN', 'grade' => 'G1', 'reports_to' => 'FIN-MGR', 'managerial' => false],
            // IT (4)
            ['code' => 'IT-MGR', 'title' => 'IT Manager', 'dept' => 'IT', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'IT-LEAD', 'title' => 'Software Engineering Lead', 'dept' => 'IT', 'grade' => 'G3', 'reports_to' => 'IT-MGR', 'managerial' => true],
            ['code' => 'IT-DEV', 'title' => 'Full Stack Developer', 'dept' => 'IT', 'grade' => 'G2', 'reports_to' => 'IT-LEAD', 'managerial' => false],
            ['code' => 'IT-SUP', 'title' => 'IT Support Specialist', 'dept' => 'IT', 'grade' => 'G1', 'reports_to' => 'IT-MGR', 'managerial' => false],
            // Production (3)
            ['code' => 'PRD-MGR', 'title' => 'Production Manager', 'dept' => 'PRD', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'PRD-SPV', 'title' => 'Production Supervisor', 'dept' => 'PRD', 'grade' => 'G3', 'reports_to' => 'PRD-MGR', 'managerial' => true],
            ['code' => 'PRD-OPR', 'title' => 'Production Operator', 'dept' => 'PRD', 'grade' => 'G1', 'reports_to' => 'PRD-SPV', 'managerial' => false],
            // Warehouse (3)
            ['code' => 'WHS-SPV', 'title' => 'Warehouse Supervisor', 'dept' => 'WHS', 'grade' => 'G3', 'reports_to' => 'PRD-MGR', 'managerial' => true],
            ['code' => 'WHS-ADM', 'title' => 'Inventory Control Staff', 'dept' => 'WHS', 'grade' => 'G2', 'reports_to' => 'WHS-SPV', 'managerial' => false],
            ['code' => 'WHS-OPR', 'title' => 'Warehouse Operator', 'dept' => 'WHS', 'grade' => 'G1', 'reports_to' => 'WHS-SPV', 'managerial' => false],
            // Sales (3)
            ['code' => 'SLS-MGR', 'title' => 'Sales Manager', 'dept' => 'SLS', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'SLS-SPV', 'title' => 'Area Sales Supervisor', 'dept' => 'SLS', 'grade' => 'G3', 'reports_to' => 'SLS-MGR', 'managerial' => true],
            ['code' => 'SLS-EXE', 'title' => 'Account Executive', 'dept' => 'SLS', 'grade' => 'G2', 'reports_to' => 'SLS-SPV', 'managerial' => false],
            // Marketing (2)
            ['code' => 'MKT-MGR', 'title' => 'Marketing Manager', 'dept' => 'MKT', 'grade' => 'G4', 'reports_to' => 'DIR-01', 'managerial' => true],
            ['code' => 'MKT-SPC', 'title' => 'Digital Marketing Specialist', 'dept' => 'MKT', 'grade' => 'G2', 'reports_to' => 'MKT-MGR', 'managerial' => false],
            // General Affairs (2)
            ['code' => 'GA-SPV', 'title' => 'General Affairs Supervisor', 'dept' => 'GA', 'grade' => 'G3', 'reports_to' => 'HR-MGR', 'managerial' => true],
            ['code' => 'GA-AST', 'title' => 'Asset & Facility Officer', 'dept' => 'GA', 'grade' => 'G2', 'reports_to' => 'GA-SPV', 'managerial' => false],
        ];

        $positionMap = ['DIR-01' => $director];

        foreach ($positionsSpec as $spec) {
            $positionMap[$spec['code']] = Position::updateOrCreate(
                ['code' => $spec['code']],
                [
                    'department_id' => $departments[$spec['dept']]->id,
                    'job_grade_id' => $grades[$spec['grade']]->id,
                    'reports_to_position_id' => $positionMap[$spec['reports_to']]->id ?? null,
                    'title' => $spec['title'],
                    'is_managerial' => $spec['managerial'],
                    'is_active' => true,
                ]
            );
        }
    }
}
