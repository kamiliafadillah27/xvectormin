<?php
require 'koneksi.php';

// === PROSES HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM keuangan WHERE id='$id'");
    echo "<script>window.location='keuangan.php';</script>";
}

// === PROSES SIMPAN / EDIT DATA ===
if (isset($_POST['simpan_keuangan'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $keterangan = $_POST['keterangan'];
    $nominal = str_replace('.', '', $_POST['nominal']); // Hapus titik format rupiah

    if (empty($id)) {
        // Jika ID kosong, berarti Tambah Baru
        mysqli_query($conn, "INSERT INTO keuangan (tanggal, jenis, keterangan, nominal) VALUES ('$tanggal', '$jenis', '$keterangan', '$nominal')");
    } else {
        // Jika ID ada, berarti Edit
        mysqli_query($conn, "UPDATE keuangan SET tanggal='$tanggal', jenis='$jenis', keterangan='$keterangan', nominal='$nominal' WHERE id='$id'");
    }
    echo "<script>window.location='keuangan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan | MindInsight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-invoice {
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
        <!-- Header dengan Tombol Kembali -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="index.php" class="btn btn-outline-secondary me-3"><i class="fas fa-arrow-left"></i> Kembali</a>
                <h3 class="fw-bold text-secondary d-inline-block">Laporan Keuangan</h3>
            </div>
            <button class="btn btn-blue" data-bs-toggle="modal" data-bs-target="#modalKas">
                <i class="fas fa-plus me-2"></i>Tambah Transaksi
            </button>
        </div>

        <!-- Tabel Data -->
        <div class="card card-invoice p-4">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM keuangan ORDER BY tanggal DESC");
                    while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= $row['keterangan'] ?></td>
                            <td><span
                                    class="badge <?= $row['jenis'] == 'Masuk' ? 'bg-success' : 'bg-danger' ?>"><?= $row['jenis'] ?></span>
                            </td>
                            <td class="fw-bold">Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="editData(<?= $row['id'] ?>, '<?= $row['tanggal'] ?>', '<?= $row['jenis'] ?>', '<?= $row['keterangan'] ?>', '<?= $row['nominal'] ?>')"><i
                                        class="fas fa-edit"></i></button>
                                <!-- Link hapus diarahkan ke file ini sendiri dengan parameter ?hapus= -->
                                <a href="keuangan.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin hapus data ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah/Edit -->
    <div class="modal fade" id="modalKas" tabindex="-1">
        <div class="modal-dialog">
            <!-- Action dikosongkan agar memproses di halaman yang sama -->
            <form action="" method="POST">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-secondary">Form Transaksi</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" id="edit_tgl" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jenis</label>
                            <select name="jenis" id="edit_jenis" class="form-select">
                                <option value="Masuk">Masuk</option>
                                <option value="Keluar">Keluar</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Keterangan</label>
                            <textarea name="keterangan" id="edit_ket" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Nominal (Rp)</label>
                            <input type="text" name="nominal" id="edit_nom" class="form-control" required
                                onkeyup="formatRupiah(this)">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Name wajib diisi sesuai dengan $_POST di bagian atas file -->
                        <button type="submit" name="simpan_keuangan" class="btn btn-blue">Simpan Transaksi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function formatRupiah(input) {
            let val = input.value.replace(/[^0-9]/g, '');
            input.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        function editData(id, tgl, jenis, ket, nom) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_tgl').value = tgl;
            document.getElementById('edit_jenis').value = jenis;
            document.getElementById('edit_ket').value = ket;
            document.getElementById('edit_nom').value = nom.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            new bootstrap.Modal(document.getElementById('modalKas')).show();
        }
    </script>
</body>

</html>