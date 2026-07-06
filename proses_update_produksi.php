<?php
require 'koneksi.php'; // Harus dipanggil paling awal

if (!isset($conn)) {
    die("Error: Koneksi database tidak terdeteksi!");
}
// ... sisa kode kamu ...

$po_id = $_POST['po_id'];
$status_order = $_POST['status_order'];

// Mengambil tanggal, jika kosong biarkan NULL agar database tidak error
$tgl_bahan = !empty($_POST['tgl_datang_bahan']) ? "'" . $_POST['tgl_datang_bahan'] . "'" : "NULL";
$tgl_potong = !empty($_POST['tgl_potong']) ? "'" . $_POST['tgl_potong'] . "'" : "NULL";
$tgl_jahit = !empty($_POST['tgl_jahit']) ? "'" . $_POST['tgl_jahit'] . "'" : "NULL";
$tgl_selesai = !empty($_POST['tgl_selesai']) ? "'" . $_POST['tgl_selesai'] . "'" : "NULL";

$sql = "UPDATE order_po SET 
        status_order = '$status_order',
        tgl_datang_bahan = $tgl_bahan,
        tgl_potong = $tgl_potong,
        tgl_jahit = $tgl_jahit,
        tgl_selesai = $tgl_selesai
        WHERE id = '$po_id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Status Produksi Berhasil Diupdate!');
            window.location.href='produksi.php';
          </script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>