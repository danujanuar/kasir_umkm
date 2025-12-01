<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    $total_harga = $_POST['total_harga'];
    $bayar = $_POST['bayar'];
    $pelanggan_id = $_POST['pelanggan_id'];
    $kembalian = $bayar - $total_harga;
    $tanggal = date('Y-m-d H:i:s');
    
    // Ambil data pelanggan
    $pelanggan_query = mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID = '$pelanggan_id'");
    $pelanggan = mysqli_fetch_assoc($pelanggan_query);

    // Ambil data user (kasir)
    $user_query = mysqli_query($conn, "SELECT * FROM users WHERE Username = '".$_SESSION['username']."'");
    $user = mysqli_fetch_assoc($user_query);

    // 1. Simpan ke Tabel Penjualan
    $query_penjualan = "INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID, UserID) VALUES ('$tanggal', '$total_harga', '$pelanggan_id', '".$user['UserID']."')";
    
    if (mysqli_query($conn, $query_penjualan)) {
        // Ambil ID Penjualan yang baru dibuat
        $penjualan_id = mysqli_insert_id($conn);

        // 2. Loop Keranjang untuk Simpan Detail & Kurangi Stok
        $detail_transaksi = [];
        foreach ($_SESSION['cart'] as $item) {
            $produk_id = $item['id'];
            $qty = $item['qty'];
            $subtotal = $item['harga'] * $qty;

            // Simpan ke Detail Penjualan
            mysqli_query($conn, "INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES ('$penjualan_id', '$produk_id', '$qty', '$subtotal')");

            // Update Stok Produk (Kurangi Stok)
            mysqli_query($conn, "UPDATE produk SET Stok = Stok - $qty WHERE ProdukID = '$produk_id'");
            
            // Simpan detail untuk struk
            $detail_transaksi[] = [
                'nama' => $item['nama'],
                'harga' => $item['harga'],
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
        }

        // Simpan data struk ke session
        $_SESSION['struk'] = [
            'id' => $penjualan_id,
            'tanggal' => $tanggal,
            'pelanggan' => $pelanggan['NamaPelanggan'],
            'total_harga' => $total_harga,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'detail' => $detail_transaksi,
            'kasir' => $_SESSION['username']
        ];

        // Kosongkan Keranjang
        $_SESSION['cart'] = [];

        // Redirect ke halaman struk
        header("Location: struk.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: transaksi.php");
}
?>