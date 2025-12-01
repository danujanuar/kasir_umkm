<?php
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">KASIR UMKM</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">Halo, <?= $_SESSION['username']; ?></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row g-4">
            <!-- Menu Transaksi -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-cart-check-fill text-success display-1"></i>
                        <h4 class="mt-3">Transaksi Kasir</h4>
                        <p class="text-muted">Proses penjualan barang</p>
                        <a href="transaksi.php" class="btn btn-success w-100 stretched-link">Buka Kasir</a>
                    </div>
                </div>
            </div>
            
            <!-- Menu Produk -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-box-seam-fill text-warning display-1"></i>
                        <h4 class="mt-3">Data Produk</h4>
                        <p class="text-muted">Kelola stok dan harga</p>
                        <a href="produk.php" class="btn btn-warning w-100 stretched-link text-white">Kelola Produk</a>
                    </div>
                </div>
            </div>
<!-- Menu Laporan -->
<div class="col-md-4">
    <div class="card h-100 border-0 shadow-sm">
        <div class="card-body text-center p-5">
            <i class="bi bi-bar-chart-line-fill text-info display-1"></i>
            <h4 class="mt-3">Laporan</h4>
            <p class="text-muted">Lihat riwayat penjualan</p>
            <a href="laporan.php" class="btn btn-info w-100 stretched-link text-white">Lihat Laporan</a>
        </div>
    </div>
</div>
</div>
</body>
</html>