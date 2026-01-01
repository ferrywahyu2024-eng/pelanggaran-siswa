<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentPoint;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            $student = Student::create([
                'nis' => '2024'.sprintf('%05d', $i),
                'name' => 'Siswa '.chr(64 + (($i - 1) % 26) + 1),
                'email' => 'siswa'.$i.'@student.com',
                'class_id' => rand(1, 6),
                'date_of_birth' => '2008-01-'.sprintf('%02d', rand(1, 28)),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'phone_parent' => '081'.rand(100000000, 999999999),
            ]);

            StudentPoint::create([
                'student_id' => $student->id,
                'total_points' => 0,
                'status' => 'Normal',
            ]);
        }
    }
}
