@extends('layouts.app')

@section('page_title', 'Input Pelanggaran Siswa')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('student_violations.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pelanggaran <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('violation_date') is-invalid @enderror" name="violation_date" value="{{ old('violation_date', date('Y-m-d')) }}" required>
                        @error('violation_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Siswa <span class="text-danger">*</span></label>
                        <select class="form-control @error('student_id') is-invalid @enderror" name="student_id" id="student_id" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" @if(old('student_id') == $student->id) selected @endif>
                                    {{ $student->nis }} - {{ $student->name }} ({{ $student->class->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pelanggaran <span class="text-danger">*</span></label>
                        <select class="form-control @error('violation_id') is-invalid @enderror" name="violation_id" id="violation_id" required>
                            <option value="">-- Pilih Pelanggaran --</option>
                            @foreach($violations as $violation)
                                <option value="{{ $violation->id }}" @if(old('violation_id') == $violation->id) selected @endif data-points="{{ $violation->points }}">
                                    {{ $violation->name }} ({{ ucfirst($violation->category) }} - {{ $violation->points }} poin)
                                </option>
                            @endforeach
                        </select>
                        @error('violation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Guru yang Mencatat <span class="text-danger">*</span></label>
                        <select class="form-control @error('teacher_id') is-invalid @enderror" name="teacher_id" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @if(old('teacher_id') == $teacher->id) selected @endif>
                                    {{ $teacher->name }} ({{ $teacher->nip }})
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Poin yang Diberikan</label>
                        <input type="number" class="form-control" id="points" readonly>
                        <small class="text-muted">Poin otomatis terisi berdasarkan jenis pelanggaran</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="4" placeholder="Jelaskan singkat kejadian pelanggaran...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('student_violations.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('extra_js')
<script>
document.getElementById('violation_id').addEventListener('change', function() {
    const points = this.options[this.selectedIndex].dataset.points;
    document.getElementById('points').value = points || '';
});
</script>
@endsection
@endsection
