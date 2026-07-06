<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}
require 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Orderan | X-Vector</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

        .table th {
            background-color: #f1f3f5;
            color: #495057;
            font-weight: 600;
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

        .badge-proses {
            background-color: #ffc107;
            color: #000;
        }

        .badge-selesai {
            background-color: #198754;
            color: #fff;
        }

        .badge-batal {
            background-color: #dc3545;
            color: #fff;
        }

        .badge-masuk {
            background-color: #0dcaf0;
            color: #000;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-secondary fw-bold">Tracking Proses Orderan</h3>
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali ke
                Dashboard</a>
        </div>

        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between mb-3">
                <h5 class="text-muted">Daftar Produksi X-Vector</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead>
                        <tr>
                            <th>No PO</th>
                            <th>Customer</th>
                            <th>Model & Warna</th>
                            <th>Sablon</th>
                            <th>Dateline</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Memanggil data dari database urut dari yang paling baru
                        $query = mysqli_query($conn, "SELECT * FROM order_po ORDER BY id DESC");

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                // Menentukan warna label (badge)
                                $badge_class = "badge-masuk";
                                if ($row['status_order'] == 'Proses')
                                    $badge_class = "badge-proses";
                                elseif ($row['status_order'] == 'Selesai')
                                    $badge_class = "badge-selesai";
                                elseif ($row['status_order'] == 'Batal')
                                    $badge_class = "badge-batal";

                                $no_po_format = str_pad($row['id'], 3, "0", STR_PAD_LEFT);
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted">#PO-<?php echo $no_po_format; ?></td>
                                    <td><?php echo $row['nama_customer']; ?></td>
                                    <td><?php echo $row['model']; ?> (<?php echo $row['warna_baju']; ?>)</td>
                                    <td><?php echo $row['sablon']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['dateline'])); ?></td>
                                    <td><span
                                            class="badge <?php echo $badge_class; ?> px-3 py-2 rounded-pill"><?php echo $row['status_order']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <!-- Tombol Update berdasarkan ID masing-masing baris -->
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                            data-bs-target="#modalUpdate<?php echo $row['id']; ?>">
                                            <i class="fas fa-edit"></i> Update
                                        </button>
                                    </td>
                                </tr>

                                <!-- ============================================== -->
                                <!-- MODAL POP-UP UNTUK BARIS INI SAJA -->
                                <!-- ============================================== -->
                                <div class="modal fade" id="modalUpdate<?php echo $row['id']; ?>" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title text-secondary fw-bold">Update Proses
                                                    (PO-<?php echo $no_po_format; ?>)</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <form action="proses_update_produksi.php" method="POST">
                                                    <!-- ID Tersembunyi untuk dikirim ke PHP -->
                                                    <input type="hidden" name="po_id" value="<?php echo $row['id']; ?>">

                                                    <div class="row mb-4 bg-light p-3 rounded">
                                                        <div class="col-md-6">
                                                            <p class="mb-1 small text-muted">Customer</p>
                                                            <h6 class="fw-bold"><?php echo $row['nama_customer']; ?></h6>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p class="mb-1 small text-muted">Model & Sablon</p>
                                                            <h6 class="fw-bold"><?php echo $row['model']; ?> -
                                                                <?php echo $row['sablon']; ?>
                                                            </h6>
                                                        </div>
                                                    </div>

                                                    <h6 class="text-muted border-bottom pb-2 mb-3">Update Tanggal Produksi</h6>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold">Tanggal Datang Bahan</label>
                                                            <input type="date" class="form-control" name="tgl_datang_bahan"
                                                                value="<?php echo $row['tgl_datang_bahan']; ?>">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold">Tanggal Potong Bahan</label>
                                                            <input type="date" class="form-control" name="tgl_potong"
                                                                value="<?php echo $row['tgl_potong']; ?>">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold">Tanggal Jahit</label>
                                                            <input type="date" class="form-control" name="tgl_jahit"
                                                                value="<?php echo $row['tgl_jahit']; ?>">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold text-success">Tanggal
                                                                Selesai</label>
                                                            <input type="date" class="form-control border-success"
                                                                name="tgl_selesai" value="<?php echo $row['tgl_selesai']; ?>">
                                                        </div>
                                                    </div>

                                                    <h6 class="text-muted border-bottom pb-2 mb-3 mt-4">Ubah Status Orderan</h6>
                                                    <div class="mb-3">
                                                        <select class="form-select form-select-lg" name="status_order">
                                                            <option value="Masuk" <?php if ($row['status_order'] == 'Masuk')
                                                                echo 'selected'; ?>>Masuk (Baru)</option>
                                                            <option value="Proses" <?php if ($row['status_order'] == 'Proses')
                                                                echo 'selected'; ?>>Sedang Diproses</option>
                                                            <option value="Selesai" <?php if ($row['status_order'] == 'Selesai')
                                                                echo 'selected'; ?>>Selesai Produksi</option>
                                                            <option value="Batal" <?php if ($row['status_order'] == 'Batal')
                                                                echo 'selected'; ?>>Dibatalkan</option>
                                                        </select>
                                                    </div>

                                                    <div class="text-end mt-4 pt-3 border-top">
                                                        <button type="button" class="btn btn-light me-2"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-grey px-4"><i
                                                                class="fas fa-save me-2"></i>Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            } // Akhir dari While
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data orderan masuk.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>