<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berkas</title>
</head>
<body>

<h2>Tambah Berkas</h2>

<form action="{{ route('berkas.store') }}" method="POST">
    @csrf

    <label>Nama Berkas</label><br>
    <input type="text" name="nama_berkas"><br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>

<a href="{{ route('berkas.index') }}">Kembali</a>

</body>
</html>
