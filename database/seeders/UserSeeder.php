<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@school.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // BK User
        User::create([
            'name' => 'BK Sekolah',
            'email' => 'bk@school.com',
            'password' => Hash::make('password123'),
            'role' => 'bk',
        ]);

        // Teacher User
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'guru1@school.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'teacher_id' => 1,
        ]);

        // Student User
        User::create([
            'name' => 'Siswa Satu',
            'email' => 'siswa1@school.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'student_id' => 1,
        ]);
    }
}
