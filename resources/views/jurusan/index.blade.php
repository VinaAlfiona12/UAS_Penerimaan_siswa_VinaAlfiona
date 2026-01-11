@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Data Jurusan</h4>
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary mb-2">Tambah Jurusan</a>

    <table class="table table-bordered">
        <tr>
            <th>Nama Jurusan</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        @foreach ($jurusan as $j)
        <tr>
            <td>{{ $j->nama_jurusan }}</td>
            <td>{{ $j->keterangan }}</td>
            <td>
                <a href="{{ route('jurusan.edit', $j->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('jurusan.destroy', $j->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
