<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['user']['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    $update = mysqli_query($conn, "UPDATE users SET nama='$nama', email='$email' WHERE id='$id'");
    
    if ($update) {
        $_SESSION['user']['nama'] = $nama; // Update session juga
        echo "<script>alert('Profil berhasil diupdate!'); window.location='profil.php';</script>";
    }
}
?>