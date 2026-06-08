<?php
// 1. Memulai session untuk mendeteksi status login
session_start();

// 2. Memanggil koneksi database
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Resmi Website Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        
        /* NAVBAR PREMIUM STYLING */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
        }
        .navbar-brand-custom {
            font-weight: 700;
            color: #1e293b;
        }

        /* HERO BANNER STYLING */
        .hero-section {
            position: relative;
            background: url('https://images.unsplash.com/photo-1508873535684-277a3cbcc4e8?q=80&w=1920&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            padding: 180px 0 140px 0;
            color: white;
            min-height: 85vh;
        }
        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.8));
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero-badge {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            color: #f59e0b;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 8px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .btn-hero-primary {
            background: #2563eb;
            color: white;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-hero-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6);
        }
        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: white;
        }

        /* LAYANAN FITUR FITUR DESA */
        .fitur-card {
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
        }
        .fitur-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        /* Tambahkan ini di bagian bawah <style> kamu */
@media (max-width: 768px) {
    .hero-section {
        min-height: 60vh !important; /* Di HP jangan terlalu tinggi */
        padding: 100px 0 60px 0 !important;
    }
    
    .display-4 {
        font-size: 1.8rem !important; /* Judul sedikit lebih kecil di HP */
    }
    
    .hero-content {
        text-align: center;
    }
    
    .d-flex.flex-wrap.gap-3 {
        justify-content: center; /* Tombol jadi ke tengah di HP */
    }
}
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom d-flex align-items-center" href="index.php">
                <i class="bi bi-building-fill text-primary me-2 fs-3"></i>
                <div>
                    <span class="d-block lh-1 fs-5">DESA SUKAMAJU</span>
                    <small class="text-muted" style="font-size: 0.7rem; font-weight: 400;">Website Resmi Pemerintah Desa</small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-2 align-items-center">
                    <li class="nav-item"><a class="nav-link active fw-semibold text-primary" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="user/pengaduan.php">Pengaduan</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="user/surat.php">Layanan Surat</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="user/peta.php">Peta Sebaran</a></li>
                    <li class="nav-item ms-2">
                        <?php if(isset($_SESSION['user'])): ?>
                            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                                <a class="btn btn-primary px-4 fw-semibold" href="admin/dashboard.php">
                                    <i class="bi bi-grid-1x2-fill me-1"></i> Panel Admin
                                </a>
                            <?php else: ?>
                                <a class="btn btn-primary px-4 fw-semibold" href="user/dashboard.php">
                                    <i class="bi bi-person-circle me-1"></i> Dashboard
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a class="btn btn-outline-primary px-4 fw-semibold" href="auth/login.php">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Portal
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 hero-content">
                    <div class="hero-badge mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> LAYANAN DIGITAL DESA SUKAMAJU
                    </div>
                    <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800; letter-spacing: -1px;">
                        Transformasi Pelayanan Desa <br><span class="text-primary">Lebih Cepat & Transparan</span>
                    </h1>
                    <p class="lead text-light mb-5" style="opacity: 0.9; max-width: 650px;">
                        Sampaikan laporan pengaduan infrastruktur, ajukan surat permohonan administrasi kependudukan, dan pantau sebaran fasilitas desa langsung secara online.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="user/pengaduan.php" class="btn-hero-primary">
                            <i class="bi bi-megaphone-fill me-2"></i> Laporkan Masalah
                        </a>
                        <a href="user/surat.php" class="btn-hero-secondary">
                            <i class="bi bi-envelope-paper-fill me-2"></i> Ajukan Surat Desa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5" style="margin-top: -60px; position: relative; z-index: 10;">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-megaphone fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Pengaduan Warga</h5>
                    <p class="text-muted small m-0">Laporkan jalan rusak, lampu padam, atau keluhan fasilitas umum secara real-time.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-file-earmark-text fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Layanan Surat</h5>
                    <p class="text-muted small m-0">Pengurusan surat keterangan usaha, surat pengantar, dan administrasi warga tanpa antre.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 d-inline-block mb-3">
                        <i class="bi bi-geo-alt fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Pemetaan Lokasi</h5>
                    <p class="text-muted small m-0">Gis system untuk memantau sebaran pengaduan dan validasi titik koordinat di lapangan.</p>
                </div>
            </div>
        </div>
    </div>

    <footer style="margin-top: 50px; padding: 40px; background: #1e293b; color: #cbd5e1; border-radius: 30px 30px 0 0;">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-md-4">
                    <h6 class="text-white fw-bold mb-3">Kantor Desa Sukamaju</h6>
                    <p style="font-size: 13px;">Jl. Raya Sukamaju No. 123, Kec. Sukamaju, Kab. Lombok Timur.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white fw-bold mb-3">Pusat Bantuan</h6>
                    <p style="font-size: 13px;">WA: 0812-3456-7890<br>Email: info@sukamaju.desa.id</p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white fw-bold mb-3">Media Sosial</h6>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram fs-4"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4 pt-3 border-top border-secondary" style="font-size: 11px;">
                &copy; <?= date("Y"); ?> Sukamaju Smart Village.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>