<?php
session_start();
include '../config/koneksi.php';

$id = $_POST['id'];
$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi'];

$data = mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'");

$user = mysqli_fetch_assoc($data);

if (!password_verify($password_lama, $user['password'])) {

    $_SESSION['error'] =
    "Password lama salah!";

    header("Location: ganti_password.php");
    exit;
}

if ($password_baru != $konfirmasi) {

    $_SESSION['error'] =
    "Konfirmasi password tidak cocok!";

    header("Location: ganti_password.php");
    exit;
}

$password_hash =
password_hash($password_baru, PASSWORD_DEFAULT);

mysqli_query($conn,
"UPDATE users
SET password='$password_hash'
WHERE id='$id'");

$_SESSION['success'] =
"Password berhasil diganti.";

header("Location: ganti_password.php");
exit;