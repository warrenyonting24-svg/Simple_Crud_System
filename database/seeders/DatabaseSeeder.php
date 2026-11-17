<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'status' => 1,
            ]
        );

        $department = Department::updateOrCreate(
            ['department_id' => 'BSIT'],
            [
                'college' => 'College of Information and Computing Studies',
                'description' => 'Bachelor of Science in Information Technology',
            ]
        );

        $studentUser = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Warren Yonting',
                'password' => Hash::make('Student@12345'),
                'role' => 'student',
                'status' => 1,
            ]
        );

        Student::updateOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_id' => '2024-1234',
                'name' => 'Warren',
                'lastname' => 'Yonting',
                'middlename' => 'B.',
                'department_id' => $department->id,
            ]
        );
    }
}
