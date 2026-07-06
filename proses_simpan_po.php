<?php
// 1. Panggil koneksi database
require 'koneksi.php';

// 2. Tangkap & Amankan data utama agar tidak error saat ada tanda kutip
$nama_customer = mysqli_real_escape_string($conn, $_POST['nama_customer']);
$tgl_masuk = $_POST['tgl_masuk'];
$dateline = $_POST['dateline'];
$model = mysqli_real_escape_string($conn, $_POST['model']);
$keterangan_model = mysqli_real_escape_string($conn, $_POST['keterangan_model']);
$warna_baju = mysqli_real_escape_string($conn, $_POST['warna_baju']);
$bahan = mysqli_real_escape_string($conn, $_POST['bahan']);
$sablon = mysqli_real_escape_string($conn, $_POST['sablon']);
$status_order = mysqli_real_escape_string($conn, $_POST['status_order']);
$catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

// 3. Proses Upload Gambar
$nama_file_gambar = "";
if (isset($_FILES['gambar_sablon']) && $_FILES['gambar_sablon']['error'] == 0) {
    $folder_tujuan = "uploads/";
    if (!file_exists($folder_tujuan)) {
        mkdir($folder_tujuan, 0777, true);
    }

    $nama_file_asli = $_FILES['gambar_sablon']['name'];
    $nama_file_gambar = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $nama_file_asli);

    move_uploaded_file($_FILES['gambar_sablon']['tmp_name'], $folder_tujuan . $nama_file_gambar);
}

// 4. Simpan Data Utama
$sql_po = "INSERT INTO order_po (nama_customer, tgl_masuk, bahan, sablon, model, keterangan_model, warna_baju, dateline, catatan, gambar_sablon, status_order) 
           VALUES ('$nama_customer', '$tgl_masuk', '$bahan', '$sablon', '$model', '$keterangan_model', '$warna_baju', '$dateline', '$catatan', '$nama_file_gambar', '$status_order')";

if (mysqli_query($conn, $sql_po)) {
    $po_id = mysqli_insert_id($conn);

    // 5. Simpan Data Detail Ukuran
    $kategori_size = $_POST['kategori_size'];
    $size = $_POST['size'];
    $lengan = $_POST['lengan'];
    $qty = $_POST['qty'];

    for ($i = 0; $i < count($size); $i++) {
        if (!empty($size[$i]) && !empty($qty[$i])) {
            $kat = mysqli_real_escape_string($conn, $kategori_size[$i]);
            $sz = mysqli_real_escape_string($conn, $size[$i]);
            $lng = mysqli_real_escape_string($conn, $lengan[$i]);
            $qt = (int) $qty[$i];

            $sql_size = "INSERT INTO order_detail_size (po_id, kategori_size, size, lengan, qty) 
                         VALUES ('$po_id', '$kat', '$sz', '$lng', '$qt')";
            mysqli_query($conn, $sql_size);
        }
    }

    echo "<script>alert('Data PO berhasil disimpan!'); window.location.href = 'po.php';</script>";
} else {
    echo "Error Database: " . mysqli_error($conn);
}
?>