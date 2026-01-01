@extends('layouts.app')

@section('page_title', 'Detail Siswa')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">{{ $student->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>NIS:</strong> {{ $student->nis }}
                    </div>
                    <div class="col-md-6">
                        <strong>Kelas:</strong> {{ $student->class->name }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Email:</strong> {{ $student->email ?? '-' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal Lahir:</strong> {{ $student->date_of_birth ? $student->date_of_birth->format('d-m-Y') : '-' }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Jenis Kelamin:</strong>
                        @if($student->gender == 'male')
                            Laki-laki
                        @elseif($student->gender == 'female')
                            Perempuan
                        @else
                            -
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>No. HP Orang Tua:</strong> {{ $student->phone_parent ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Pelanggaran</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Kategori</th>
                            <th>Poin</th>
                            <th>Guru</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->violations as $violation)
                        <tr>
                            <td>{{ $violation->violation_date->format('d-m-Y') }}</td>
                            <td>{{ $violation->violation->name }}</td>
                            <td>
                                <span class="badge badge-{{ $violation->violation->category }}">
                                    {{ ucfirst($violation->violation->category) }}
                                </span>
                            </td>
                            <td><strong>{{ $violation->points }}</strong></td>
                            <td>{{ $violation->teacher->name }}</td>
                            <td>{{ $violation->notes ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Tidak ada pelanggaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Statistik Poin</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h2 class="text-primary">{{ $student->getTotalPoints() }}</h2>
                    <p class="text-muted">Total Poin</p>
                </div>

                <hr>

                <div class="mb-3">
                    <strong>Status:</strong>
                    <p class="status-{{ strtolower(str_replace(' ', '-', $student->getStatusByPoints())) }}">
                        {{ $student->getStatusByPoints() }}
                    </p>
                </div>

                <div class="alert alert-info">
                    <small>
                        <strong>Kategori Status:</strong><br>
                        • Normal: < 50 poin<br>
                        • Perhatian: ≥ 50 poin<br>
                        • Pembinaan: ≥ 75 poin<br>
                        • Panggil Orang Tua: ≥ 100 poin
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 d-grid">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
        <div class="mt-2 d-grid">
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
