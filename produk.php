<?php
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

// Tambah Produk
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$nama', '$harga', '$stok')");
    header("Location: produk.php");
}

// Hapus Produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE ProdukID='$id'");
    header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h3>Manajemen Produk</h3>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Produk" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="harga" class="form-control" placeholder="Harga" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="stok" class="form-control" placeholder="Stok Awal" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="simpan" class="btn btn-primary w-100">Tambah</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY ProdukID DESC");
                        while ($row = mysqli_fetch_assoc($query)) {
                            echo "<tr>
                                <td>{$row['ProdukID']}</td>
                                <td>{$row['NamaProduk']}</td>
                                <td>Rp " . number_format($row['Harga']) . "</td>
                                <td>
                                    <span class='badge " . ($row['Stok'] < 10 ? 'bg-danger' : 'bg-success') . "'>{$row['Stok']}</span>
                                </td>
                                <td>
                                    <a href='produk.php?hapus={$row['ProdukID']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Hapus produk ini?\")'>Hapus</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>