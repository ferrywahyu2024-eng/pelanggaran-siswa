<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Class as ClassModel;
use App\Imports\StudentImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('class')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:students,nis',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students,email',
            'class_id' => 'required|exists:classes,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'phone_parent' => 'nullable|string',
        ]);

        $student = Student::create($validated);

        // Create initial student point record
        $student->studentPoint()->create([
            'total_points' => 0,
            'status' => 'Normal',
        ]);

        return redirect()->route('students.index')
                       ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load('class', 'violations.violation', 'violations.teacher');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassModel::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:students,nis,'.$student->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students,email,'.$student->id,
            'class_id' => 'required|exists:classes,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'phone_parent' => 'nullable|string',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')
                       ->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
                       ->with('success', 'Siswa berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $import = new StudentImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->successCount;
            $errors = $import->errors;

            if (empty($errors)) {
                return redirect()->route('students.index')
                               ->with('success', "Import berhasil! {$successCount} siswa ditambahkan.");
            } else {
                return redirect()->route('students.index')
                               ->with('success', "Import selesai dengan {$successCount} siswa berhasil ditambahkan.")
                               ->with('errors', $errors);
            }
        } catch (\Exception $e) {
            return redirect()->route('students.index')
                           ->with('error', 'Gagal mengimport file: ' . $e->getMessage());
        }
    }

    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $headers = ['NIS', 'Nama', 'Kelas', 'Email', 'Tanggal Lahir', 'Jenis Kelamin', 'Telepon Orang Tua'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getStyle($column . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($column . '1')->getFill()->getStartColor()->setARGB('FFE7E6E6');
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
            $column++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(25);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(20);

        // Add sample data
        $sheet->setCellValue('A2', '12345');
        $sheet->setCellValue('B2', 'John Doe');
        $sheet->setCellValue('C2', 'X-A');
        $sheet->setCellValue('D2', 'john@example.com');
        $sheet->setCellValue('E2', '2008-01-15');
        $sheet->setCellValue('F2', 'male');
        $sheet->setCellValue('G2', '081234567890');

        // Add notes
        $sheet->setCellValue('A4', 'Catatan:');
        $sheet->setCellValue('A5', '- NIS, Nama, dan Kelas wajib diisi');
        $sheet->setCellValue('A6', '- Email harus unik (jika diisi)');
        $sheet->setCellValue('A7', '- Tanggal Lahir format: YYYY-MM-DD');
        $sheet->setCellValue('A8', '- Jenis Kelamin: male atau female');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Template_Import_Siswa_' . date('Y-m-d') . '.xlsx';

        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }
}
