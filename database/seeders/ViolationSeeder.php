<?php

namespace Database\Seeders;

use App\Models\Violation;
use Illuminate\Database\Seeder;

class ViolationSeeder extends Seeder
{
    public function run(): void
    {
        // Pelanggaran Ringan
        Violation::create([
            'name' => 'Terlambat Masuk Sekolah',
            'category' => 'ringan',
            'points' => 5,
            'description' => 'Siswa datang tidak tepat waktu',
        ]);

        Violation::create([
            'name' => 'Tidak Mengerjakan PR',
            'category' => 'ringan',
            'points' => 5,
            'description' => 'Siswa tidak mengerjakan pekerjaan rumah',
        ]);

        Violation::create([
            'name' => 'Pakaian Tidak Rapi',
            'category' => 'ringan',
            'points' => 3,
            'description' => 'Siswa berpakaian tidak sesuai aturan',
        ]);

        Violation::create([
            'name' => 'Bolos Salah Satu Jam Pelajaran',
            'category' => 'ringan',
            'points' => 7,
            'description' => 'Siswa tidak hadir dalam satu jam pelajaran',
        ]);

        // Pelanggaran Sedang
        Violation::create([
            'name' => 'Mengganggu Proses Belajar',
            'category' => 'sedang',
            'points' => 15,
            'description' => 'Siswa mengganggu ketenangan kelas',
        ]);

        Violation::create([
            'name' => 'Bolos Puluhan Jam Pelajaran',
            'category' => 'sedang',
            'points' => 25,
            'description' => 'Siswa sering tidak hadir',
        ]);

        Violation::create([
            'name' => 'Kalimat Kasar Kepada Guru',
            'category' => 'sedang',
            'points' => 20,
            'description' => 'Siswa berucap kata-kata kasar',
        ]);

        Violation::create([
            'name' => 'Merokok di Area Sekolah',
            'category' => 'sedang',
            'points' => 30,
            'description' => 'Siswa merokok di lingkungan sekolah',
        ]);

        // Pelanggaran Berat
        Violation::create([
            'name' => 'Membawa Senjata Tajam',
            'category' => 'berat',
            'points' => 50,
            'description' => 'Siswa membawa barang terlarang',
        ]);

        Violation::create([
            'name' => 'Menggunakan Narkoba',
            'category' => 'berat',
            'points' => 80,
            'description' => 'Siswa menggunakan zat terlarang',
        ]);

        Violation::create([
            'name' => 'Memukul/Menganiaya Siswa Lain',
            'category' => 'berat',
            'points' => 60,
            'description' => 'Siswa melakukan kekerasan fisik',
        ]);

        Violation::create([
            'name' => 'Memukul/Menghina Guru',
            'category' => 'berat',
            'points' => 100,
            'description' => 'Siswa berbuat tidak sopan kepada guru',
        ]);
    }
}
