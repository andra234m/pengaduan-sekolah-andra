<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
</head>
<body>

    <h2>Tambah Data Siswa</h2>

    <a href="{{ route('siswa.index') }}">← Kembali</a>
    <br><br>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>NIM</label><br>
        <input type="text" name="nim" required><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <button type="submit">SIMPAN</button>
    </form>

</body>
</html>