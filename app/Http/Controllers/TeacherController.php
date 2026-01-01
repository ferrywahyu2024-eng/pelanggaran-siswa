<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Imports\TeacherImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|unique:teachers,nip',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:teachers,email',
            'phone' => 'nullable|string',
        ]);

        Teacher::create($validated);
        return redirect()->route('teachers.index')
                       ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip' => 'required|string|unique:teachers,nip,'.$teacher->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:teachers,email,'.$teacher->id,
            'phone' => 'nullable|string',
        ]);

        $teacher->update($validated);
        return redirect()->route('teachers.index')
                       ->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->studentViolations()->exists()) {
            return redirect()->route('teachers.index')
                           ->with('error', 'Guru tidak dapat dihapus karena masih memiliki data pelanggaran.');
        }

        $teacher->delete();
        return redirect()->route('teachers.index')
                       ->with('success', 'Guru berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $import = new TeacherImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->successCount;
            $errors = $import->errors;

            if (empty($errors)) {
                return redirect()->route('teachers.index')
                               ->with('success', "Import berhasil! {$successCount} guru ditambahkan.");
            } else {
                return redirect()->route('teachers.index')
                               ->with('success', "Import selesai dengan {$successCount} guru berhasil ditambahkan.")
                               ->with('errors', $errors);
            }
        } catch (\Exception $e) {
            return redirect()->route('teachers.index')
                           ->with('error', 'Gagal mengimport file: ' . $e->getMessage());
        }
    }

    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $headers = ['NIP', 'Nama', 'Email', 'No. Telepon'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getStyle($column . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($column . '1')->getFill()->getStartColor()->setARGB('FFE7E6E6');
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
            $column++;
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(20);

        // Add sample data
        $sheet->setCellValue('A2', '197512051999021001');
        $sheet->setCellValue('B2', 'Budi Santoso');
        $sheet->setCellValue('C2', 'budi@example.com');
        $sheet->setCellValue('D2', '081234567890');

        // Add notes
        $sheet->setCellValue('A4', 'Catatan:');
        $sheet->setCellValue('A5', '- NIP dan Nama wajib diisi');
        $sheet->setCellValue('A6', '- Email harus unik (jika diisi)');
        $sheet->setCellValue('A7', '- Kolom lainnya bersifat opsional');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Template_Import_Guru_' . date('Y-m-d') . '.xlsx';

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
