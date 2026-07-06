<?php
require 'koneksi.php';

// =======================================================================
// 1. PROSES SIMPAN INVOICE BARU
// =======================================================================
if (isset($_POST['simpan_invoice'])) {
    $no_faktur = $_POST['no_faktur'];
    $nama_customer = $_POST['nama_customer'];
    $total_awal = $_POST['total_awal'];
    $diskon = $_POST['diskon'];
    $dp = $_POST['dp'];
    $sisa = $_POST['sisa'];
    $metode = $_POST['metode_pembayaran'];

    $query_invoice = "INSERT INTO invoice (no_faktur, nama_customer, total_awal, diskon, dp, sisa, metode_pembayaran) 
                      VALUES ('$no_faktur', '$nama_customer', '$total_awal', '$diskon', '$dp', '$sisa', '$metode')";
    mysqli_query($conn, $query_invoice);

    echo "<script>alert('Tagihan Baru Berhasil Disimpan!'); window.location='invoice.php';</script>";
}

// =======================================================================
// 2. PROSES UPDATE (EDIT) INVOICE YANG SUDAH ADA
// =======================================================================
if (isset($_POST['update_invoice'])) {
    $id_edit = $_POST['id_invoice'];
    $nama_customer = $_POST['nama_customer'];
    $total_awal = $_POST['total_awal'];
    $diskon = $_POST['diskon'];
    $dp = $_POST['dp'];
    $sisa = $_POST['sisa'];
    $metode = $_POST['metode_pembayaran'];

    $query_update = "UPDATE invoice SET 
                        nama_customer = '$nama_customer',
                        total_awal = '$total_awal',
                        diskon = '$diskon',
                        dp = '$dp',
                        sisa = '$sisa',
                        metode_pembayaran = '$metode'
                     WHERE id = '$id_edit'";
    mysqli_query($conn, $query_update);

    echo "<script>alert('Data Tagihan Berhasil Diperbarui!'); window.location='invoice.php';</script>";
}

// =======================================================================
// 3. PROSES HAPUS (DELETE) INVOICE
// =======================================================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_hapus = "DELETE FROM invoice WHERE id = '$id_hapus'";
    mysqli_query($conn, $query_hapus);

    echo "<script>alert('Data Tagihan Berhasil Dihapus!'); window.location='invoice.php';</script>";
}

// =======================================================================
// PERSIAPAN DATA TAMPILAN & MODE EDIT
// =======================================================================
$tgl_hari_ini = date("d F Y");
$no_faktur_tampil = "NF-" . date("ymd") . rand(100, 999);
$mode = "simpan";
$data_edit = null;

// Jika tombol Edit diklik
if (isset($_GET['edit'])) {
    $mode = "update";
    $id = $_GET['edit'];
    $q_edit = mysqli_query($conn, "SELECT * FROM invoice WHERE id = '$id'");
    $data_edit = mysqli_fetch_assoc($q_edit);
    $no_faktur_tampil = $data_edit['no_faktur']; // Gunakan no faktur lama saat diedit
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice | MindInsight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .inv-container {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: #000;
        }

        .table-custom-header {
            background-color: #1cc3e8 !important;
            color: black !important;
            border-top: 3px solid black;
            border-bottom: 3px solid black;
        }

        .table-custom-header th {
            padding: 5px 10px;
        }

        .border-bottom-thick {
            border-bottom: 3px solid black !important;
        }

        .bg-sisa {
            background-color: #ff0000 !important;
            color: white !important;
            font-weight: bold;
        }

        .bg-diskon {
            background-color: #f49b9b !important;
            color: black !important;
            font-weight: bold;
        }

        input:focus {
            outline: none !important;
            box-shadow: none !important;
        }

        @media print {
            body {
                background-color: #fff;
            }

            .inv-container {
                margin: 0;
                padding: 10mm;
                box-shadow: none;
                width: 100%;
            }

            .d-print-none {
                display: none !important;
            }

            input[type="number"]::-webkit-inner-spin-button,
            input[type="number"]::-webkit-outer-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="text-center mt-4 d-print-none">
        <a href="index.php" class="btn btn-secondary me-2">&laquo; Kembali ke Beranda</a>
        <button onclick="window.print()" class="btn btn-success me-2">🖨️ Cetak PDF / Screenshot</button>
        <?php if ($mode == 'update'): ?>
            <a href="invoice.php" class="btn btn-warning">Batal Edit (Buat Baru)</a>
        <?php endif; ?>
    </div>

    <div class="inv-container" id="area-invoice">
        <form action="" method="POST">

            <input type="hidden" name="no_faktur" value="<?php echo $no_faktur_tampil; ?>">
            <?php if ($mode == 'update'): ?>
                <!-- ID Invoice yang sedang diedit -->
                <input type="hidden" name="id_invoice" value="<?php echo $data_edit['id']; ?>">
            <?php endif; ?>

            <div class="row mb-5">
                <div class="col-6"><img src="uploads/logoXV.jpeg" alt="Logo X-Vector" style="max-width: 200px;"></div>
                <div class="col-6 text-end">
                    <p class="mb-0" style="font-size: 0.9em;">No. <?php echo $no_faktur_tampil; ?></p>
                    <h1 class="fw-bold mt-3" style="font-family: serif; letter-spacing: 2px;">INVOICE</h1>
                    <?php if ($mode == 'update'): ?>
                        <span class="badge bg-warning text-dark d-print-none">Mode Edit Data</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row mb-4" style="font-size: 0.95em;">
                <div class="col-6">
                    <strong>Billed to :</strong><br>
                    <input type="text" name="nama_customer" class="form-control border-0 p-0 fw-bold"
                        placeholder="Nama Customer" required
                        value="<?php echo $mode == 'update' ? $data_edit['nama_customer'] : ''; ?>">
                </div>
                <div class="col-6 text-end">
                    Alamat : Jl. Sadar Belakang Pertokoan Pasar Jumat Purwakarta<br>
                    Account Number : BCA <strong>[2311731710]</strong><br>
                    A.n. Taufik Hidayat
                </div>
            </div>

            <div class="row mb-4" style="font-size: 0.95em;">
                <div class="col-12"><strong>Date :</strong><br>Purwakarta, <?php echo $tgl_hari_ini; ?></div>
            </div>

            <table class="table table-borderless align-middle border-bottom-thick">
                <thead class="table-custom-header">
                    <tr>
                        <th style="width: 40%; text-align: center;">Keterangan</th>
                        <th style="width: 15%; text-align: center;">Size</th>
                        <th style="width: 15%; text-align: center;">QTY</th>
                        <th style="width: 15%; text-align: center;">Unit Price</th>
                        <th style="width: 15%; text-align: center;">Total Price</th>
                    </tr>
                </thead>
                <tbody id="body-invoice">
                    <tr>
                        <td><input type="text" name="desc[]" class="form-control border-0"
                                placeholder="Ketik deskripsi..." required></td>
                        <td><input type="text" name="size[]" class="form-control border-0 text-center"
                                placeholder="M/L/XL"></td>
                        <td><input type="number" name="qty[]" class="form-control border-0 text-center qty-input"
                                value="0" oninput="hitungOtomatis()"></td>
                        <td><input type="number" name="price[]" class="form-control border-0 text-end price-input"
                                value="0" oninput="hitungOtomatis()"></td>
                        <td class="text-end fw-bold subtotal pe-3">0</td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="btn btn-sm btn-outline-primary mb-3 d-print-none" onclick="tambahBaris()">+
                Tambah Baris Baru</button>

            <div class="row mt-4" style="font-size: 0.95em;">
                <div class="col-6 mt-4">
                    <strong>Minimal DP 50%</strong><br><strong>Note :</strong> Thank you for choosing us!
                </div>
                <div class="col-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-end py-1"><strong>Total</strong></td>
                            <td class="text-end py-1"><input type="number" id="total_all" name="total_awal"
                                    class="form-control border-0 p-0 text-end fw-bold" readonly
                                    value="<?php echo $mode == 'update' ? $data_edit['total_awal'] : '0'; ?>"></td>
                        </tr>
                        <tr>
                            <td class="text-end py-1"><strong>Uang masuk</strong></td>
                            <td class="text-end py-1"><input type="number" name="dp" id="dp"
                                    class="form-control border-0 p-0 text-end" oninput="hitungOtomatis()"
                                    value="<?php echo $mode == 'update' ? $data_edit['dp'] : '0'; ?>"></td>
                        </tr>
                        <tr class="bg-sisa">
                            <td class="text-end py-1 bg-sisa">Sisa</td>
                            <td class="text-end py-1 bg-sisa"><input type="number" name="sisa" id="sisa"
                                    class="form-control border-0 p-0 text-end bg-sisa" readonly
                                    value="<?php echo $mode == 'update' ? $data_edit['sisa'] : '0'; ?>"></td>
                        </tr>
                        <tr class="bg-diskon">
                            <td class="text-end py-1 bg-diskon">Diskon</td>
                            <td class="text-end py-1 bg-diskon"><input type="number" name="diskon" id="diskon"
                                    class="form-control border-0 p-0 text-end bg-diskon" oninput="hitungOtomatis()"
                                    value="<?php echo $mode == 'update' ? $data_edit['diskon'] : '0'; ?>"></td>
                        </tr>
                        <tr class="d-print-none">
                            <td class="text-end py-2">Metode Bayar:</td>
                            <td class="py-2">
                                <select name="metode_pembayaran" class="form-select border-1 form-select-sm">
                                    <option value="Cash" <?php echo ($mode == 'update' && $data_edit['metode_pembayaran'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                                    <option value="Transfer" <?php echo ($mode == 'update' && $data_edit['metode_pembayaran'] == 'Transfer') ? 'selected' : ''; ?>>Transfer
                                    </option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="text-center mt-5 d-print-none border-top pt-4">
                <?php if ($mode == 'update'): ?>
                    <button type="submit" name="update_invoice" class="btn btn-warning px-5 py-2 fw-bold">Update Catatan
                        Tagihan</button>
                <?php else: ?>
                    <button type="submit" name="simpan_invoice" class="btn btn-primary px-5 py-2 fw-bold">Simpan Ke Database
                        Tagihan</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- RIWAYAT INVOICE -->
    <div class="inv-container p-4 mt-4 d-print-none" style="min-height: auto;">
        <h4 class="fw-bold mb-3">Catatan Tagihan</h4>
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>No Faktur</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Sisa</th>
                    <th>Metode</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM invoice ORDER BY id DESC LIMIT 5");
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['no_faktur']}</td>
                                <td>{$row['nama_customer']}</td>
                                <td>Rp " . number_format($row['total_awal'], 0, ',', '.') . "</td>
                                <td>Rp " . number_format($row['sisa'], 0, ',', '.') . "</td>
                                <td>{$row['metode_pembayaran']}</td>
                                <td class='text-center'>
                                    <a href='?edit={$row['id']}' class='btn btn-sm btn-warning text-dark fw-bold mb-1'>Edit</a>
                                    <a href='?hapus={$row['id']}' class='btn btn-sm btn-danger fw-bold mb-1' onclick=\"return confirm('Yakin ingin menghapus tagihan dari {$row['nama_customer']} ini? Data yang dihapus tidak bisa dikembalikan.');\">Hapus</a>
                                </td>
                              </tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function hitungOtomatis() {
            let totalAll = 0;
            document.querySelectorAll('#body-invoice tr').forEach(row => {
                let q = parseFloat(row.querySelector('.qty-input').value) || 0;
                let p = parseFloat(row.querySelector('.price-input').value) || 0;
                let sub = q * p;
                row.querySelector('.subtotal').innerText = sub.toLocaleString('id-ID');
                totalAll += sub;
            });

            // Jika dalam mode edit dan baris tabel kosong, gunakan total yang sudah ada di database
            let existingTotal = parseFloat(document.getElementById('total_all').value) || 0;
            if (totalAll > 0) {
                document.getElementById('total_all').value = totalAll;
            } else {
                totalAll = existingTotal;
            }

            let dp = parseFloat(document.getElementById('dp').value) || 0;
            let diskon = parseFloat(document.getElementById('diskon').value) || 0;

            let sisaHitung = totalAll - dp - diskon;
            document.getElementById('sisa').value = sisaHitung > 0 ? sisaHitung : 0;
        }

        function tambahBaris() {
            const tbody = document.getElementById('body-invoice');
            const newRow = `
                <tr>
                    <td><input type="text" name="desc[]" class="form-control border-0" placeholder="Ketik deskripsi..." required></td>
                    <td><input type="text" name="size[]" class="form-control border-0 text-center" placeholder="M/L/XL"></td>
                    <td><input type="number" name="qty[]" class="form-control border-0 text-center qty-input" value="0" oninput="hitungOtomatis()"></td>
                    <td><input type="number" name="price[]" class="form-control border-0 text-end price-input" value="0" oninput="hitungOtomatis()"></td>
                    <td class="text-end fw-bold subtotal pe-3">0</td>
                </tr>`;
            tbody.insertAdjacentHTML('beforeend', newRow);
        }
    </script>
</body>

</html>