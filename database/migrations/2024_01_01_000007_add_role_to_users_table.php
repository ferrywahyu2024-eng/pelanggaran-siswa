<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'guru', 'bk', 'siswa'])->default('siswa')->after('password');
            }
            if (!Schema::hasColumn('users', 'student_id')) {
                $table->unsignedBigInteger('student_id')->nullable()->after('role');
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
            }
            if (!Schema::hasColumn('users', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('student_id');
                $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['student_id']);
            $table->dropForeignKeyIfExists(['teacher_id']);
            $table->dropColumnIfExists(['role', 'student_id', 'teacher_id']);
        });
    }
};
