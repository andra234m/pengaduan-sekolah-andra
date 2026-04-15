<?php
include 'koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

// ambil data berdasarkan id
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<h3>Edit Data Siswa</h3>

<form method="post">
    Nama:<br>
    <input type="text" name="nama" value="<?= $d['nama']; ?>"><br><br>

    NIM:<br>
    <input type="text" name="nim" value="<?= $d['nim']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nim  = $_POST['nim'];

    mysqli_query($koneksi,
        "UPDATE siswa 
         SET nama='$nama', nim='$nim' 
         WHERE id='$id'"
    );

    header("Location: index.php");
}
?>