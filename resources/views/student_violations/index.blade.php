@extends('layouts.app')

@section('page_title', 'Daftar Pelanggaran')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <form class="d-flex gap-2" action="{{ route('student_violations.index') }}" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari nama siswa..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('student_violations.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Input Pelanggaran
        </a>
    </div>
</div>

<div class="card">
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
                @forelse($violations as $key => $violation)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $violation->violation_date->format('d-m-Y') }}</td>
                    <td><strong>{{ $violation->student->nis }}</strong></td>
                    <td>{{ $violation->student->name }}</td>
                    <td><span class="badge bg-info">{{ $violation->student->class->name }}</span></td>
                    <td>{{ $violation->violation->name }}</td>
                    <td>
                        <span class="badge badge-{{ $violation->violation->category }}">
                            {{ ucfirst($violation->violation->category) }}
                        </span>
                    </td>
                    <td><span class="badge bg-warning text-dark">{{ $violation->points }}</span></td>
                    <td>{{ $violation->teacher->name }}</td>
                    <td>
                        <form method="POST" action="{{ route('student_violations.destroy', $violation->id) }}" style="display:inline;">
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
                    <td colspan="10" class="text-center py-4">Tidak ada data pelanggaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $violations->links() }}
</div>
@endsection
