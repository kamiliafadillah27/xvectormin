<?php
require 'koneksi.php';

// PROSES SIMPAN TRANSAKSI
if (isset($_POST['selesaikan_transaksi'])) {
    $tanggal = $_POST['tanggal'];
    $nama_customer = $_POST['nama_customer'];
    $id_stok = $_POST['id_stok'];
    $harga_satuan = $_POST['harga_satuan'];
    $qty = $_POST['qty'];
    $total_bayar = $_POST['total_bayar'];
    $metode = $_POST['metode'];

    $query_baju = mysqli_query($conn, "SELECT * FROM stok_baju WHERE id = '$id_stok'");
    $data_baju = mysqli_fetch_assoc($query_baju);

    if ($data_baju) {
        $kolom_warna = isset($data_baju['warna_baju']) ? $data_baju['warna_baju'] : 'Baju';
        $detail_pesanan = $kolom_warna . " - Size " . $data_baju['size'] . " (" . $data_baju['model'] . ")";

        $query_transaksi = "INSERT INTO transaksi_kasir (tanggal, nama_customer, detail_pesanan, harga_satuan, qty, total_bayar, metode) 
                            VALUES ('$tanggal', '$nama_customer', '$detail_pesanan', '$harga_satuan', '$qty', '$total_bayar', '$metode')";

        if (mysqli_query($conn, $query_transaksi)) {
            mysqli_query($conn, "UPDATE stok_baju SET qty = qty - $qty WHERE id = '$id_stok'");
            echo "<script>alert('Transaksi Berhasil!'); window.location='kasir.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Kasir | xvector</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm p-4 mb-4">
            <h2 class="fw-bold mb-4">Sistem Kasir</h2>
            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Customer</label>
                        <input type="text" name="nama_customer" class="form-control" required>
                    </div>
                </div>

                <!-- INPUT PILIH BAJU -->
                <div class="mb-3">
                    <label class="form-label">Pilih Baju dari Stok</label>
                    <select name="id_stok" class="form-select" required>
                        <option value="">-- Pilih Baju --</option>
                        <?php
                        $query_stok = mysqli_query($conn, "SELECT * FROM stok_baju WHERE qty > 0");
                        while ($stok = mysqli_fetch_assoc($query_stok)) {
                            echo "<option value='" . $stok['id'] . "'>" . $stok['warna_baju'] . " | " . $stok['size'] . " (Sisa: " . $stok['qty'] . ")</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- INPUT HARGA & QTY -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Harga Satuan</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" value="0"
                            oninput="hitungTotal()" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">QTY</label>
                        <input type="number" name="qty" id="qty" class="form-control" value="1" min="1"
                            oninput="hitungTotal()" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Total Bayar</label>
                        <input type="text" id="total_bayar_tampil" class="form-control fw-bold" readonly>
                        <input type="hidden" name="total_bayar" id="total_bayar">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode</label>
                    <select name="metode" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>

                <button type="submit" name="selesaikan_transaksi" class="btn btn-dark w-100">Selesaikan
                    Transaksi</button>
            </form>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="card shadow-sm p-4">
            <h4>Riwayat Transaksi Terakhir</h4>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Detail</th>
                        <th>QTY</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM transaksi_kasir ORDER BY id DESC LIMIT 5");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr><td>{$row['tanggal']}</td><td>{$row['nama_customer']}</td><td>{$row['detail_pesanan']}</td><td>{$row['qty']}</td><td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function hitungTotal() {
            let harga = parseFloat(document.getElementById('harga_satuan').value) || 0;
            let qty = parseFloat(document.getElementById('qty').value) || 0;
            let total = harga * qty;
            document.getElementById('total_bayar_tampil').value = total.toLocaleString('id-ID');
            document.getElementById('total_bayar').value = total;
        }
    </script>
</body>

</html>