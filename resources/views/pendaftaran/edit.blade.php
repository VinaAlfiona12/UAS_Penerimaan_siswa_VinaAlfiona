@extends('layouts.app')

@section('title', 'Edit Pendaftaran')

@section('content')
<div class="container">
    <br>
    <h4>Edit Pendaftaran</h4>

    <form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Calon Siswa ID</label>
            <input type="number" name="calon_siswa_id" class="form-control"
                   value="{{ $pendaftaran->calon_siswa_id }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan ID</label>
            <input type="number" name="jurusan_id" class="form-control"
                   value="{{ $pendaftaran->jurusan_id }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pendaftaran</label>
            <select name="status" class="form-control" required>
                <option value="menunggu" {{ $pendaftaran->status == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="diterima" {{ $pendaftaran->status == 'diterima' ? 'selected' : '' }}>
                    Diterima
                </option>
                <option value="ditolak" {{ $pendaftaran->status == 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
