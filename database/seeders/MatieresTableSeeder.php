<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatieresTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('matieres')->insert([
            [
                'nom' => 'Mathématiques',
                'coefficient' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Physique',
                'coefficient' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Informatique',
                'coefficient' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
