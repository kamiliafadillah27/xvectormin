<?php
require 'koneksi.php';

$no_faktur = $_POST['no_faktur'];
$nama_customer = $_POST['nama_customer'];
$tanggal = date('Y-m-d'); // Tanggal otomatis hari ini
$total = $_POST['total'];
$dp = $_POST['dp'];
$sisa = $_POST['sisa'];
$diskon = $_POST['diskon'];
$metode_bayar = $_POST['metode_bayar'];

// Otomatis menentukan status: Jika sisa kurang dari atau sama dengan 0, maka Lunas.
$status_tagihan = ($sisa <= 0) ? 'Lunas' : 'Nunggak';

$sql = "INSERT INTO invoice (no_faktur, nama_customer, tanggal, total, dp, sisa, diskon, metode_bayar, status_tagihan) 
        VALUES ('$no_faktur', '$nama_customer', '$tanggal', '$total', '$dp', '$sisa', '$diskon', '$metode_bayar', '$status_tagihan')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Invoice berhasil disimpan dan masuk ke Catatan Tagihan!');
            window.location.href = 'tagihan.php';
          </script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>