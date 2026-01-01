@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="row mb-4">
    @php
        $students = \App\Models\Student::count();
        $teachers = \App\Models\Teacher::count();
        $violations = \App\Models\StudentViolation::count();
        $classes = \App\Models\ClassModel::count();
    @endphp

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-primary">{{ $students }}</h2>
                <p class="text-muted">Total Siswa</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-success">{{ $classes }}</h2>
                <p class="text-muted">Total Kelas</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-info">{{ $teachers }}</h2>
                <p class="text-muted">Total Guru</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-danger">{{ $violations }}</h2>
                <p class="text-muted">Total Pelanggaran</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pelanggaran Terbaru</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Pelanggaran</th>
                            <th>Poin</th>
                            <th>Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\StudentViolation::with('student', 'violation', 'teacher')->orderBy('violation_date', 'desc')->limit(5)->get() as $violation)
                        <tr>
                            <td>{{ $violation->violation_date->format('d-m-Y') }}</td>
                            <td>{{ $violation->student->name }}</td>
                            <td>{{ $violation->violation->name }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $violation->points }}</span></td>
                            <td>{{ $violation->teacher->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Status Siswa</h5>
            </div>
            <div class="card-body">
                @php
                    $normal = \App\Models\StudentPoint::where('status', 'Normal')->count();
                    $perhatian = \App\Models\StudentPoint::where('status', 'Perhatian')->count();
                    $pembinaan = \App\Models\StudentPoint::where('status', 'Pembinaan')->count();
                    $panggil = \App\Models\StudentPoint::where('status', 'Panggil Orang Tua')->count();
                @endphp
                <div class="mb-3">
                    <strong>Normal:</strong> <span class="badge bg-success">{{ $normal }}</span>
                </div>
                <div class="mb-3">
                    <strong>Perhatian:</strong> <span class="badge bg-warning">{{ $perhatian }}</span>
                </div>
                <div class="mb-3">
                    <strong>Pembinaan:</strong> <span class="badge bg-warning">{{ $pembinaan }}</span>
                </div>
                <div class="mb-3">
                    <strong>Panggil Orang Tua:</strong> <span class="badge bg-danger">{{ $panggil }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
