<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ClassSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            ViolationSeeder::class,
            UserSeeder::class,
            StudentViolationSeeder::class,
        ]);
    }
}
