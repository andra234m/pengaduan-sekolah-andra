<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
</head>
<body style="padding: 20px; font-family: sans-serif;">

    <h2>Aplikasi Pegawai Sederhana</h2>

    <div style="border: 1px solid #ccc; padding: 15px; background: #f9f9f9; width: 300px;">
        <h3>Tambah Data</h3>
        <form action="{{ url('/pegawai') }}" method="POST">
            @csrf
            <label>Nama:</label><br>
            <input type="text" name="nama" required><br><br>
            
            <label>Jabatan:</label><br>
            <input type="text" name="jabatan" required><br><br>
            
            <button type="submit">Simpan</button>
        </form>
    </div>

    <br><hr><br>

    <h3>Daftar Pegawai</h3>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
        <thead>
            <tr style="background: #eee;">
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jabatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>