<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Role IDs: 1:admin, 2:director, 3:manager, 4:staff

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => 1,
            'department_id' => null,
        ]);

        User::create([
            'name' => 'Director User',
            'email' => 'director@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2,
            'department_id' => null,
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
            'role_id' => 3,
            'department_id' => null,
        ]);

        User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'role_id' => 4,
            'department_id' => null,
        ]);
    }
}
