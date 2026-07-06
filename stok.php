<?php
require 'koneksi.php';

// === PROSES HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM stok_baju WHERE id='$id'");
    echo "<script>window.location='stok.php';</script>";
}

// === PROSES SIMPAN DATA ===
if (isset($_POST['simpan_stok'])) {
    $warna = $_POST['warna'];
    $size = $_POST['size'];
    $lengan = $_POST['lengan'];
    $model = $_POST['model'];
    $qty = $_POST['qty'];

    mysqli_query($conn, "INSERT INTO stok_baju (kode_warna, size, lengan, model, qty) VALUES ('$warna', '$size', '$lengan', '$model', '$qty')");
    echo "<script>window.location='stok.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Stok Baju | MindInsight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-stok {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #1a3a6a;
        }

        .table thead {
            background-color: #1a3a6a;
            color: #fff;
        }

        .btn-blue {
            background-color: #1a3a6a;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="index.php" class="btn btn-outline-secondary me-3"><i class="fas fa-arrow-left"></i> Kembali</a>
                <h3 class="fw-bold text-secondary d-inline-block">Manajemen Stok Baju Polos</h3>
            </div>
            <button class="btn btn-blue" data-bs-toggle="modal" data-bs-target="#modalStok">
                <i class="fas fa-plus me-2"></i>Tambah Stok
            </button>
        </div>

        <div class="card card-stok p-4">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Warna Baju</th>
                        <th>Size</th>
                        <th>Tipe Lengan</th>
                        <th>Model</th>
                        <th>Qty (Pcs)</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM stok_baju ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td class="fw-bold"><?= $row['kode_warna'] ?></td>
                            <td><?= $row['size'] ?></td>
                            <td><?= $row['lengan'] ?></td>
                            <td><?= $row['model'] ?></td>
                            <td class="fw-bold text-primary"><?= $row['qty'] ?></td>
                            <td class="text-center">
                                <a href="stok.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin hapus stok ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalStok" tabindex="-1">
        <div class="modal-dialog">
            <form action="" method="POST">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-secondary">Input Data Baju Polos</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Warna Baju</label>
                            <input type="text" name="warna" class="form-control" placeholder="Contoh: Hitam Solid"
                                required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Size</label>
                                <select name="size" class="form-select" required>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="XXL (Jumbo)">XXL (Jumbo)</option>
                                    <option value="3XL (Jumbo)">3XL (Jumbo)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Tipe Lengan</label>
                                <select name="lengan" class="form-select" required>
                                    <option value="Pendek">Pendek</option>
                                    <option value="Panjang">Panjang</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Model</label>
                            <select name="model" class="form-select" required>
                                <option value="O-Neck (Oblong)">O-Neck (Oblong)</option>
                                <option value="V-Neck">V-Neck</option>
                                <option value="Polo (Kerah)">Polo (Kerah)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Quantity (Pcs)</label>
                            <input type="number" name="qty" class="form-control" placeholder="Jumlah barang masuk"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="simpan_stok" class="btn btn-blue">Simpan Stok</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>