@extends('layouts.app')

@section('page_title', 'Edit Jenis Pelanggaran')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('violations.update', $violation->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggaran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $violation->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-control @error('category') is-invalid @enderror" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="ringan" @if(old('category', $violation->category) == 'ringan') selected @endif>Ringan</option>
                            <option value="sedang" @if(old('category', $violation->category) == 'sedang') selected @endif>Sedang</option>
                            <option value="berat" @if(old('category', $violation->category) == 'berat') selected @endif>Berat</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Poin <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('points') is-invalid @enderror" name="points" value="{{ old('points', $violation->points) }}" min="0" required>
                        @error('points')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4">{{ old('description', $violation->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Update</button>
                        <a href="{{ route('violations.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
