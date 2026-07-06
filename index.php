<?php
session_start();
require 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | X-VECTOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar Styling */
        .sidebar {
            height: 100vh;
            background-color: #343a40;
            color: #fff;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            width: 16.666667%;
        }

        .sidebar a {
            color: #ced4da;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: white;
        }

        .menu-utama {
            flex-grow: 1;
        }

        /* Main Content */
        .main-content {
            margin-left: 16.666667%;
            padding: 25px;
        }

        .card-stat {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="sidebar">
                <h4 class="text-center mb-4 border-bottom pb-2 fw-bold">X-VECTOR</h4>
                <div class="menu-utama">
                    <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="po.php"><i class="fas fa-plus-circle me-2"></i> Input Data PO</a>
                    <a href="produksi.php"><i class="fas fa-cut me-2"></i> Proses Orderan</a>
                    <a href="invoice.php"><i class="fas fa-file-invoice me-2"></i> Buat Invoice</a>
                    <a href="tagihan.php"><i class="fas fa-file-invoice-dollar me-2"></i> Catatan Tagihan</a>
                    <a href="keuangan.php"><i class="fas fa-wallet me-2"></i> Laporan Keuangan</a>
                    <a href="stok.php"><i class="fas fa-boxes me-2"></i> Stok Baju</a>
                    <a href="kasir.php"><i class="fas fa-cash-register me-2"></i> Kasir</a>
                </div>
                <a href="logout.php" onclick="return confirm('Yakin nih ingin logout?');"
                    class="text-danger mt-auto mb-3">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>

            <div class="main-content">
                <h3 class="text-secondary fw-bold mb-4">Dashboard Overview</h3>

                <div class="row mb-4">
                    <?php
                    $q_masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM order_po WHERE status_order = 'Masuk'"));
                    $q_selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM order_po WHERE status_order = 'Selesai'"));
                    $q_batal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM order_po WHERE status_order = 'Batal'"));
                    $q_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(qty) as total FROM stok_baju"));
                    $total_stok = $q_stok['total'] ? $q_stok['total'] : 0;
                    ?>
                    <div class="col-md-3">
                        <div class="card card-stat bg-white p-3 border-start border-4 border-info">
                            <h6>Order Masuk</h6>
                            <h3><?= $q_masuk['total']; ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat bg-white p-3 border-start border-4 border-success">
                            <h6>Order Selesai</h6>
                            <h3><?= $q_selesai['total']; ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat bg-white p-3 border-start border-4 border-danger">
                            <h6>Order Batal</h6>
                            <h3><?= $q_batal['total']; ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat bg-white p-3 border-start border-4 border-warning">
                            <h6>Stok Baju</h6>
                            <h3><?= $total_stok; ?> Pcs</h3>
                        </div>
                    </div>
                </div>

                <div class="card card-stat p-3">
                    <h5>Grafik Status Orderan</h5>
                    <canvas id="myChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Masuk', 'Selesai', 'Batal'],
                datasets: [{
                    label: 'Jumlah Order',
                    data: [<?= $q_masuk['total'] ?>, <?= $q_selesai['total'] ?>, <?= $q_batal['total'] ?>],
                    backgroundColor: ['#0dcaf0', '#198754', '#dc3545']
                }]
            }
        });
    </script>
</body>

</html>