<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_seeder_creates_125_employees_with_valid_relations_and_is_idempotent(): void
    {
        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
        ]);

        $total = Employee::count();
        $this->assertGreaterThanOrEqual(100, $total);
        $this->assertLessThanOrEqual(150, $total);
        $this->assertSame(125, $total);

        // Every non-director employee has a department, position, and manager
        $withoutManager = Employee::whereNotNull('department_id')->whereNull('manager_id')->count();
        $this->assertSame(0, $withoutManager);

        // All 8 demo users are linked to an Employee record
        foreach (DemoUserSeeder::accounts() as $account) {
            $user = User::where('email', $account['email'])->firstOrFail();
            $this->assertNotNull($user->employee, "Demo user {$account['email']} should have an Employee record");
        }

        // Re-running EmployeeSeeder is idempotent
        $this->seed(EmployeeSeeder::class);
        $this->assertSame(125, Employee::count());
    }
}
