<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleNames = [
            'admin',
            'director',
            'manager',
            'staff',
        ];

        foreach ($roleNames as $name) {
            Role::create(['name' => $name]);
        }
    }
}
