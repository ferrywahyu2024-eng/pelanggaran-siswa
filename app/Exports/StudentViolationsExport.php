<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentViolationsExport implements FromCollection, WithHeadings, WithMapping
{
    private $violations;

    public function __construct($violations)
    {
        $this->violations = $violations;
    }

    public function collection()
    {
        return $this->violations;
    }

    public function map($violation): array
    {
        return [
            $violation->student->nis,
            $violation->student->name,
            $violation->student->class->name,
            $violation->violation->name,
            $violation->violation->category,
            $violation->points,
            $violation->violation_date->format('d-m-Y'),
            $violation->teacher->name,
            $violation->notes ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Jenis Pelanggaran',
            'Kategori',
            'Poin',
            'Tanggal',
            'Guru',
            'Keterangan',
        ];
    }
}
