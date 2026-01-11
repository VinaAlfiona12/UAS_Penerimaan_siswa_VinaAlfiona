@extends('layouts.app')

@section('title', 'Data Nilai Seleksi')

@section('content')
<div class="container">
    <br>
    <h4>Data Nilai Seleksi</h4>

    <a href="{{ route('nilai_seleksi.create') }}" class="btn btn-primary mb-3">
        + Tambah Nilai Seleksi
    </a>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th width="50">No</th>
                <th>ID Pendaftaran</th>
                <th>Nilai Rapor</th>
                <th>Nilai Tes</th>
                <th>Nilai Akhir</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilaiSeleksi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->pendaftaran_id }}</td>
                <td>{{ $item->nilai_rapor }}</td>
                <td>{{ $item->nilai_tes }}</td>
                <td>{{ $item->nilai_akhir }}</td>
                <td>
                    <a href="{{ route('nilai_seleksi.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('nilai_seleksi.destroy', $item->id) }}"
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
                <td colspan="6" class="text-center">
                    Data nilai seleksi belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
