<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ganti Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f7fb;">

<div class="container mt-5">

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">

            <h3 class="mb-4">
                🔒 Ganti Password
            </h3>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success']; ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= $_SESSION['error']; ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="proses_password.php" method="POST">

                <input type="hidden"
                       name="id"
                       value="<?= $user['id']; ?>">

                <div class="mb-3">
                    <label>Password Lama</label>

                    <input type="password"
                           name="password_lama"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Password Baru</label>

                    <input type="password"
                           name="password_baru"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Konfirmasi Password Baru</label>

                    <input type="password"
                           name="konfirmasi"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-success">
                    Simpan Password
                </button>

                <a href="profil.php"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>