<?php
require 'config.php';

// Password yang diinginkan
$password_baru = "admin123";
// Enkripsi password
$password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

// Update user 'admin'
$username = "admin";
$query = "UPDATE users SET Password = '$password_hash' WHERE Username = '$username'";

if (mysqli_query($conn, $query)) {
    echo "<h1>BERHASIL!</h1>";
    echo "Password untuk user <b>$username</b> berhasil direset menjadi: <b>$password_baru</b><br>";
    echo "<a href='index.php'>Klik disini untuk Login</a>";
} else {
    echo "Gagal update: " . mysqli_error($conn);
}
?>