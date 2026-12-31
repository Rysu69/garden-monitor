<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@garden-monitor.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($superAdmin->role !== 'super_admin' || ! $superAdmin->is_active) {
            $superAdmin->update([
                'role' => 'super_admin',
                'is_active' => true,
            ]);
        }

        // Optional regular user account for testing /admin vs /super-admin access.
        // Delete or deactivate this account before deploying to production.
        User::firstOrCreate(
            ['email' => 'user@garden-monitor.test'],
            [
                'name' => 'Operator Kebun',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
