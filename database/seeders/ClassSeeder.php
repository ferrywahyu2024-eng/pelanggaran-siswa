<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        ClassModel::create(['name' => 'X A', 'grade' => '10']);
        ClassModel::create(['name' => 'X B', 'grade' => '10']);
        ClassModel::create(['name' => 'XI A', 'grade' => '11']);
        ClassModel::create(['name' => 'XI B', 'grade' => '11']);
        ClassModel::create(['name' => 'XII A', 'grade' => '12']);
        ClassModel::create(['name' => 'XII B', 'grade' => '12']);
    }
}
