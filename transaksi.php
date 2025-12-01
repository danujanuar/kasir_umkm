<?php
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

// Inisialisasi Keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Logic Tambah ke Keranjang
if (isset($_POST['add_to_cart'])) {
    $produkID = $_POST['produk_id'];
    $qty = $_POST['qty'];
    
    // Ambil data produk dari DB untuk validasi stok
    $sql = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID = '$produkID'");
    $p = mysqli_fetch_assoc($sql);

    if ($qty > $p['Stok']) {
        echo "<script>alert('Stok tidak mencukupi!');</script>";
    } else {
        // Cek jika produk sudah ada di cart
        $found = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $produkID) {
                $_SESSION['cart'][$key]['qty'] += $qty;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $p['ProdukID'],
                'nama' => $p['NamaProduk'],
                'harga' => $p['Harga'],
                'qty' => $qty
            ];
        }
    }
}

// Logic Reset Keranjang
if (isset($_GET['reset'])) {
    $_SESSION['cart'] = [];
    header("Location: transaksi.php");
}

// Ambil Daftar Produk untuk Dropdown
$produk_list = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <a href="dashboard.php" class="btn btn-outline-secondary mb-3">&laquo; Kembali</a>
        
        <div class="row">
            <!-- Bagian Kiri: Input Produk -->
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">Pilih Produk</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Nama Produk</label>
                                <select name="produk_id" class="form-select" required>
                                    <option value="">-- Pilih Produk --</option>
                                    <?php while($row = mysqli_fetch_assoc($produk_list)): ?>
                                        <option value="<?= $row['ProdukID'] ?>">
                                            <?= $row['NamaProduk'] ?> - Rp <?= number_format($row['Harga']) ?> (Stok: <?= $row['Stok'] ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Jumlah</label>
                                <input type="number" name="qty" class="form-control" min="1" value="1" required>
                            </div>
                            <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Keranjang & Checkout -->
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <span>Keranjang Belanja</span>
                        <a href="transaksi.php?reset=true" class="btn btn-sm btn-danger">Reset</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_belanja = 0;
                                if(!empty($_SESSION['cart'])):
                                    foreach($_SESSION['cart'] as $item): 
                                        $subtotal = $item['harga'] * $item['qty'];
                                        $total_belanja += $subtotal;
                                ?>
                                <tr>
                                    <td><?= $item['nama'] ?></td>
                                    <td>Rp <?= number_format($item['harga']) ?></td>
                                    <td><?= $item['qty'] ?></td>
                                    <td>Rp <?= number_format($subtotal) ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="4" class="text-center">Keranjang kosong</td></tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end">Total:</td>
                                    <td>Rp <?= number_format($total_belanja) ?></td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Form Checkout -->
                        <?php if(!empty($_SESSION['cart'])): ?>
                        <form action="proses_transaksi.php" method="POST" class="mt-4">
                            <input type="hidden" name="total_harga" value="<?= $total_belanja ?>">
                            <div class="mb-3">
                                <label>Bayar (Rp)</label>
                                <input type="number" name="bayar" class="form-control" required min="<?= $total_belanja ?>">
                            </div>
                            <div class="mb-3">
                                <label>Pelanggan</label>
                                <!-- Default ke Pelanggan Umum (ID 1) -->
                                <select name="pelanggan_id" class="form-select">
                                    <?php 
                                    $plg = mysqli_query($conn, "SELECT * FROM pelanggan");
                                    while($p = mysqli_fetch_assoc($plg)){
                                        echo "<option value='".$p['PelangganID']."'>".$p['NamaPelanggan']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg">BAYAR SEKARANG</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>