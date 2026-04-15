<?php
// koneksi database
include 'koneksi.php';

// menangkap data dari form
$nama   = $_POST['nama'];
$nim    = $_POST['nim'];
$alamat = $_POST['alamat'];

// menginput data ke database
mysqli_query(
    $koneksi,
    "INSERT INTO siswa (id, nama, nim, alamat) 
     VALUES (NULL, '$nama', '$nim', '$alamat')"
);

// mengalihkan halaman kembali ke index.php
header("Location: index.php");
exit;