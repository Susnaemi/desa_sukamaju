<?php
session_start();
include '../config/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['user'])) { header("Location: ../auth/login.php"); exit; }

$id = $_SESSION['user']['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .avatar-box { width: 120px; height: 120px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin-bottom: 20px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content" style="margin-left: 280px; padding: 40px;">
        <div class="profile-card">
            <h4 class="fw-bold mb-4">Profil Administrator</h4>
            <div class="avatar-box mx-auto"><i class="bi bi-person-circle text-primary"></i></div>
            <form action="proses_profil.php" method="POST">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>">
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>