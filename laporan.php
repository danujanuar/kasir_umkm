<?php
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

// Filter tanggal
 $tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : date('Y-m-01');
 $tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-d');

// Query untuk mendapatkan data penjualan
 $query = "SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga, pel.NamaPelanggan, u.Username 
          FROM penjualan p
          JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
          JOIN users u ON p.UserID = u.UserID
          WHERE p.TanggalPenjualan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
          ORDER BY p.PenjualanID DESC";

 $result = mysqli_query($conn, $query);

// Hitung total pendapatan
 $total_pendapatan = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $total_pendapatan += $row['TotalHarga'];
}
// Reset pointer result
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .table th {
            background-color: #f8f9fa;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h3>Laporan Transaksi</h3>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </div>

        <!-- Filter Tanggal -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label>Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" class="form-control" value="<?= $tanggal_awal ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Transaksi</h5>
                        <h3><?= mysqli_num_rows($result) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Pendapatan</h5>
                        <h3>Rp <?= number_format($total_pendapatan) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Rata-rata Transaksi</h5>
                        <h3>Rp <?= number_format(mysqli_num_rows($result) > 0 ? $total_pendapatan / mysqli_num_rows($result) : 0) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>#<?= str_pad($row['PenjualanID'], 6, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['TanggalPenjualan'])) ?></td>
                                    <td><?= $row['NamaPelanggan'] ?></td>
                                    <td><?= $row['Username'] ?></td>
                                    <td>Rp <?= number_format($row['TotalHarga']) ?></td>
                                    <td>
                                        <a href="detail_transaksi.php?id=<?= $row['PenjualanID'] ?>" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data transaksi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="4" class="text-end">Total:</td>
                                <td>Rp <?= number_format($total_pendapatan) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>