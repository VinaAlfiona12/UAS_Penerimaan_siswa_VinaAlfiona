@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Jurusan</h4>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Jurusan</label>
            <input type="text" name="nama_jurusan" class="form-control"
                   value="{{ $jurusan->nama_jurusan }}">
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $jurusan->keterangan }}</textarea>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
