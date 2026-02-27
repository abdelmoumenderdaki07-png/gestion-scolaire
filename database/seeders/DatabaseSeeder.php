<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ClassSeeder::class,
            StudentSeeder::class,
            MatieresTableSeeder::class,
            TeacherSeeder::class,
            MatiereStudentSeeder::class,
            AdminSeeder::class,  // admin@gmail.com / password
            UserSeeder::class,   // teacher + student accounts
        ]);
    }
}
