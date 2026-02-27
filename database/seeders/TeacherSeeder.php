<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\Matiere;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachersData = [
            ['nom' => 'Hassan El Fassi', 'email' => 'hassan@example.com', 'specialite' => 'Mathématiques'],
            ['nom' => 'Karima Alaoui', 'email' => 'karima@example.com', 'specialite' => 'Physique'],
            ['nom' => 'Rachid Bennis', 'email' => 'rachid@example.com', 'specialite' => 'Informatique'],
            ['nom' => 'Nadia Chraibi', 'email' => 'nadia@example.com', 'specialite' => 'Science de la Vie'],
            ['nom' => 'Youssef Tazi', 'email' => 'youssef@example.com', 'specialite' => 'Génie Logiciel'],
        ];

        foreach ($teachersData as $data) {
            $teacher = Teacher::create($data);
            
            // Use the matieres table to exact match the specialty and add its ID
            $matiere = Matiere::where('nom', $data['specialite'])->first();
            
            if ($matiere) {
                $teacher->matieres()->attach($matiere->id);
            }
        }
    }
}
