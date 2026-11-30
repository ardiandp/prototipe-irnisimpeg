<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
            TimeTransactionSeeder::class,
            PerformancePeriodSeeder::class,
            PerformanceAppraisalSeeder::class,
            TrainingSeeder::class,
            TrainingParticipantSeeder::class,
            CareerTransitionSeeder::class,
            DocumentCategorySeeder::class,
            EmployeeDocumentSeeder::class,
            DisciplinaryActionSeeder::class,
            AssetSeeder::class,
        ]);
    }
}
