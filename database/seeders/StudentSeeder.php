<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $student1 = Student::create([
            'nim' => '123456789012345',
            'nama' => 'Budi Santoso',
            'program_studi' => 'Teknik Informatika',
            'angkatan' => 2023
        ]);

        $course1 = Course::create([
            'kode' => 'TIF12345',
            'nama' => 'Pemrograman Web',
            'sks' => 3
        ]);

        $student1->courses()->attach($course1->id);
    }
}
