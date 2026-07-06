<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data PO | xvector</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border-top: 4px solid #6c757d;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border-color: #ced4da;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
        }

        .btn-grey {
            background-color: #4b5563;
            color: white;
            border: none;
        }

        .btn-grey:hover {
            background-color: #374151;
            color: white;
        }

        .size-row {
            background-color: #f1f3f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-secondary fw-bold">Form Input Data PO</h3>
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali ke
                Dashboard</a>
        </div>

        <div class="card card-custom p-4">
            <form action="proses_simpan_po.php" method="POST" enctype="multipart/form-data">

                <h5 class="mb-3 text-muted border-bottom pb-2">Informasi Pesanan</h5>
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Customer</label>
                        <input type="text" class="form-control" name="nama_customer" required
                            placeholder="Contoh: PT. Maju Jaya">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tgl_masuk" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Dateline (Tenggat Waktu)</label>
                        <input type="date" class="form-control" name="dateline" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama / Judul Model Baju</label>
                        <input type="text" class="form-control" name="model" required
                            placeholder="Contoh: Kaos Reuni Angkatan">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Keterangan Model</label>
                        <select class="form-select" name="keterangan_model" required>
                            <option value="Baju Standar">Baju Standar</option>
                            <option value="Tunik">Tunik</option>
                            <option value="Minidres">Minidres</option>
                            <option value="Longtunik">Longtunik</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Warna Baju</label>
                        <input type="text" class="form-control" name="warna_baju" required
                            placeholder="Contoh: Jet Black (JB)">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bahan</label>
                        <input type="text" class="form-control" name="bahan" required
                            placeholder="Contoh: Cotton Combed 30s">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sablon</label>
                        <input type="text" class="form-control" name="sablon" required placeholder="Contoh: Plastisol">
                    </div>
                </div>

                <h5 class="mt-4 mb-3 text-muted border-bottom pb-2">Detail Ukuran & Lengan</h5>
                <div id="size-container">
                    <div class="row size-row align-items-end">
                        <div class="col-md-3">
                            <label class="form-label text-muted small">Kategori</label>
                            <select class="form-select" name="kategori_size[]">
                                <option value="Dewasa">Dewasa</option>
                                <option value="Anak">Anak</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">Size</label>
                            <input type="text" class="form-control" name="size[]" placeholder="S/M/L/XL" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small">Lengan</label>
                            <select class="form-select" name="lengan[]">
                                <option value="Pendek">Pendek</option>
                                <option value="Panjang">Panjang</option>
                                <option value="3/4">3/4</option>
                                <option value="7/8">7/8</option>
                                <option value="Custom">Custom</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">Qty</label>
                            <input type="number" class="form-control" name="qty[]" placeholder="Jml" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger w-100" disabled><i
                                    class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="addSizeRow()">
                    <i class="fas fa-plus"></i> Tambah Ukuran Lain
                </button>

                <h5 class="mt-5 mb-3 text-muted border-bottom pb-2">Lampiran & Catatan</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Sablon / Desain (Opsional)</label>
                        <input type="file" class="form-control" name="gambar_sablon" accept="image/*">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Awal</label>
                        <select class="form-select" name="status_order">
                            <option value="Masuk">Masuk (Baru)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Catatan Custom dari Customer</label>
                        <textarea class="form-control" name="catatan" rows="3"
                            placeholder="Tulis catatan khusus di sini..."></textarea>
                    </div>
                </div>

                <div class="text-end border-top pt-4">
                    <button type="reset" class="btn btn-light me-2">Reset Form</button>
                    <button type="submit" class="btn btn-grey px-5 fw-bold"><i class="fas fa-save me-2"></i> Simpan Data
                        PO</button>
                </div>
            </form>
        </div>
    </div>

    <?php
    require 'koneksi.php';

    // PROSES UPDATE (Edit)
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $nama = mysqli_real_escape_string($conn, $_POST['nama_customer']);
        $model = mysqli_real_escape_string($conn, $_POST['model']);
        $bahan = mysqli_real_escape_string($conn, $_POST['bahan']);
        $sablon = mysqli_real_escape_string($conn, $_POST['sablon']);

        mysqli_query($conn, "UPDATE order_po SET 
                        nama_customer='$nama', 
                        model='$model', 
                        bahan='$bahan', 
                        sablon='$sablon' 
                        WHERE id='$id'");
        echo "<script>alert('Data Diupdate'); window.location='po.php';</script>";
    }
    ?>

    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Riwayat PO</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Model</th>
                        <th>Bahan</th>
                        <th>Sablon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM order_po ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <form action="" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <td><input type="text" name="nama_customer" value="<?= $row['nama_customer'] ?>"
                                        class="form-control form-control-sm"></td>
                                <td><input type="text" name="model" value="<?= $row['model'] ?>"
                                        class="form-control form-control-sm"></td>
                                <td><input type="text" name="bahan" value="<?= $row['bahan'] ?>"
                                        class="form-control form-control-sm"></td>
                                <td><input type="text" name="sablon" value="<?= $row['sablon'] ?>"
                                        class="form-control form-control-sm"></td>
                                <td>
                                    <button type="submit" name="update" class="btn btn-warning btn-sm">Edit</button>
                                </td>
                            </form>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function addSizeRow() {
            const container = document.getElementById('size-container');
            const row = document.createElement('div');
            row.className = 'row size-row align-items-end';
            row.innerHTML = `
            <div class="col-md-3">
                <select class="form-select" name="kategori_size[]">
                    <option value="Dewasa">Dewasa</option>
                    <option value="Anak">Anak</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="size[]" placeholder="S/M/L/XL" required>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="lengan[]">
                    <option value="Pendek">Pendek</option>
                    <option value="Panjang">Panjang</option>
                    <option value="3/4">3/4</option>
                    <option value="7/8">7/8</option>
                    <option value="Custom">Custom</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" name="qty[]" placeholder="Jml" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100" onclick="this.parentElement.parentElement.remove()"><i class="fas fa-trash"></i> Hapus</button>
            </div>
        `;
            container.appendChild(row);
        }
    </script>

</body>

</html>