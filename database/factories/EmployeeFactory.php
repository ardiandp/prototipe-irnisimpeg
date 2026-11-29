<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobGrade;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $joinDate = fake()->dateTimeBetween('-5 years', '-1 month');

        return [
            'company_id' => Company::query()->value('id') ?? Company::factory(),
            'branch_id' => Branch::query()->inRandomOrder()->value('id'),
            'department_id' => Department::query()->inRandomOrder()->value('id'),
            'position_id' => Position::query()->inRandomOrder()->value('id'),
            'job_grade_id' => JobGrade::query()->inRandomOrder()->value('id'),
            'employee_number' => 'EMP-' . fake()->unique()->numerify('2026####'),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'gender' => fake()->randomElement(['male', 'female']),
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-45 years', '-21 years')->format('Y-m-d'),
            'marital_status' => fake()->randomElement(['single', 'married']),
            'national_id' => fake()->numerify('3174############'),
            'address' => fake()->address(),
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => fake()->numerify('08##########'),
            'employment_type' => fake()->randomElement(['permanent', 'contract', 'probation']),
            'employment_status' => 'active',
            'join_date' => $joinDate->format('Y-m-d'),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'employment_status' => 'inactive',
            'is_active' => false,
            'end_date' => now()->subDays(10)->format('Y-m-d'),
        ]);
    }
}
