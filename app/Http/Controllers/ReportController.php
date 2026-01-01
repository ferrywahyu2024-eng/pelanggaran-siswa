<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\ClassModel;
use App\Models\Violation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentViolationsExport;

class ReportController extends Controller
{
    public function index()
    {
        $classes = ClassModel::all();
        $students = Student::all();
        $violations = Violation::all();

        $query = StudentViolation::with('student', 'violation', 'teacher');

        if (request('class_id')) {
            $query->whereHas('student', function ($q) {
                $q->where('class_id', request('class_id'));
            });
        }

        if (request('student_id')) {
            $query->where('student_id', request('student_id'));
        }

        if (request('violation_id')) {
            $query->where('violation_id', request('violation_id'));
        }

        if (request('start_date')) {
            $query->whereDate('violation_date', '>=', request('start_date'));
        }

        if (request('end_date')) {
            $query->whereDate('violation_date', '<=', request('end_date'));
        }

        $violations_data = $query->orderBy('violation_date', 'desc')->paginate(10);

        $topViolators = Student::withSum('violations', 'points')
                               ->orderByDesc('violations_sum_points')
                               ->limit(10)
                               ->get();

        return view('reports.index', compact('violations_data', 'classes', 'students', 'violations', 'topViolators'));
    }

    public function exportExcel()
    {
        $query = StudentViolation::with('student', 'violation', 'teacher');

        if (request('class_id')) {
            $query->whereHas('student', function ($q) {
                $q->where('class_id', request('class_id'));
            });
        }

        if (request('student_id')) {
            $query->where('student_id', request('student_id'));
        }

        if (request('start_date')) {
            $query->whereDate('violation_date', '>=', request('start_date'));
        }

        if (request('end_date')) {
            $query->whereDate('violation_date', '<=', request('end_date'));
        }

        $violations = $query->get();

        return Excel::download(new StudentViolationsExport($violations), 'laporan_pelanggaran.xlsx');
    }

    public function exportPdf()
    {
        $query = StudentViolation::with('student', 'violation', 'teacher');

        if (request('class_id')) {
            $query->whereHas('student', function ($q) {
                $q->where('class_id', request('class_id'));
            });
        }

        if (request('student_id')) {
            $query->where('student_id', request('student_id'));
        }

        if (request('start_date')) {
            $query->whereDate('violation_date', '>=', request('start_date'));
        }

        if (request('end_date')) {
            $query->whereDate('violation_date', '<=', request('end_date'));
        }

        $violations = $query->get();

        $pdf = Pdf::loadView('reports.pdf', compact('violations'));
        return $pdf->download('laporan_pelanggaran.pdf');
    }

    public function exportPdfPerSiswa($student_id)
    {
        $student = Student::findOrFail($student_id);
        $violations = StudentViolation::with('student', 'violation', 'teacher')
                                      ->where('student_id', $student_id)
                                      ->orderBy('violation_date', 'desc')
                                      ->get();

        $pdf = Pdf::loadView('reports.pdf_per_siswa', compact('student', 'violations'));
        return $pdf->download('laporan_pelanggaran_' . $student->nis . '.pdf');
    }
}
