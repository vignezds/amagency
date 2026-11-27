<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@amagencies.test'],
            [
                'name' => 'Administrator',
                'email_verified_at' => now(),
                'password' => 'password',
                'role' => UserRole::Admin,
            ],
        );

        User::updateOrCreate(
            ['email' => 'sales@amagencies.test'],
            [
                'name' => 'Sales Person',
                'email_verified_at' => now(),
                'password' => 'password',
                'role' => UserRole::Sales,
            ],
        );
    }
}
