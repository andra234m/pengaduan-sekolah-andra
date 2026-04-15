<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan CRUD</title>
</head>
<body>
    <h2>CRUD DATA SISWA - Cipta Kerja Mandiri</h2>
    <br>
    <a href="tambah.php">+ TAMBAH DATA SISWA</a>
    <br><br>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM siswa");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['alamat'] ?? '-'; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>">EDIT</a> |
                <a href="hapus.php?id=<?= $d['id']; ?>">HAPUS</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>