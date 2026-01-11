@extends('layouts.app')

@section('title', 'Edit Nilai Seleksi')

@section('content')
<div class="container">
    <br>
    <h4>Edit Nilai Seleksi</h4>

    <form action="{{ route('nilai_seleksi.update', $nilai_seleksi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">ID Pendaftaran</label>
            <input type="number" name="pendaftaran_id" class="form-control"
                   value="{{ $nilai_seleksi->pendaftaran_id }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Rapor</label>
            <input type="number" name="nilai_rapor" class="form-control"
                   value="{{ $nilai_seleksi->nilai_rapor }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Tes</label>
            <input type="number" name="nilai_tes" class="form-control"
                   value="{{ $nilai_seleksi->nilai_tes }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Akhir</label>
            <input type="number" name="nilai_akhir" class="form-control"
                   value="{{ $nilai_seleksi->nilai_akhir }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('nilai_seleksi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
