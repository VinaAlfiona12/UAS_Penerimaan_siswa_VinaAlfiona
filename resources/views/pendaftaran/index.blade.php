@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">
    <br>
    <h4>Data Pendaftaran</h4>

    <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary mb-3">
        + Tambah Pendaftaran
    </a>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th width="50">No</th>
                <th>ID Calon Siswa</th>
                <th>ID Jurusan</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendaftaran as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->calon_siswa_id }}</td>
                <td>{{ $item->jurusan_id }}</td>
                <td>
                    <span class="badge 
                        {{ $item->status == 'diterima' ? 'bg-success' : 
                           ($item->status == 'ditolak' ? 'bg-danger' : 'bg-warning') }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('pendaftaran.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('pendaftaran.destroy', $item->id) }}"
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
            @empty
            <tr>
                <td colspan="5" class="text-center">
                    Data pendaftaran belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
