@extends('layouts.app')

@section('page_title', 'Daftar Kelas')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <form class="d-flex gap-2" action="{{ route('classes.index') }}" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari nama kelas..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('classes.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Kelas
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Grade</th>
                    <th>Jumlah Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $key => $class)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $class->name }}</strong></td>
                    <td>{{ $class->grade ?? '-' }}</td>
                    <td><span class="badge bg-primary">{{ $class->students_count }}</span></td>
                    <td>
                        <a href="{{ route('classes.edit', $class->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('classes.destroy', $class->id) }}" style="display:inline;">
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
                    <td colspan="5" class="text-center py-4">Tidak ada data kelas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $classes->links() }}
</div>
@endsection
