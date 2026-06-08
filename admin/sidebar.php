<?php 
// Ambil nama file aktif saat ini untuk mendeteksi menu yang sedang dibuka
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<style>
    /* SIDEBAR DEEP ENTERPRISE PREMIUM */
    .sidebar {
        width: 280px; /* Sedikit dilebarkan biar teks bernapas */
        min-height: 100vh;
        background-color: #1e293b !important; /* Slate gelap premium */
        padding-top: 30px;
        position: fixed;
        top: 0; left: 0;
        z-index: 100;
        box-shadow: 4px 0 15px rgba(0,0,0,0.05);
    }
    
    .sidebar-brand-box {
        padding: 0 25px 25px 25px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .sidebar .nav-link {
        color: #94a3b8 !important; /* Warna teks kalem */
        padding: 14px 20px;
        margin: 4px 18px;
        border-radius: 12px; /* Lebih rounded biar modern */
        display: flex;
        align-items: center;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .sidebar .nav-link i {
        font-size: 1.15rem;
    }

    .sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.03);
        color: #ffffff !important;
        padding-left: 24px; /* Efek geser dikit pas dihover */
    }
    
    /* Indikator Halaman Aktif */
    .sidebar .nav-link.active-menu {
        background: rgba(255, 255, 255, 0.04) !important;
        color: #ffffff !important;
        font-weight: 600;
        border-left-color: #38bdf8 !important; /* Aksen biru neon premium di kiri */
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }

    .sidebar .nav-link.text-danger:hover {
        background-color: rgba(239, 68, 68, 0.1) !important;
    }
</style>

<div class="sidebar text-white d-flex flex-column justify-content-between">
    <div>
        <div class="sidebar-brand-box">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill text-info fs-3"></i>
                <div>
                    <span class="d-block text-white lh-1 fs-5 fw-bold" style="letter-spacing: -0.5px;">Pusat Kontrol</span>
                    <small class="text-muted fw-normal text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Desa Sukamaju</small>
                </div>
            </div>
        </div>
        
        <ul class="nav flex-column mt-4">
            <li class="nav-item">
                <!-- Jika file dashboard utamamu bernama index.php, ubah href="dashboard.php" di bawah menjadi href="index.php" -->
                <a class="nav-link <?php echo ($current_page == 'dashboard.php' || $current_page == 'index.php') ? 'active-menu' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-grid-1x2-fill me-3"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'surat.php') ? 'active-menu' : ''; ?>" href="surat.php">
                    <i class="bi bi-file-earmark-text me-3"></i>Kelola Surat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'kelola_pengaduan.php' || $current_page == 'peta_pengaduan.php') ? 'active-menu' : ''; ?>" href="kelola_pengaduan.php">
                    <i class="bi bi-chat-left-dots me-3"></i>Kelola Pengaduan
                </a>
            </li>
            <li class="nav-item">
                <!-- Sesuaikan href di bawah dengan nama file halaman peta yang kamu simpan (misal: peta_sebaran.php atau peta_pengaduan.php) -->
                <a class="nav-link <?php echo ($current_page == 'peta_sebaran.php' || $current_page == 'peta_pengaduan.php') ? 'active-menu' : ''; ?>" href="peta_sebaran.php">
                    <i class="bi bi-map-fill me-3"></i>Peta Sebaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'berita.php' || $current_page == 'tambah_berita.php') ? 'active-menu' : ''; ?>" href="berita.php">
                    <i class="bi bi-newspaper me-3"></i>Kelola Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'warga.php') ? 'active-menu' : ''; ?>" href="warga.php">
                    <i class="bi bi-people me-3"></i>Data Warga
                </a>
            </li>
        </ul>
    </div>
    
    <div class="mb-4 px-3">
        <a class="nav-link text-danger fw-bold rounded-3 py-2 border-0 text-center d-block" href="../auth/logout.php" style="background: rgba(239, 68, 68, 0.05); margin: 0;">
            <i class="bi bi-box-arrow-left me-2"></i>Keluar Sistem
        </a>
    </div>
</div>