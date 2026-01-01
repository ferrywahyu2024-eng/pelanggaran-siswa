<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::create([
            'nip' => '19800101201001001',
            'name' => 'Budi Santoso',
            'email' => 'budi@school.com',
            'phone' => '081234567890',
        ]);

        Teacher::create([
            'nip' => '19850202201002002',
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@school.com',
            'phone' => '082345678901',
        ]);

        Teacher::create([
            'nip' => '19900303201003003',
            'name' => 'Ahmad Suryanto',
            'email' => 'ahmad@school.com',
            'phone' => '083456789012',
        ]);
    }
}
