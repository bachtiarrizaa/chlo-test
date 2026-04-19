<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departmentNames = [
            'Human Resources',
            'Finance',
            'Marketing',
            'Warehouse',
            'IT',
            'Customer Service',
            'Research and Development',
        ];

        foreach ($departmentNames as $name) {
            Department::create(['name' => $name]);
        }
    }
}
