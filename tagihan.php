<?php require 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Tagihan | X-VECTOR</title>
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

        .table th {
            background-color: #f1f3f5;
            color: #495057;
            font-weight: 600;
        }

        .badge-lunas {
            background-color: #198754;
            color: #fff;
        }

        .badge-nunggak {
            background-color: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-secondary fw-bold">Catatan Tagihan Customer</h3>
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali ke
                Dashboard</a>
        </div>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead>
                        <tr>
                            <th>No Faktur</th>
                            <th>Nama Customer</th>
                            <th>Tgl DP / Invoice</th>
                            <th>Total Tagihan</th>
                            <th>Telah Dibayar (DP)</th>
                            <th>Sisa Pembayaran</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM invoice ORDER BY id DESC");

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                $badge_class = ($row['status_tagihan'] == 'Lunas') ? 'badge-lunas' : 'badge-nunggak';
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?php echo $row['no_faktur']; ?></td>
                                    <td class="fw-bold"><?php echo $row['nama_customer']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($row['dp'], 0, ',', '.'); ?></td>
                                    <td class="text-danger fw-bold">Rp <?php echo number_format($row['sisa'], 0, ',', '.'); ?>
                                    </td>
                                    <td><span
                                            class="badge <?php echo $badge_class; ?> px-3 py-2 rounded-pill"><?php echo $row['status_tagihan']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status_tagihan'] == 'Nunggak') { ?>
                                            <form action="proses_update_tagihan.php" method="POST"
                                                onsubmit="return confirm('Apakah customer ini sudah melunasi sisa tagihannya?');">
                                                <input type="hidden" name="id_invoice" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-check-circle"></i> Lunasi
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <button class="btn btn-sm btn-light text-success" disabled><i class="fas fa-check"></i>
                                                Selesai</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted'>Belum ada data tagihan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>