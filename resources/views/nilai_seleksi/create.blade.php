@extends('layouts.app')

@section('title', 'Tambah Nilai Seleksi')

@section('content')
<div class="container">
    <br>
    <h4>Tambah Nilai Seleksi</h4>

    <form action="{{ route('nilai_seleksi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">ID Pendaftaran</label>
            <input type="number" name="pendaftaran_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Rapor</label>
            <input type="number" name="nilai_rapor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Tes</label>
            <input type="number" name="nilai_tes" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Akhir</label>
            <input type="number" name="nilai_akhir" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('nilai_seleksi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
