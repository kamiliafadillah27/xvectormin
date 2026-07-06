<?php
require 'koneksi.php';

$id_invoice = $_POST['id_invoice'];

// Jika dilunasi, maka DP dianggap sama dengan Total (setelah diskon), Sisa menjadi 0, dan Status menjadi Lunas.
$sql = "UPDATE invoice SET 
        dp = total - diskon, 
        sisa = 0, 
        status_tagihan = 'Lunas' 
        WHERE id = '$id_invoice'";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Tagihan berhasil dilunasi!');
            window.location.href = 'tagihan.php';
          </script>";
} else {
    echo "Gagal melunasi tagihan: " . mysqli_error($conn);
}
?>