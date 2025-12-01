<?php
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

// Ambil ID transaksi dari URL
 $id = isset($_GET['id']) ? $_GET['id'] : 0;

// Query untuk mendapatkan data penjualan
 $query = "SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga, pel.NamaPelanggan, u.Username 
          FROM penjualan p
          JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
          JOIN users u ON p.UserID = u.UserID
          WHERE p.PenjualanID = $id";

 $result = mysqli_query($conn, $query);
 $transaksi = mysqli_fetch_assoc($result);

// Jika transaksi tidak ditemukan
if (!$transaksi) {
    header("Location: laporan.php");
    exit;
}

// Query untuk mendapatkan detail penjualan
 $query_detail = "SELECT dp.JumlahProduk, dp.Subtotal, pr.NamaProduk, pr.Harga
                FROM detailpenjualan dp
                JOIN produk pr ON dp.ProdukID = pr.ProdukID
                WHERE dp.PenjualanID = $id";

 $result_detail = mysqli_query($conn, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h3>Detail Transaksi #<?= str_pad($transaksi['PenjualanID'], 6, '0', STR_PAD_LEFT) ?></h3>
            <div>
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="dashboard.php" class="btn btn-success">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        Informasi Transaksi
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%">Tanggal</td>
                                <td>: <?= date('d/m/Y H:i', strtotime($transaksi['TanggalPenjualan'])) ?></td>
                            </tr>
                            <tr>
                                <td>No. Transaksi</td>
                                <td>: #<?= str_pad($transaksi['PenjualanID'], 6, '0', STR_PAD_LEFT) ?></td>
                            </tr>
                            <tr>
                                <td>Pelanggan</td>
                                <td>: <?= $transaksi['NamaPelanggan'] ?></td>
                            </tr>
                            <tr>
                                <td>Kasir</td>
                                <td>: <?= $transaksi['Username'] ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        Ringkasan Pembayaran
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="50%">Total Belanja</td>
                                <td class="text-end">: Rp <?= number_format($transaksi['TotalHarga']) ?></td>
                            </tr>
                            <tr>
                                <td>PPN (10%)</td>
                                <td class="text-end">: Rp <?= number_format($transaksi['TotalHarga'] * 0.1) ?></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Total Pembayaran</strong></td>
                                <td class="text-end"><strong>: Rp <?= number_format($transaksi['TotalHarga'] * 1.1) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                Detail Produk
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($item = mysqli_fetch_assoc($result_detail)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $item['NamaProduk'] ?></td>
                                <td>Rp <?= number_format($item['Harga']) ?></td>
                                <td><?= $item['JumlahProduk'] ?></td>
                                <td>Rp <?= number_format($item['Subtotal']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>