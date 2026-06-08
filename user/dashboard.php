<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] != 'user') {
    header("Location: ../admin/dashboard.php");
    exit;
}

$user_id = (int) $_SESSION['user']['id'];

$total_surat = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM permohonan_surat WHERE user_id='$user_id'"));
$total_pengaduan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengaduan WHERE user_id='$user_id'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM permohonan_surat WHERE user_id='$user_id' AND status='Pending'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM permohonan_surat WHERE user_id='$user_id' AND status='Selesai'"));
$ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM permohonan_surat WHERE user_id='$user_id' AND status='Ditolak'"));
$siap_diambil = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM permohonan_surat WHERE user_id='$user_id' AND status='Siap Diambil'"));

$jam = date('H');
if($jam < 11){
    $sapaan = "Selamat Pagi";
    $icon_sapaan = "bi-brightness-high-fill text-warning";
} elseif($jam < 15){
    $sapaan = "Selamat Siang";
    $icon_sapaan = "bi-sun-fill text-warning";
} elseif($jam < 18){
    $sapaan = "Selamat Sore";
    $icon_sapaan = "bi-cloud-sun-fill text-info";
} else {
    $sapaan = "Selamat Malam";
    $icon_sapaan = "bi-moon-stars-fill text-primary";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sukamaju Smart Village - Premium Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/user.css">

    <style>
        /* ==================== CYBER VIBRANT PREMIUM SYSTEM ==================== */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 50% 0%, #121026 0%, #070614 100%);
            color: #f1f5f9;
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
            position: relative;
        }

        /* Ambient Light Background Decor (Biar Berwarna dan Estetik) */
        body::before {
            content: '';
            position: absolute;
            top: -150px;
            left: 20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0,0,0,0) 70%);
            z-index: 0;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            bottom: 10%;
            right: -10px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, rgba(0,0,0,0) 70%);
            z-index: 0;
            pointer-events: none;
        }

        /* 1. SIDEBAR GLOW UP (EFEK TRANSPARANSI KACA BERWARNA) */
        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: rgba(15, 13, 38, 0.7) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05) !important; 
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.5);
            z-index: 100;
            padding: 35px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* 2. AREA UTAMA (MAIN CONTENT) */
        .main {
            margin-left: 260px;
            padding: 50px 55px !important;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* 3. HERO BANNER: ULTRA PREMIUM AURORA LOOK (DESA PERKOTAAN) */
        .hero-header-card {
            background: url('https://images.unsplash.com/photo-1508873535684-277a3cbcc4e8?q=80&w=1470&auto=format&fit=crop') center center / cover no-repeat;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            position: relative;
            overflow: hidden;
            padding: 85px 60px;
            margin-bottom: 50px; 
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
        }

        /* Overlay Gradasi Bioskop Super Halus */
        .hero-header-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(7, 6, 20, 0.92) 0%, rgba(7, 6, 20, 0.5) 50%, rgba(7, 6, 20, 0.1) 100%);
            z-index: 1;
        }

        /* Konten Sapaan Terintegrasi */
        .hero-content-wrapper {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 24px;
        }

        /* Icon Animasi Cuaca Gembira */
        .hero-time-icon {
            font-size: 3.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 0 20px rgba(255, 193, 7, 0.5));
            animation: floatAnim 4s ease-in-out infinite;
        }

        /* TULISAN SAPAAN: SANGAT BESAR & GRADASI GRADIENT PELANGI NEON */
        .hero-title {
            font-size: 3.2rem; 
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -1.2px;
            margin: 0;
            white-space: nowrap;
        }

        /* Efek Teks Berwarna-warni */
        .hero-name-glow {
            font-weight: 800;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 30%, #b184ff 70%, #ff84f2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 15px rgba(0, 242, 254, 0.3));
        }

        /* 4. LAYANAN GRID KARTU KACA (GLASSMORPHISM VIBRANT) */
        .service-card-glow {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 24px !important;
            text-decoration: none;
            display: block;
            padding: 40px 20px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .service-card-glow:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.05) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        }

        /* Icon Grid Menyala Berwarna-warni */
        .icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 20px; /* Diubah jadi kotak tumpul estetik */
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            transition: transform 0.3s;
        }
        .service-card-glow:hover .icon-circle {
            transform: scale(1.1) rotate(5deg);
        }
        
        .icon-circle.blue { background: linear-gradient(135deg, #2563eb, #06b6d4); box-shadow: 0 8px 20px rgba(6, 182, 212, 0.4); }
        .icon-circle.red { background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 8px 20px rgba(244, 63, 94, 0.4); }
        .icon-circle.green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4); }
        .icon-circle.purple { background: linear-gradient(135deg, #8b5cf6, #d946ef); box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4); }

        .service-card-glow h6 {
            color: #e2e8f0;
            font-weight: 700;
            font-size: 15px;
            margin: 0;
            letter-spacing: -0.2px;
        }

        /* 5. KARTU KACA UNTUK GRAFIK DAN KONTEN */
        .card-custom-dark {
            background: rgba(20, 18, 46, 0.4) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.04) !important;
            border-radius: 26px !important;
            box-shadow: 0 20px 45px rgba(0,0,0,0.3) !important;
        }

        .section-title {
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        /* Kotak Profil User di Bawah Sidebar */
        .profile-box {
            background: rgba(255, 255, 255, 0.04) !important;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            padding: 14px;
            transition: all 0.3s;
        }
        .profile-box:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.15);
        }

        @keyframes floatAnim {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @media (max-width: 768px) {
    /* Mencegah layar bergeser ke samping */
    body {
        overflow-x: hidden;
    }
    
    /* Memastikan sidebar tidak menutupi layar di HP */
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    /* Menarik konten utama agar pas di layar HP */
    .main {
        margin-left: 0;
        padding: 20px !important;
    }
}
    </style>
</head>
<body>

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<div class="sidebar">
    <div>
        <div class="logo mb-5 d-flex align-items-center">
            <div style="font-size:28px; margin-right: 12px; filter: drop-shadow(0 0 10px rgba(99,102,241,0.5));">🏔️</div>
            <div>
                <div style="font-size:20px; font-weight:800; color:white; letter-spacing: -0.5px; background: linear-gradient(to right, #fff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Sukamaju</div>
                <small style="color: #6366f1; font-weight:800; text-transform:uppercase; font-size:10px; letter-spacing: 1px;">Smart Village</small>
            </div>
        </div>
        
        <a href="dashboard.php" class="menu-link <?= ($current_page=='dashboard.php') ? 'menu-active' : '' ?>"><i class="bi bi-grid-1x2-fill me-3"></i> Dashboard</a>
        <a href="surat.php" class="menu-link <?= ($current_page=='surat.php') ? 'menu-active' : '' ?>"><i class="bi bi-file-earmark-text me-3"></i> Surat</a>
        <a href="pengaduan.php" class="menu-link <?= ($current_page=='pengaduan.php') ? 'menu-active' : '' ?>"><i class="bi bi-chat-square-text me-3"></i> Pengaduan</a>
        <a href="peta.php" class="menu-link <?= ($current_page=='peta.php') ? 'menu-active' : '' ?>"><i class="bi bi-map-fill me-3"></i> Peta Desa
        
    </div>

    <div>
        <a href="profil.php" class="profile-box text-decoration-none d-flex align-items-center mb-3">
            <div class="profile-avatar me-3" style="position: relative;">
                <?php if(!empty($_SESSION['user']['foto'])): ?>
                    <img src="../uploads/profil/<?= $_SESSION['user']['foto']; ?>" style="width:40px; height:40px; object-fit:cover; border-radius:50%; border: 2px solid rgba(99, 102, 241, 0.4);">
                <?php else: ?>
                    <div style="width:40px; height:40px; background: rgba(255,255,255,0.08); border-radius:50%; display:flex; align-items:center; justify-content:center;"><i class="bi bi-person-fill text-white-50"></i></div>
                <?php endif; ?>
                <span style="position:absolute; bottom:0; right:0; width:12px; height:12px; background:#10b981; border:2.5px solid #0f0d26; border-radius:50%;"></span>
            </div>
            <div class="profile-info">
                <div class="profile-name text-white fw-bold" style="font-size: 13px;"><?= htmlspecialchars($_SESSION['user']['nama']); ?></div>
                <small style="color: #a855f7; font-size: 11px; font-weight: 600;">Premium User</small>
            </div>
            <i class="bi bi-chevron-right text-muted ms-auto" style="font-size: 11px;"></i>
        </a>
        <a href="../auth/logout.php" class="menu-link text-danger py-2">
             <i class="bi bi-box-arrow-right me-3"></i> Logout
        </a>
    </div>
</div>

<div class="main">
    
    <div class="hero-header-card" data-aos="fade-down" data-aos-duration="1000">
        <div class="hero-content-wrapper">
            <div class="hero-time-icon">
                <i class="bi <?= $icon_sapaan ?>"></i>
            </div>
            <h1 class="hero-title">
                <?= $sapaan ?>, <span class="hero-name-glow"><?= htmlspecialchars($_SESSION['user']['nama']) ?></span> 🪐
            </h1>
        </div>
    </div>      

    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
            <a href="surat.php" class="service-card-glow text-center h-100" data-tilt data-tilt-max="10">
                <div class="icon-circle blue"><i class="bi bi-plus-lg"></i></div>
                <h6>Ajukan Surat</h6>
            </a>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <a href="pengaduan.php" class="service-card-glow text-center h-100" data-tilt data-tilt-max="10">
                <div class="icon-circle red"><i class="bi bi-hexagon-fill"></i></div>
                <h6>Buat Pengaduan</h6>
            </a>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
            <a href="peta.php" class="service-card-glow text-center h-100" data-tilt data-tilt-max="10">
                <div class="icon-circle green"><i class="bi bi-map-fill"></i></div>
                <h6>Peta Desa</h6>
            </a>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
            <a href="profil.php" class="service-card-glow text-center h-100" data-tilt data-tilt-max="10">
                <div class="icon-circle purple"><i class="bi bi-sliders2-vertical"></i></div>
                <h6>Profil Saya</h6>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5" data-aos="fade-up" data-aos-duration="1200">
        <div class="col-lg-7">
            <div class="card card-custom-dark p-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 section-title"><i class="bi bi-bar-chart-fill me-2 text-info"></i>Statistik Aktivitas Saya</h5>
                    <div style="position: relative; height:280px;"><canvas id="userChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-custom-dark p-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 text-center section-title"><i class="bi bi-pie-chart-fill me-2 text-warning"></i>Status Berkas</h5>
                    <div style="position: relative; height:280px;" class="d-flex justify-content-center align-items-center"><canvas id="pieChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5" data-aos="fade-up" data-aos-duration="1000">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0 section-title">Berita Desa Terbaru</h4>
            <a href="detail_berita.php" class="text-decoration-none fw-bold small text-info">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        
        <div class="row g-4">
            <?php
            $berita = mysqli_query($conn,"SELECT * FROM berita ORDER BY id DESC LIMIT 3");
            while($b = mysqli_fetch_assoc($berita)){
            ?>
            <div class="col-md-4">
                <div class="card card-custom-dark h-100 overflow-hidden" data-tilt data-tilt-max="5">
                    <img src="../uploads/<?php echo $b['gambar']; ?>" class="card-img-top" style="height:190px; object-fit:cover; opacity: 0.9;">
                    <div class="card-body d-flex flex-column p-4"> 
                        <h5 class="fw-bold text-white mb-2" style="font-size: 16px; line-height: 1.4;"><?php echo $b['judul']; ?></h5>
                        <p class="text-secondary flex-grow-1 small mb-4"><?php echo substr(strip_tags($b['isi']), 0, 85); ?>...</p>
                        <div class="mt-auto">
                            <a href="detail_berita.php?id=<?php echo $b['id']; ?>" class="btn btn-link text-info p-0 fw-bold text-decoration-none small">
                                Baca Selengkapnya <i class="bi bi-chevron-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

        </div>
    </div>
</div>

<footer class="mt-5 p-4" style="background: #1e293b; color: #cbd5e1; border-radius: 25px;">
    <div class="row g-4 align-items-center">
        <div class="col-md-4 text-center text-md-start">
            <h6 style="color: #ffffff; font-weight: 800; margin-bottom: 10px;">Kantor Desa Sukamaju</h6>
            <p style="font-size: 12px; margin: 0;">Jl. Raya Sukamaju No. 123, Kec. Sukamaju, Kab. Lombok Timur</p>
        </div>

        <div class="col-md-4 text-center">
            <h6 style="color: #ffffff; font-weight: 800; margin-bottom: 10px;">Pusat Bantuan</h6>
            <p style="font-size: 12px; margin: 0;">
                <i class="bi bi-whatsapp"></i> 0812-3456-7890<br>
                <i class="bi bi-envelope"></i> admin@sukamaju.id
            </p>
        </div>

        <div class="col-md-4 text-center text-md-end">
            <h6 style="color: #ffffff; font-weight: 800; margin-bottom: 10px;">Ikuti Kami</h6>
            <div class="d-flex justify-content-center justify-content-md-end gap-3">
                <a href="#" style="color: #6366f1; font-size: 18px;"><i class="bi bi-facebook"></i></a>
                <a href="#" style="color: #ec4899; font-size: 18px;"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1); font-size: 11px;">
        &copy; 2026 Sukamaju Smart Village. Semua Hak Dilindungi.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>

<script>
AOS.init({
    once: true,
    duration: 800
});

// CONFIG USER BAR CHART (DIUBAH WARNA DENGAN GRADASI NEON)
new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
        labels: ['Surat', 'Pengaduan'],
        datasets: [{
            data: [<?= $total_surat ?>, <?= $total_pengaduan ?>],
            backgroundColor: ['#00f2fe', '#f43f5e'],
            borderRadius: 8,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: 'rgba(255,255,255,0.03)' }, ticks: { color: '#94a3b8', font: { weight: '600' }, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { weight: '600' } } }
        }
    }
});

// CONFIG STATUS DOUGHNUT CHART VIBRANT COLOURS
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Selesai', 'Ditolak', 'Siap Diambil'],
        datasets: [{
            data: [<?= $pending ?>, <?= $selesai ?>, <?= $ditolak ?>, <?= $siap_diambil ?>],
            backgroundColor: ['#ffb800', '#10b981', '#ff4b4b', '#00e1ff'],
            borderWidth: 3,
            borderColor: '#0f0d26',
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 15, color: '#94a3b8', font: { family: 'Plus Jakarta Sans', weight: '600', size: 12 }, usePointStyle: true }
            }
        },
        cutout: '73%'
    }
});
</script>
</body>
</html>