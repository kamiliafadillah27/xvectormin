<?php
require 'koneksi.php';
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$qty = $_POST['qty'];

mysqli_query($conn, "INSERT INTO stok_keperluan (nama_barang, harga_satuan, qty) VALUES ('$nama', '$harga', '$qty')");
header("location: stok.php");
?>