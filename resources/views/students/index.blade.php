@extends('layouts.app')

@section('page_title', 'Daftar Siswa')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <form class="d-flex gap-2" action="{{ route('students.index') }}" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIS..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload"></i> Import Siswa
        </button>
        <a href="{{ route('students.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Siswa
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $key => $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $student->nis }}</strong></td>
                    <td>{{ $student->name }}</td>
                    <td><span class="badge bg-info">{{ $student->class->name }}</span></td>
                    <td>{{ $student->email ?? '-' }}</td>
                    <td>
                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('students.destroy', $student->id) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">Tidak ada data siswa</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $students->links() }}
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls" required>
                        <small class="text-muted">Format: .xlsx atau .xls</small>
                    </div>
                    <div class="alert alert-info" role="alert">
                        <strong>Template:</strong> Kolom yang diperlukan:
                        <ul class="mb-0 mt-2">
                            <li>NIS (required)</li>
                            <li>Nama (required)</li>
                            <li>Kelas (required)</li>
                            <li>Email (optional)</li>
                            <li>Tanggal Lahir (optional, format: YYYY-MM-DD)</li>
                            <li>Jenis Kelamin (optional, male/female)</li>
                            <li>Telepon Orang Tua (optional)</li>
                        </ul>
                    </div>
                    <a href="{{ route('students.template') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i> Download Template
                    </a>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
