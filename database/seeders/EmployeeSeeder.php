<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('code', 'IRNIS')->firstOrFail();
        $branches = Branch::orderBy('id')->get();
        $hqBranch = $branches->firstWhere('is_headquarters', true) ?? $branches->first();

        $departments = Department::all()->keyBy('code');
        $positions = Position::all()->keyBy('code');
        $users = User::all()->keyBy('email');

        // 1. Seed Managing Director (linked to admin@simpeg-irnis.test)
        $directorPos = $positions['DIR-01'];
        $director = Employee::updateOrCreate(
            ['employee_number' => 'EMP-2026-0001'],
            [
                'user_id' => $users['admin@simpeg-irnis.test']->id ?? null,
                'company_id' => $company->id,
                'branch_id' => $hqBranch->id,
                'department_id' => null,
                'position_id' => $directorPos->id,
                'job_grade_id' => $directorPos->job_grade_id,
                'manager_id' => null,
                'full_name' => 'Ir. Hendra Pratama',
                'email' => 'admin@simpeg-irnis.test',
                'phone' => '08111000001',
                'gender' => 'male',
                'birth_place' => 'Jakarta',
                'birth_date' => '1978-05-12',
                'marital_status' => 'married',
                'employment_type' => 'permanent',
                'employment_status' => 'active',
                'join_date' => '2018-01-10',
                'is_active' => true,
            ]
        );

        // 2. Seed Department Heads (including hr.manager & manager demo accounts)
        $deptHeadsSpec = [
            'HR' => ['emp_no' => 'EMP-2026-0002', 'pos' => 'HR-MGR', 'name' => 'Rina Kusuma', 'email' => 'hr.manager@simpeg-irnis.test', 'gender' => 'female'],
            'FIN' => ['emp_no' => 'EMP-2026-0003', 'pos' => 'FIN-MGR', 'name' => 'Darmawan Putra', 'email' => 'fin.manager@simpeg-irnis.test', 'gender' => 'male'],
            'IT' => ['emp_no' => 'EMP-2026-0004', 'pos' => 'IT-MGR', 'name' => 'Budi Hartono', 'email' => 'manager@simpeg-irnis.test', 'gender' => 'male'],
            'PRD' => ['emp_no' => 'EMP-2026-0005', 'pos' => 'PRD-MGR', 'name' => 'Slamet Riyadi', 'email' => 'prd.manager@simpeg-irnis.test', 'gender' => 'male'],
            'WHS' => ['emp_no' => 'EMP-2026-0006', 'pos' => 'WHS-SPV', 'name' => 'Agus Setiawan', 'email' => 'whs.spv@simpeg-irnis.test', 'gender' => 'male'],
            'SLS' => ['emp_no' => 'EMP-2026-0007', 'pos' => 'SLS-MGR', 'name' => 'Nadia Permata', 'email' => 'sls.manager@simpeg-irnis.test', 'gender' => 'female'],
            'MKT' => ['emp_no' => 'EMP-2026-0008', 'pos' => 'MKT-MGR', 'name' => 'Kevin Wijaya', 'email' => 'mkt.manager@simpeg-irnis.test', 'gender' => 'male'],
            'GA' => ['emp_no' => 'EMP-2026-0009', 'pos' => 'GA-SPV', 'name' => 'Siti Rahayu', 'email' => 'ga.spv@simpeg-irnis.test', 'gender' => 'female'],
        ];

        $deptHeads = [];
        foreach ($deptHeadsSpec as $deptCode => $spec) {
            $pos = $positions[$spec['pos']];
            $deptHeads[$deptCode] = Employee::updateOrCreate(
                ['employee_number' => $spec['emp_no']],
                [
                    'user_id' => $users[$spec['email']]->id ?? null,
                    'company_id' => $company->id,
                    'branch_id' => $hqBranch->id,
                    'department_id' => $departments[$deptCode]->id,
                    'position_id' => $pos->id,
                    'job_grade_id' => $pos->job_grade_id,
                    'manager_id' => $director->id,
                    'full_name' => $spec['name'],
                    'email' => $spec['email'],
                    'phone' => fake()->numerify('0812########'),
                    'gender' => $spec['gender'],
                    'birth_place' => 'Jakarta',
                    'birth_date' => fake()->dateTimeBetween('-45 years', '-30 years')->format('Y-m-d'),
                    'marital_status' => 'married',
                    'employment_type' => 'permanent',
                    'employment_status' => 'active',
                    'join_date' => fake()->dateTimeBetween('-6 years', '-2 years')->format('Y-m-d'),
                    'is_active' => true,
                ]
            );
        }

        // 3. Seed remaining 5 Demo User Accounts linked to Employee records
        $otherDemoSpec = [
            ['emp_no' => 'EMP-2026-0010', 'dept' => 'HR', 'pos' => 'HR-STF', 'name' => 'Dewi Lestari', 'email' => 'hr.staff@simpeg-irnis.test', 'gender' => 'female'],
            ['emp_no' => 'EMP-2026-0011', 'dept' => 'HR', 'pos' => 'HR-REC', 'name' => 'Fajar Nugroho', 'email' => 'recruiter@simpeg-irnis.test', 'gender' => 'male'],
            ['emp_no' => 'EMP-2026-0012', 'dept' => 'FIN', 'pos' => 'FIN-PAY', 'name' => 'Ratna Sari', 'email' => 'payroll@simpeg-irnis.test', 'gender' => 'female'],
            ['emp_no' => 'EMP-2026-0013', 'dept' => 'GA', 'pos' => 'GA-AST', 'name' => 'Hadi Saputra', 'email' => 'asset@simpeg-irnis.test', 'gender' => 'male'],
            ['emp_no' => 'EMP-2026-0014', 'dept' => 'IT', 'pos' => 'IT-DEV', 'name' => 'Andi Prasetyo', 'email' => 'employee@simpeg-irnis.test', 'gender' => 'male'],
        ];

        foreach ($otherDemoSpec as $spec) {
            $pos = $positions[$spec['pos']];
            $emp = Employee::updateOrCreate(
                ['employee_number' => $spec['emp_no']],
                [
                    'user_id' => $users[$spec['email']]->id ?? null,
                    'company_id' => $company->id,
                    'branch_id' => $hqBranch->id,
                    'department_id' => $departments[$spec['dept']]->id,
                    'position_id' => $pos->id,
                    'job_grade_id' => $pos->job_grade_id,
                    'manager_id' => $deptHeads[$spec['dept']]->id,
                    'full_name' => $spec['name'],
                    'email' => $spec['email'],
                    'phone' => fake()->numerify('0813########'),
                    'gender' => $spec['gender'],
                    'birth_place' => 'Bandung',
                    'birth_date' => fake()->dateTimeBetween('-35 years', '-23 years')->format('Y-m-d'),
                    'marital_status' => 'single',
                    'employment_type' => 'permanent',
                    'employment_status' => 'active',
                    'join_date' => fake()->dateTimeBetween('-4 years', '-6 months')->format('Y-m-d'),
                    'is_active' => true,
                ]
            );

            if ($emp->families()->count() === 0) {
                $emp->families()->create([
                    'name' => fake()->name(),
                    'relationship' => 'parent',
                    'phone' => fake()->numerify('0815########'),
                    'is_dependent' => false,
                ]);
            }
            if ($emp->educations()->count() === 0) {
                $emp->educations()->create([
                    'level' => 'S1',
                    'institution' => 'Universitas Nusantara Contoh',
                    'major' => 'Manajemen / Teknik',
                    'graduation_year' => 2019,
                ]);
            }
        }

        // 4. Idempotently top up to 125 total employees across departments and branches
        $targetTotal = 125;
        $currentCount = Employee::count();
        if ($currentCount >= $targetTotal) {
            return;
        }

        $nonManagerialPositions = Position::whereNotNull('department_id')
            ->where('is_managerial', false)
            ->get()
            ->groupBy('department_id');

        $deptList = $departments->values();

        for ($i = $currentCount + 1; $i <= $targetTotal; $i++) {
            $dept = $deptList[($i - 1) % $deptList->count()];
            $deptPositions = $nonManagerialPositions->get($dept->id);
            $pos = ($deptPositions && $deptPositions->isNotEmpty())
                ? $deptPositions->random()
                : Position::where('department_id', $dept->id)->first();

            $branch = $branches->random();
            $isInactive = $i > ($targetTotal - 8); // Last 8 employees inactive for demo filter

            Employee::create([
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'department_id' => $dept->id,
                'position_id' => $pos?->id,
                'job_grade_id' => $pos?->job_grade_id,
                'manager_id' => $deptHeads[$dept->code]->id ?? $director->id,
                'employee_number' => sprintf('EMP-2026-%04d', $i),
                'full_name' => fake()->name(),
                'email' => sprintf('pegawai.%04d@simpeg-irnis.test', $i),
                'phone' => fake()->numerify('08##########'),
                'gender' => fake()->randomElement(['male', 'female']),
                'birth_place' => fake()->city(),
                'birth_date' => fake()->dateTimeBetween('-45 years', '-21 years')->format('Y-m-d'),
                'marital_status' => fake()->randomElement(['single', 'married']),
                'national_id' => fake()->numerify('3174############'),
                'address' => fake()->address(),
                'emergency_contact_name' => fake()->name(),
                'emergency_contact_phone' => fake()->numerify('08##########'),
                'employment_type' => fake()->randomElement(['permanent', 'permanent', 'contract', 'probation']),
                'employment_status' => $isInactive ? 'inactive' : 'active',
                'join_date' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
                'end_date' => $isInactive ? now()->subDays(fake()->numberBetween(5, 60))->format('Y-m-d') : null,
                'is_active' => ! $isInactive,
            ]);
        }
    }
}
