<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\Violation;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentViolationController extends Controller
{
    public function index()
    {
        $violations = StudentViolation::with('student', 'violation', 'teacher')
                                      ->orderBy('violation_date', 'desc')
                                      ->paginate(10);
        return view('student_violations.index', compact('violations'));
    }

    public function create()
    {
        $students = Student::all();
        $violations = Violation::all();
        $teachers = Teacher::all();
        return view('student_violations.create', compact('students', 'violations', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_id' => 'required|exists:violations,id',
            'teacher_id' => 'required|exists:teachers,id',
            'violation_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $violation = Violation::find($request->violation_id);
        $validated['points'] = $violation->points;

        $studentViolation = StudentViolation::create($validated);
        $this->updateStudentPoints($request->student_id);

        return redirect()->route('student_violations.index')
                       ->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function destroy(StudentViolation $studentViolation)
    {
        $studentId = $studentViolation->student_id;
        $studentViolation->delete();
        $this->updateStudentPoints($studentId);

        return redirect()->route('student_violations.index')
                       ->with('success', 'Pelanggaran berhasil dihapus.');
    }

    public function updateStudentPoints($studentId)
    {
        $student = Student::find($studentId);
        $totalPoints = $this->getTotalPoints($studentId);
        $status = $this->getStatusByPoints($totalPoints);

        $student->studentPoint()->update([
            'total_points' => $totalPoints,
            'status' => $status,
        ]);
    }

    public function getTotalPoints($studentId)
    {
        return StudentViolation::where('student_id', $studentId)->sum('points');
    }

    public function getStatusByPoints($points)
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
