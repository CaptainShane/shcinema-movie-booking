<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds users with Role-Based Access Control (RBAC):
     * - Top: Admin
     * - Mid: Employee
     * - Low: Customer
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Shane Cruz (Admin)',
                'email' => 'admin@shcinema.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Theater Staff (Employee)',
                'email' => 'employee@shcinema.com',
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ],
            [
                'name' => 'John Moviegoer (Customer)',
                'email' => 'customer@shcinema.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
            [
                'name' => 'Maria Santos (Customer)',
                'email' => 'maria@shcinema.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
