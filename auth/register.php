<?php
session_start();
include "../config/koneksi.php";

// Kalau sudah login, tidak boleh akses halaman register
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit;
}

$success_message = "";
$error_message = "";

if (isset($_POST['daftar'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    // Hash password demi keamanan
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Sesuai hasil diagnosis: role untuk warga di database kamu adalah 'user'
    $role = 'user'; 

    // Cek dulu apakah NIK atau Email sudah pernah terdaftar
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE nik='$nik' OR email='$email'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error_message = "NIK atau Email sudah terdaftar di sistem!";
    } else {
        // Insert data ke tabel users
        $query = "INSERT INTO users (nik, nama, email, password, role, alamat) 
                  VALUES ('$nik', '$nama', '$email', '$password', '$role', '$alamat')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Pendaftaran berhasil! Silakan <a href='login.php' class='alert-link'>Login di sini</a>.";
        } else {
            $error_message = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Warga - Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, sans-serif;
            padding: 40px 0;
        }
        .register-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .btn-register {
            background: linear-gradient(135deg, #198754 0%, #157347 100%);
            border: none;
            transition: all 0.3s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="card register-card p-4 bg-white">
                <div class="card-body">
                    
                    <div class="text-center mb-4">
                        <div class="bg-success text-white d-inline-block p-3 rounded-circle mb-3 shadow-sm">
                            <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark m-0">REGISTRASI WARGA</h4>
                        <p class="text-muted small">Lengkapi data untuk menikmati layanan digital desa</p>
                    </div>

                    <?php if (!empty($error_message)) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success_message)) : ?>
                        <div class="alert alert-success fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nomor Induk Kependudukan (NIK)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="nik" class="form-control" placeholder="Contoh: 5202xxxxxxxxxxxx" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="warga@email.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Alamat Rumah</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Nama dusun, RT/RW..." required></textarea>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>

                        <button type="submit" name="daftar" class="btn btn-success w-100 btn-register py-2 fw-bold text-uppercase mb-3">
                            Daftar Akun <i class="bi bi-person-plus ms-1"></i>
                        </button>
                    </form>

                    <hr class="text-secondary my-4">

                    <div class="text-center">
                        <p class="text-muted small mb-0">Sudah punya akun?</p>
                        <a href="login.php" class="text-success fw-bold text-decoration-none small">Masuk Aplikasi Di Sini</a>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>