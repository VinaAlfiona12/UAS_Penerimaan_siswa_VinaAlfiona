<!DOCTYPE html>
<html>
<head>
    <title>Edit Berkas</title>
</head>
<body>

<h2>Edit Berkas</h2>

<form action="{{ route('berkas.update', $berkas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Berkas</label><br>
    <input type="text" name="nama_berkas" value="{{ $berkas->nama_berkas }}"><br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan">{{ $berkas->keterangan }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<a href="{{ route('berkas.index') }}">Kembali</a>

</body>
</html>
