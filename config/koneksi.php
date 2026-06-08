<?php
// Pengaturan Database
$host = "localhost";
$user = "root";     // Nanti ganti ini dengan user database dari hosting
$pass = "";         // Nanti ganti ini dengan password database dari hosting
$db   = "desa_sukamaju";

// Koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>