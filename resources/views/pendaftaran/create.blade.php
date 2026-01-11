@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')
<div class="container">
    <br>
    <h4>Tambah Pendaftaran</h4>

    <form action="{{ route('pendaftaran.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Calon Siswa ID</label>
            <input type="number" name="calon_siswa_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan ID</label>
            <input type="number" name="jurusan_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pendaftaran</label>
            <select name="status" class="form-control" required>
                <option value="menunggu">Menunggu</option>
                <option value="diterima">Diterima</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
