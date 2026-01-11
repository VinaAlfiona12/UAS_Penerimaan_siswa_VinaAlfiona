@extends('layouts.app')

@section('title', 'Edit Calon Siswa')

@section('content')
<div class="container">
    <br>
    <h4>Edit Calon Siswa</h4>

    <form action="{{ route('calon_siswa.update', $calon_siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">User ID</label>
            <input type="number" name="user_id" class="form-control"
                   value="{{ $calon_siswa->user_id }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NISN</label>
            <input type="text" name="nisn" class="form-control"
                   value="{{ $calon_siswa->nisn }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control"
                   value="{{ $calon_siswa->nama_lengkap }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="L" {{ $calon_siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="P" {{ $calon_siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" class="form-control"
                   value="{{ $calon_siswa->asal_sekolah }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ $calon_siswa->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ $calon_siswa->no_hp }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('calon_siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
