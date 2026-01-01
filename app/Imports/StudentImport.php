<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Class as ClassModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class StudentImport implements ToModel, WithHeadingRow, WithValidation
{
    private $classCache = [];
    public $errors = [];
    public $successCount = 0;

    public function model(array $row)
    {
        try {
            // Cari class berdasarkan nama
            $className = $row['kelas'] ?? null;

            if (!$className) {
                throw new \Exception('Nama kelas harus diisi');
            }

            // Cache untuk menghindari query berulang
            if (!isset($this->classCache[$className])) {
                $class = ClassModel::where('name', $className)->first();
                if (!$class) {
                    throw new \Exception("Kelas '{$className}' tidak ditemukan");
                }
                $this->classCache[$className] = $class->id;
            }

            $classId = $this->classCache[$className];

            // Cek apakah NIS sudah ada
            $existingStudent = Student::where('nis', $row['nis'])->first();
            if ($existingStudent) {
                throw new \Exception("NIS '{$row['nis']}' sudah terdaftar");
            }

            // Cek email jika ada
            if (isset($row['email']) && $row['email']) {
                $existingEmail = Student::where('email', $row['email'])->first();
                if ($existingEmail) {
                    throw new \Exception("Email '{$row['email']}' sudah terdaftar");
                }
            }

            $student = new Student([
                'nis' => $row['nis'],
                'name' => $row['nama'],
                'email' => $row['email'] ?? null,
                'class_id' => $classId,
                'date_of_birth' => isset($row['tanggal_lahir']) && $row['tanggal_lahir'] ? $row['tanggal_lahir'] : null,
                'gender' => $row['jenis_kelamin'] ?? null,
                'phone_parent' => $row['telepon_orang_tua'] ?? null,
            ]);

            $student->save();

            // Create initial student point record
            $student->studentPoint()->create([
                'total_points' => 0,
                'status' => 'Normal',
            ]);

            $this->successCount++;

            return $student;
        } catch (\Exception $e) {
            $this->errors[] = "Baris " . ($this->getRowNumber() ?? 'unknown') . ": " . $e->getMessage();
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|string',
            'nama' => 'required|string',
            'kelas' => 'required|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nis.required' => 'NIS harus diisi',
            'nama.required' => 'Nama harus diisi',
            'kelas.required' => 'Kelas harus diisi',
        ];
    }

    public function getRowNumber()
    {
        return property_exists($this, 'currentRowNumber') ? $this->currentRowNumber : null;
    }
}
