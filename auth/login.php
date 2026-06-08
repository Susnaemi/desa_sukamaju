<?php
session_start();
include "../config/koneksi.php";

// Kalau user sudah login, langsung lempar ke dashboard masing-masing biar gak bisa akses halaman login lagi
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit;
}

$error_message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        
        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit;
    } else {
        $error_message = "Email atau password yang Anda masukkan salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Desa Sukamaju</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
            --card-glass: rgba(255, 255, 255, 0.98);
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before, body::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            z-index: 1;
        }
        body::before { top: -80px; left: -80px; }
        body::after { bottom: -80px; right: -80px; }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            background: var(--card-glass);
            padding: 35px 30px;
        }

        .brand-logo-container {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin: 0 auto 15px auto;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .brand-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 16px;
            z-index: 5;
        }

        .form-control-modern {
            width: 100%;
            padding: 12px 16px 12px 48px;
            font-size: 14px;
            font-weight: 500;
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            color: #334155;
            transition: all 0.2s ease;
        }

        .form-control-modern:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
            outline: none;
        }

        .btn-login-modern {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 14px;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 18px rgba(29, 78, 216, 0.3);
            transition: all 0.2s ease;
        }

        .btn-login-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(29, 78, 216, 0.4);
        }

        .divider-line {
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }

        .register-hint {
            font-size: 13px;
            color: #64748b;
        }

        .register-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card login-card">
        
        <div class="text-center mb-4">
            <div class="brand-logo-container">
                <i class="bi bi-building-fill" style="font-size: 1.8rem;"></i>
            </div>
            <h4 class="brand-title m-0">DESA SUKAMAJU</h4>
            <p class="brand-subtitle m-0">Portal Pelayanan & Pengaduan Digital</p>
        </div>

        <?php if (!empty($error_message)) : ?>
            <div class="alert alert-danger p-2 rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <span style="font-size: 13px; font-weight: 500;"><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label-custom">Alamat Email</label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope input-icon-left"></i>
                    <input type="email" name="email" class="form-control-modern" placeholder="nama@email.com" required autocomplete="email">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label-custom">Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock input-icon-left"></i>
                    <input type="password" name="password" class="form-control-modern" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-login-modern w-100 text-uppercase">
                Masuk <i class="bi bi-box-arrow-in-right ms-1"></i>
            </button>
        </form>

        <div class="divider-line"></div>

        <div class="text-center register-hint">
            <p class="mb-1">Belum punya akun warga?</p>
            <a href="register.php" class="register-link">Daftar Akun Baru Disini</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>