<?php
require 'config.php';
if (!isset($_SESSION['login'])) { 
    header("Location: index.php"); 
    exit; 
}

// Cek apakah ada data struk di session
if (!isset($_SESSION['struk'])) {
    header("Location: transaksi.php");
    exit;
}

 $struk = $_SESSION['struk'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Struk Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
                margin: 0;
            }
            .struk-container {
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
            }
        }
        .struk-container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 20px auto;
            font-family: 'Courier New', monospace;
        }
        .struk-header {
            text-align: center;
            border-bottom: 1px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .struk-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .struk-detail {
            margin-bottom: 15px;
        }
        .struk-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .struk-footer {
            text-align: center;
            border-top: 1px dashed #333;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 12px;
        }
        .struk-total {
            border-top: 1px solid #333;
            padding-top: 5px;
            margin-top: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4 no-print">
        <div class="d-flex justify-content-between mb-3">
            <a href="transaksi.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
            </a>
            <div>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak Struk
                </button>
                <a href="dashboard.php" class="btn btn-success">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="struk-container">
        <div class="struk-header">
            <div class="struk-title">KASIR UMKM</div>
            <div>Jl. Contoh No. 123</div>
            <div>Telp: (021) 12345678</div>
        </div>
        
        <div class="struk-detail">
            <div class="struk-item">
                <div>Tanggal:</div>
                <div><?= date('d/m/Y H:i', strtotime($struk['tanggal'])) ?></div>
            </div>
            <div class="struk-item">
                <div>No. Transaksi:</div>
                <div>#<?= str_pad($struk['id'], 6, '0', STR_PAD_LEFT) ?></div>
            </div>
            <div class="struk-item">
                <div>Kasir:</div>
                <div><?= $struk['kasir'] ?></div>
            </div>
            <div class="struk-item">
                <div>Pelanggan:</div>
                <div><?= $struk['pelanggan'] ?></div>
            </div>
        </div>
        
        <div class="struk-items">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <td style="width: 50%;">Item</td>
                        <td style="width: 15%; text-align: right;">Qty</td>
                        <td style="width: 35%; text-align: right;">Harga</td>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($struk['detail'] as $item): ?>
                    <tr>
                        <td><?= $item['nama'] ?></td>
                        <td style="text-align: right;"><?= $item['qty'] ?></td>
                        <td style="text-align: right;">Rp <?= number_format($item['subtotal']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="struk-total">
            <div class="struk-item">
                <div>Total:</div>
                <div>Rp <?= number_format($struk['total_harga']) ?></div>
            </div>
            <div class="struk-item">
                <div>Bayar:</div>
                <div>Rp <?= number_format($struk['bayar']) ?></div>
            </div>
            <div class="struk-item">
                <div>Kembalian:</div>
                <div>Rp <?= number_format($struk['kembalian']) ?></div>
            </div>
        </div>
        
        <div class="struk-footer">
            <div>Terima kasih atas kunjungan Anda</div>
            <div>Barang yang sudah dibeli tidak dapat dikembalikan</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>