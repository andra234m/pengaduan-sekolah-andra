<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
</head>
<body>

<a href="index.php">KEMBALI</a>
<br><br>

<h3>EDIT DATA SISWA</h3>

<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = '$id'");

while ($d = mysqli_fetch_array($data)) {
?>
    <form method="post" action="update.php">
        <table>
            <tr>
                <td>NO</td>
                <td>
                    <input type="hidden" name="id" value="<?= $d['id']; ?>">
                    <input type="text" name="nama" value="<?= $d['nama']; ?>" required>
                </td>
            </tr>

            <tr>
                <td>NIM</td>
                <td>
                    <input type="number" name="nim" value="<?= $d['nim']; ?>" required>
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>
                    <input type="text" name="alamat" value="<?= $d['alamat']; ?>">
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <input type="submit" value="SIMPAN">
                </td>
            </tr>
        </table>
    </form>
<?php
}
?>

</body>
</html>