<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\StudentViolationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Master Data Routes
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::get('/students/template', [StudentController::class, 'template'])->name('students.template');
    Route::resource('students', StudentController::class);
    Route::resource('classes', ClassController::class);
    Route::post('/teachers/import', [TeacherController::class, 'import'])->name('teachers.import');
    Route::get('/teachers/template', [TeacherController::class, 'template'])->name('teachers.template');
    Route::resource('teachers', TeacherController::class);
    Route::resource('violations', ViolationController::class);

    // Student Violations Routes
    Route::resource('student_violations', StudentViolationController::class)->only(['index', 'create', 'store', 'destroy']);

    // Reports Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.exportExcel');
    Route::post('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');
    Route::get('/reports/export-pdf-per-siswa/{student_id}', [ReportController::class, 'exportPdfPerSiswa'])->name('reports.exportPdfPerSiswa');
});

// Laravel UI Auth Routes
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
