<!DOCTYPE html>
<html>
<head>
    <title>Data Berkas</title>
</head>
<body>

<h2>Data Berkas</h2>

<a href="{{ route('berkas.create') }}">Tambah Berkas</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Berkas</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    @foreach($berkas as $b)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $b->nama_berkas }}</td>
        <td>{{ $b->keterangan }}</td>
        <td>
            <a href="{{ route('berkas.edit', $b->id) }}">Edit</a>

            <form action="{{ route('berkas.destroy', $b->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
