<?php

namespace Database\Seeders;

use App\Models\StudentViolation;
use App\Models\Student;
use App\Models\Violation;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class StudentViolationSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $violations = Violation::all();
        $teachers = Teacher::all();

        // Create some violations for testing
        foreach ($students->take(15) as $student) {
            // Random number of violations per student (1-5)
            $violationCount = rand(1, 5);

            for ($i = 0; $i < $violationCount; $i++) {
                $violation = $violations->random();
                StudentViolation::create([
                    'student_id' => $student->id,
                    'violation_id' => $violation->id,
                    'teacher_id' => $teachers->random()->id,
                    'violation_date' => now()->subDays(rand(0, 30)),
                    'points' => $violation->points,
                    'notes' => 'Catatan pelanggaran siswa',
                ]);
            }
        }

        // Update student points for each student
        foreach ($students as $student) {
            $totalPoints = StudentViolation::where('student_id', $student->id)->sum('points');
            $status = $this->getStatusByPoints($totalPoints);

            $student->studentPoint()->update([
                'total_points' => $totalPoints,
                'status' => $status,
            ]);
        }
    }

    private function getStatusByPoints($points)
    {
        if ($points < 50) {
            return 'Normal';
        } elseif ($points < 75) {
            return 'Perhatian';
        } elseif ($points < 100) {
            return 'Pembinaan';
        } else {
            return 'Panggil Orang Tua';
        }
    }
}
