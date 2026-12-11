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
        Department::insert([
            ['dept_name' => 'Management Information System', 'manager_id' => 101, 'location_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['dept_name' => 'Design', 'manager_id' => 102, 'location_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['dept_name' => 'Computer Science', 'manager_id' => 103, 'location_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
