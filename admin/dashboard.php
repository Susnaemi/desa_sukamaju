<?php
// 1. Jalankan session di paling atas
session_start();

// 2. Aktifkan pelacak error penuh
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 3. Panggil koneksi database
include '../config/koneksi.php';

// 4. Proteksi Halaman Admin
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}

// 5. Hitung statistik dasar secara aman dengan teknik Fallback
$total_surat = 0;
$total_pengaduan = 0;
$total_berita = 0;
$total_warga = 0;

$q_surat = mysqli_query($conn, "SELECT COUNT(*) as total FROM permohonan_surat");
if ($q_surat) $total_surat = mysqli_fetch_assoc($q_surat)['total'];

$q_pengaduan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengaduan");
if (!$q_pengaduan) $q_pengaduan = mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_pengaduan");
if ($q_pengaduan) $total_pengaduan = mysqli_fetch_assoc($q_pengaduan)['total'];

$q_berita = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita");
if ($q_berita) $total_berita = mysqli_fetch_assoc($q_berita)['total'];

$q_warga = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
if ($q_warga) $total_warga = mysqli_fetch_assoc($q_warga)['total'];

// 6. Data Untuk Chart Lingkaran (Disposisi Surat)
$status_pending = 0; $status_diambil = 0; $status_ditolak = 0;

$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM permohonan_surat WHERE LOWER(status)='pending' OR LOWER(status)='diajukan' OR status=''");
if ($q_pending) $status_pending = mysqli_fetch_assoc($q_pending)['total'];

$q_diambil = mysqli_query($conn, "SELECT COUNT(*) as total FROM permohonan_surat WHERE LOWER(status)='siap diambil' OR LOWER(status)='selesai'");
if ($q_diambil) $status_diambil = mysqli_fetch_assoc($q_diambil)['total'];

$q_tolak   = mysqli_query($conn, "SELECT COUNT(*) as total FROM permohonan_surat WHERE LOWER(status)='ditolak'");
if ($q_tolak)   $status_ditolak = mysqli_fetch_assoc($q_tolak)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Premium - Desa Sukamaju</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f4f7fe;
            --card-shadow: 0 10px 30px rgba(146, 151, 169, 0.06);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: #1b2559;
        }

        .main-content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
            width: calc(100% - 280px);
            box-sizing: border-box;
        }

        /* HERO BANNER GRADIENT LUXURY */
        .premium-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
            border-radius: 24px;
            padding: 35px;
            color: white;
            box-shadow: 0 20px 40px -15px rgba(37, 99, 235, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* METRIK CARD PREMIUM DENGAN GLOW HOVER */
        .metric-card {
            background: white;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 26px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(146, 151, 169, 0.15);
            border-color: #3b82f6;
        }

        .metric-icon-wrapper {
            width: 56px; height: 56px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
        }

        /* BLOCK PANEL CONTAINER */
        .glass-panel {
            background: white;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
        }

        /* BADGE STATUS STYLE */
        .badge-status {
            padding: 6px 14px;
            font-size: 11px;
            font-weight: 800;
            border-radius: 100px;
            text-transform: uppercase;
            display: inline-block;
        }
        .status-pending { background-color: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
        .status-ditolak { background-color: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }
        .status-selesai { background-color: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }

        /* MAP STYLING */
        #map {
            border-radius: 18px;
            border: 1px solid #cbd5e1;
            z-index: 1;
        }

        @media (max-width: 991px) {
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            
            <div class="premium-hero mb-4 d-flex justify-content-between align-items-center flex-wrap gap-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-20 px-3 py-1.5 rounded-pill fw-bold" style="font-size: 10px;">
                            <i class="bi bi-cpu-fill me-1"></i> MAIN SERVER SECURE
                        </span>
                        <span id="liveClock" class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-pill fw-medium" style="font-size: 10px;">
                            00:00:00 WITA
                        </span>
                    </div>
                    <h3 class="fw-bold text-white m-0">Pusat Kendali Administrasi</h3>
                    <p class="text-white text-opacity-75 small m-0 mt-1">Sistem integrasi visual cerdas. Pantau pelayanan surat, laporan pengaduan, dan peta geospasial desa.</p>
                </div>
                <div class="bg-white bg-opacity-10 px-4 py-3 rounded-4 border border-white border-opacity-10 text-end">
                    <span class="text-white text-opacity-50 small d-block" style="font-size: 11px; font-weight: 600;">Super Admin Aktif</span>
                    <span class="fw-bold text-white small"><i class="bi bi-person-badge text-warning me-1"></i> <?php echo htmlspecialchars($_SESSION['user']['nama'] ?? 'Admin'); ?></span>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="metric-card d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block mb-1 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Permohonan Surat</span>
                            <h3 class="fw-bold text-dark m-0"><?php echo $total_surat; ?> <span class="fs-6 fw-normal text-muted">Berkas</span></h3>
                        </div>
                        <div class="metric-icon-wrapper bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="metric-card d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block mb-1 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Pengaduan Laporan</span>
                            <h3 class="fw-bold text-dark m-0"><?php echo $total_pengaduan; ?> <span class="fs-6 fw-normal text-muted">Aduan</span></h3>
                        </div>
                        <div class="metric-icon-wrapper bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="metric-card d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block mb-1 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Publikasi Berita</span>
                            <h3 class="fw-bold text-dark m-0"><?php echo $total_berita; ?> <span class="fs-6 fw-normal text-muted">Artikel</span></h3>
                        </div>
                        <div class="metric-icon-wrapper bg-success bg-opacity-10 text-success">
                            <i class="bi bi-journal-text"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="metric-card d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block mb-1 fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Warga Terdaftar</span>
                            <h3 class="fw-bold text-dark m-0"><?php echo $total_warga; ?> <span class="fs-6 fw-normal text-muted">Jiwa</span></h3>
                        </div>
                        <div class="metric-icon-wrapper bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-2">
                <div class="col-lg-8">
                    <div class="glass-panel">
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark m-0">Grafik Aktivitas Layanan Desa</h6>
                            <small class="text-muted">Perbandingan kuantitas rekaman data sistem saat ini.</small>
                        </div>
                        <div style="position: relative; height:250px; width:100%">
                            <canvas id="canvasChartBatang"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="glass-panel">
                        <h6 class="fw-bold text-dark mb-1">Rasio Status Surat</h6>
                        <small class="text-muted d-block mb-4">Persentase pembagian status disposisi berkas.</small>
                        <div class="d-flex justify-content-center align-items-center" style="position: relative; height:200px; width:100%">
                            <canvas id="canvasChartLingkaran"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-panel">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div class="d-flex align-items-center">
                        <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark m-0">Data Permohonan Surat Terbaru</h6>
                            <small class="text-muted">Aktivitas real-time pemrosesan berkas warga masuk</small>
                        </div>
                    </div>
                    <a href="surat.php" class="btn btn-sm btn-light border fw-bold text-primary rounded-3 px-3 py-2" style="font-size:12px;">Buka Manajemen Surat <i class="bi bi-arrow-right ms-1"></i></a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0" style="font-size: 13.5px;">
                        <thead>
                            <tr class="table-light text-secondary">
                                <th class="py-3 px-3" style="border-radius: 10px 0 0 10px;">Kode Berkas</th>
                                <th class="py-3">Klasifikasi Jenis Surat</th>
                                <th class="py-3 text-center" style="border-radius: 0 10px 10px 0; width: 170px;">Status Disposisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM permohonan_surat ORDER BY id DESC LIMIT 5");
                            if(!$data || mysqli_num_rows($data) == 0) {
                                echo '<tr><td colspan="3" class="text-center text-muted py-4">Belum ada antrean berkas terdeteksi hari ini.</td></tr>';
                            } else {
                                while($d = mysqli_fetch_assoc($data)) {
                                ?>
                                <tr>
                                    <td class="fw-bold text-secondary py-3 px-3">#SRT-00<?php echo $d['id']; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($d['jenis_surat'] ?? 'Surat Keterangan Umum'); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $st = strtolower($d['status'] ?? 'pending');
                                            $label = $d['status'] ?? 'Pending';
                                            $class = 'status-pending';

                                            if($st == 'selesai' || $st == 'siap diambil') {
                                                $class = 'status-selesai'; $label = 'Siap Diambil';
                                            } elseif($st == 'ditolak') {
                                                $class = 'status-ditolak';
                                            }
                                        ?>
                                        <span class="badge-status <?php echo $class; ?>"><?php echo htmlspecialchars($label); ?></span>
                                    </td>
                                </tr>
                                <?php 
                                }
                            } 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-panel">
                <div class="d-flex align-items-center mb-4">
                    <div class="p-2 bg-danger bg-opacity-10 text-danger rounded-3 me-3">
                        <i class="bi bi-map-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark m-0">Peta Sebaran Lokasi Desa</h6>
                        <small class="text-muted">Peta topografi interaktif jangkauan batas wilayah administratif desa.</small>
                    </div>
                </div>
                <div id="map" style="height:400px; width: 100%;"></div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // --- 1. CLOCK REALTIME ENGINE ---
        function updateClock() {
            const now = new Date();
            let h = now.getHours().toString().padStart(2, '0');
            let m = now.getMinutes().toString().padStart(2, '0');
            let s = now.getSeconds().toString().padStart(2, '0');
            document.getElementById('liveClock').innerHTML = `<i class="bi bi-clock me-1 text-warning"></i> ${h}:${m}:${s} WITA`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- 2. ENGINE CHART BATANG ---
        const ctxBar = document.getElementById('canvasChartBatang').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Permohonan Surat', 'Laporan Pengaduan', 'Informasi Berita', 'Warga Terdaftar'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [<?php echo $total_surat; ?>, <?php echo $total_pengaduan; ?>, <?php echo $total_berita; ?>, <?php echo $total_warga; ?>],
                    backgroundColor: ['#4f46e5', '#ef4444', '#22c55e', '#f59e0b'],
                    borderRadius: 10,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // --- 3. ENGINE CHART LINGKARAN ---
        const ctxPie = document.getElementById('canvasChartLingkaran').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Antrean', 'Siap Diambil', 'Ditolak'],
                datasets: [{
                    data: [<?php echo $status_pending; ?>, <?php echo $status_diambil; ?>, <?php echo $status_ditolak; ?>],
                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444'],
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, padding: 10, font: { family: 'Plus Jakarta Sans', size: 11, weight: 700 } }
                    }
                },
                cutout: '70%'
            }
        });

        // --- 4. ENGINE PETA LEAFLET ORIGINAL (WARNA ASLI & SCROLL ZOOM AKTIF) ---
        try {
            var map = L.map('map', { scrollWheelZoom: true }).setView([-8.6705, 115.2126], 11);
            
            // Memakai Tile OpenStreetMap asli yang berwarna kontras
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);
        } catch (e) {
            console.log("Leaflet engine secure bypassed: ", e);
        }
    </script>
</body>
</html>