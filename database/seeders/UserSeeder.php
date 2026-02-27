<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;

class UserSeeder extends Seeder
{
    /**
     * Create one user account per teacher and a few per student,
     * linking them via teacher_id / student_id.
     */
    public function run(): void
    {
        // --- Teacher accounts --- //
        // Each teacher gets a login using their existing email
        foreach (Teacher::all() as $teacher) {
            User::create([
                'name'       => $teacher->nom,
                'email'      => $teacher->email,
                'password'   => bcrypt('password'),
                'role'       => 'teacher',
                'teacher_id' => $teacher->id,
            ]);
        }

        // --- Student accounts (first 5 students get a login) --- //
        foreach (Student::take(5)->get() as $student) {
            User::create([
                'name'       => $student->nom . ' ' . $student->prenom,
                'email'      => strtolower($student->prenom . '.' . $student->nom) . '@student.com',
                'password'   => bcrypt('password'),
                'role'       => 'student',
                'student_id' => $student->id,
            ]);
        }
    }
}
