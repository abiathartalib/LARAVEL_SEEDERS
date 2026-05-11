<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::firstOrCreate(
            ['email' => 'juan@example.com'],
            ['name' => 'Juan Dela Cruz', 'age' => 20]
        );

        Student::firstOrCreate(
            ['email' => 'maria@example.com'],
            ['name' => 'Maria Santos', 'age' => 22]
        );

        Student::factory(10)->create();
    }
}
