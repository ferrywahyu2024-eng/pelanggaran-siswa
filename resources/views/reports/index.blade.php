@extends('layouts.app')

@section('page_title', 'Laporan & Export')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Filter Laporan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('reports.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Kelas</label>
                        <select class="form-control" name="class_id">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" @if(request('class_id') == $class->id) selected @endif>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Siswa</label>
                        <select class="form-control" name="student_id">
                            <option value="">-- Semua Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" @if(request('student_id') == $student->id) selected @endif>
                                    {{ $student->nis }} - {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jenis Pelanggaran</label>
                        <select class="form-control" name="violation_id">
                            <option value="">-- Semua Pelanggaran --</option>
                            @foreach($violations as $violation)
                                <option value="{{ $violation->id }}" @if(request('violation_id') == $violation->id) selected @endif>
                                    {{ $violation->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-12">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Filter</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 float-start">Export Data</h5>
                <div class="float-end d-flex gap-2">
                    <form method="POST" action="{{ route('reports.exportExcel') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                        <input type="hidden" name="student_id" value="{{ request('student_id') }}">
                        <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                        <button class="btn btn-success btn-sm" type="submit" title="Export semua data ke Excel">
                            <i class="bi bi-file-earmark-excel"></i> Export Excel
                        </button>
                    </form>
                    <form method="POST" action="{{ route('reports.exportPdf') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                        <input type="hidden" name="student_id" value="{{ request('student_id') }}">
                        <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                        <button class="btn btn-danger btn-sm" type="submit" title="Export semua data ke PDF">
                            <i class="bi bi-file-earmark-pdf"></i> Export PDF
                        </button>
                    </form>
                    <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#exportPerSiswaModal" title="Export PDF masing-masing siswa">
                        <i class="bi bi-file-pdf"></i> Export PDF Per Siswa
                    </button>
                </div>
            </div>
            <div class="card-body small text-muted">
                <i class="bi bi-info-circle"></i>
                <strong>Export Excel/PDF:</strong> Mengekspor semua data pelanggaran sesuai filter.
                <strong>Export PDF Per Siswa:</strong> Mengekspor laporan detail untuk setiap siswa secara terpisah dalam satu file ZIP.
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">10 Siswa dengan Poin Tertinggi</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Total Poin</th>
                            <th>Status</th>
                            <th>Export</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topViolators as $key => $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->name }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $student->violations_sum_points ?? 0 }}</span></td>
                            <td>
                                @php
                                    $status = $student->getStatusByPoints();
                                @endphp
                                <span class="status-{{ strtolower(str_replace(' ', '-', $status)) }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('reports.exportPdfPerSiswa', $student->id) }}"
                                   class="btn btn-sm btn-danger"
                                   title="Export laporan PDF"
                                   target="_blank">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Statistik Singkat</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="stat-box p-3 bg-light rounded">
                            <strong>Total Pelanggaran</strong>
                            <h3>{{ $violations_data->total() }}</h3>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="stat-box p-3 bg-light rounded">
                            <strong>Poin Tertinggi</strong>
                            <h3>{{ $topViolators->first()?->violations_sum_points ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Pelanggaran</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Kategori</th>
                            <th>Poin</th>
                            <th>Guru</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($violations_data as $key => $violation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $violation->violation_date->format('d-m-Y') }}</td>
                            <td><strong>{{ $violation->student->nis }}</strong></td>
                            <td>{{ $violation->student->name }}</td>
                            <td>{{ $violation->student->class->name }}</td>
                            <td>{{ $violation->violation->name }}</td>
                            <td>
                                <span class="badge badge-{{ $violation->violation->category }}">
                                    {{ ucfirst($violation->violation->category) }}
                                </span>
                            </td>
                            <td><span class="badge bg-warning text-dark">{{ $violation->points }}</span></td>
                            <td>{{ $violation->teacher->name }}</td>
                            <td>
                                <a href="{{ route('reports.exportPdfPerSiswa', $violation->student->id) }}"
                                   class="btn btn-sm btn-danger"
                                   title="Export PDF untuk siswa ini"
                                   target="_blank">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">Tidak ada data pelanggaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $violations_data->links() }}
        </div>
    </div>
</div>

<!-- Modal Export PDF Per Siswa -->
<div class="modal fade" id="exportPerSiswaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export PDF Per Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle"></i> <strong>Fitur ini memungkinkan Anda mengekspor laporan pelanggaran untuk setiap siswa secara terpisah.</strong>
                    <p class="mb-0 mt-2">Pilih siswa dari daftar di bawah untuk mengunduh laporan PDF mereka.</p>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label"><strong>Daftar Siswa dengan Pelanggaran</strong></label>
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Total Poin</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $uniqueStudents = collect();
                                        foreach($violations_data as $violation) {
                                            if (!$uniqueStudents->contains('id', $violation->student->id)) {
                                                $uniqueStudents->push($violation->student);
                                            }
                                        }
                                    @endphp

                                    @forelse($uniqueStudents as $student)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $student->nis }}</strong></td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->class->name }}</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                {{ $student->getTotalPoints() }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $status = $student->getStatusByPoints();
                                            @endphp
                                            <span class="status-{{ strtolower(str_replace(' ', '-', $status)) }}">
                                                {{ $status }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('reports.exportPdfPerSiswa', $student->id) }}"
                                               class="btn btn-sm btn-danger"
                                               title="Export PDF untuk {{ $student->name }}"
                                               target="_blank">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Tidak ada data siswa</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS untuk status badges -->
<style>
    .status-normal { color: #28a745; font-weight: bold; }
    .status-perhatian { color: #ff9800; font-weight: bold; }
    .status-pembinaan { color: #ff5722; font-weight: bold; }
    .status-panggil-orang-tua { color: #f44336; font-weight: bold; }

    .badge-ringan { background-color: #d4edda; color: #155724; }
    .badge-sedang { background-color: #fff3cd; color: #856404; }
    .badge-berat { background-color: #f8d7da; color: #721c24; }
</style>
@endsection
