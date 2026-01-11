@extends('layouts.app')

@section('title', 'Data Calon Siswa')

@section('content')
<div class="container">
    <br>
    <h4>Data Calon Siswa</h4>

    <a href="{{ route('calon_siswa.create') }}" class="btn btn-primary mb-3">
        + Tambah Calon Siswa
    </a>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>User ID</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Asal Sekolah</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($calon_siswa as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->user_id }}</td>
                <td>{{ $item->nisn }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ $item->asal_sekolah }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>
                    <a href="{{ route('calon_siswa.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('calon_siswa.destroy', $item->id) }}"
                          method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
