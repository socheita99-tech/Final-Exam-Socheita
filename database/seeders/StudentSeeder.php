<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;


class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
   

    Student::insert([
        ['student_name' => 'Kong Sopheak', 'email' => 'kongsopheak@gmail.com', 'gender' => 'Male', 'enrollment_date' => '2022-01-01', 'description' => null, 'department_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['student_name' => 'Ly Chhailin', 'email' => 'lin@gmail.com', 'gender' => 'Female', 'enrollment_date' => '2022-01-01', 'description' => null, 'department_id' => 2, 'created_at' => now(), 'updated_at' => now()],
        ['student_name' => 'Pov Nita', 'email' => 'povnita@gmail.com', 'gender' => 'Female', 'enrollment_date' => '2023-04-11', 'description' => 'OK', 'department_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['student_name' => 'Leng Makara', 'email' => 'lengmakara@gmail.com', 'gender' => 'Male', 'enrollment_date' => '2024-11-01', 'description' => null, 'department_id' => 2, 'created_at' => now(), 'updated_at' => now()],
    ]);
}

}


