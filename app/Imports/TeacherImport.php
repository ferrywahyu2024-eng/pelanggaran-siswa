<?php

namespace App\Imports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TeacherImport implements ToModel, WithHeadingRow, WithValidation
{
    public $errors = [];
    public $successCount = 0;

    public function model(array $row)
    {
        try {
            // Cek apakah NIP sudah ada
            $existingTeacher = Teacher::where('nip', $row['nip'])->first();
            if ($existingTeacher) {
                throw new \Exception("NIP '{$row['nip']}' sudah terdaftar");
            }

            // Cek email jika ada
            if (isset($row['email']) && $row['email']) {
                $existingEmail = Teacher::where('email', $row['email'])->first();
                if ($existingEmail) {
                    throw new \Exception("Email '{$row['email']}' sudah terdaftar");
                }
            }

            $teacher = new Teacher([
                'nip' => $row['nip'],
                'name' => $row['nama'],
                'email' => $row['email'] ?? null,
                'phone' => $row['no_telepon'] ?? null,
            ]);

            $teacher->save();
            $this->successCount++;

            return $teacher;
        } catch (\Exception $e) {
            $this->errors[] = "Baris " . ($this->getRowNumber() ?? 'unknown') . ": " . $e->getMessage();
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'nip' => 'required|string',
            'nama' => 'required|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nip.required' => 'NIP harus diisi',
            'nama.required' => 'Nama harus diisi',
        ];
    }

    public function getRowNumber()
    {
        return property_exists($this, 'currentRowNumber') ? $this->currentRowNumber : null;
    }
}
