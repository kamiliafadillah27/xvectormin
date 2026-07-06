<?php
require 'koneksi.php';
$id = $_POST['id']; // Jika kosong, berarti tambah baru
$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis'];
$keterangan = $_POST['keterangan'];
$nominal = str_replace('.', '', $_POST['nominal']); // Hapus titik

if (empty($id)) {
    mysqli_query($conn, "INSERT INTO keuangan (tanggal, jenis, keterangan, nominal) VALUES ('$tanggal', '$jenis', '$keterangan', '$nominal')");
} else {
    mysqli_query($conn, "UPDATE keuangan SET tanggal='$tanggal', jenis='$jenis', keterangan='$keterangan', nominal='$nominal' WHERE id='$id'");
}
header("location: keuangan.php");
?>