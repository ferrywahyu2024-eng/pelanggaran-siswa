@extends('layouts.app')

@section('page_title', 'Jenis Pelanggaran')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <form class="d-flex gap-2" action="{{ route('violations.index') }}" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari jenis pelanggaran..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('violations.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Pelanggaran
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggaran</th>
                    <th>Kategori</th>
                    <th>Poin</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($violations as $key => $violation)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $violation->name }}</strong></td>
                    <td>
                        <span class="badge badge-{{ $violation->category }}">
                            {{ ucfirst($violation->category) }}
                        </span>
                    </td>
                    <td><span class="badge bg-warning text-dark">{{ $violation->points }} poin</span></td>
                    <td>{{ substr($violation->description ?? '-', 0, 50) }}</td>
                    <td>
                        <a href="{{ route('violations.edit', $violation->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('violations.destroy', $violation->id) }}" style="display:inline;">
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
                    <td colspan="6" class="text-center py-4">Tidak ada data pelanggaran</td>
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
