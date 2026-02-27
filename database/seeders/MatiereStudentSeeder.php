<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Matiere;

class MatiereStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $matieres = Matiere::all();

        foreach ($students as $student) {
            // Attach 2 to 4 random matieres to each student
            $student->matieres()->attach(
                $matieres->random(rand(1,3))->pluck('id')->toArray()
            );
        }
    }
}
