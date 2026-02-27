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
            // Attach 1 to 3 random matieres to each student with a random note
            $randomMatieres = $matieres->random(rand(1, 3))->pluck('id');
            $attachData = [];
            foreach ($randomMatieres as $matiereId) {
                $attachData[$matiereId] = ['note' => rand(5, 20) + (rand(0, 10) / 10)]; // e.g. 15.4
            }
            $student->matieres()->attach($attachData);
        }
    }
}
