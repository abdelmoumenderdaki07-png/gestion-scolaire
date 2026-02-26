<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('classes')->insert([
            ['nom' => '1ère année', 'niveau' => 'Bac+1', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => '2ème année', 'niveau' => 'Bac+2', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => '3ème année', 'niveau' => 'Bac+3', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
