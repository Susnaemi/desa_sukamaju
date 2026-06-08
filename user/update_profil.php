<?php
session_start();
include '../config/koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];

mysqli_query($conn,"
UPDATE users SET
nama='$nama',
email='$email',
alamat='$alamat',
jenis_kelamin='$jenis_kelamin'
WHERE id='$id'
");

$_SESSION['user']['nama'] = $nama;
$_SESSION['user']['email'] = $email;

$_SESSION['success'] = "Profil berhasil diperbarui.";

header("Location: profil.php");
exit;