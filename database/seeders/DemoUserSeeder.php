<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'password';

    /**
     * @return list<array{name: string, email: string}>
     */
    public static function accounts(): array
    {
        return [
            ['name' => 'Super Admin Demo', 'email' => 'admin@simpeg-irnis.test'],
            ['name' => 'HR Manager Demo', 'email' => 'hr.manager@simpeg-irnis.test'],
            ['name' => 'HR Staff Demo', 'email' => 'hr.staff@simpeg-irnis.test'],
            ['name' => 'Department Manager Demo', 'email' => 'manager@simpeg-irnis.test'],
            ['name' => 'Recruiter Demo', 'email' => 'recruiter@simpeg-irnis.test'],
            ['name' => 'Payroll Officer Demo', 'email' => 'payroll@simpeg-irnis.test'],
            ['name' => 'Asset Officer Demo', 'email' => 'asset@simpeg-irnis.test'],
            ['name' => 'Employee Demo', 'email' => 'employee@simpeg-irnis.test'],
        ];
    }

    public function run(): void
    {
        $hashedPassword = Hash::make(self::DEMO_PASSWORD);

        foreach (self::accounts() as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $hashedPassword,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
