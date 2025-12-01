<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kasir";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Memulai session di setiap halaman yang include config
session_start();
?>