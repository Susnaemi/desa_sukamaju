<div class="sidebar">
    <div style="flex: 1;">
        <div class="logo d-flex align-items-center mb-4">
            <div style="font-size:32px; margin-right: 10px;">🏔️</div>
            <div>
                <div style="font-size:22px; font-weight:800; color:white;">Sukamaju</div>
                <small style="color:#94a3b8;">Smart Village</small>
            </div>
        </div>

        <a href="dashboard.php" class="menu-link <?= ($current_page=='dashboard.php') ? 'menu-active' : '' ?>">
            <i class="bi bi-speedometer2 me-3"></i> Dashboard
        </a>
        <a href="surat.php" class="menu-link <?= ($current_page=='surat.php') ? 'menu-active' : '' ?>">
            <i class="bi bi-file-earmark me-3"></i> Surat
        </a>
        <a href="pengaduan.php" class="menu-link <?= ($current_page=='pengaduan.php') ? 'menu-active' : '' ?>">
            <i class="bi bi-chat-left me-3"></i> Pengaduan
        </a>
        <a href="peta.php" class="menu-link <?= ($current_page=='peta.php') ? 'menu-active' : '' ?>">
            <i class="bi bi-map-fill me-3"></i> Peta Desa
        </a>
    </div>

    <div style="margin-top: 20px;">
        <a href="profil.php" class="profile-box d-flex align-items-center mb-3">
            <div class="profile-avatar">
                <?php if(!empty($_SESSION['user']['foto'])): ?>
                    <img src="../uploads/profil/<?= $_SESSION['user']['foto']; ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                <?php else: ?>
                    <i class="bi bi-person-fill"></i>
                <?php endif; ?>
                <span class="online-dot"></span>
            </div>
            <div class="profile-info">
                <div class="profile-name"><?= htmlspecialchars($_SESSION['user']['nama']); ?></div>
                <small>Warga Desa Aktif</small>
            </div>
        </a>
        
        <a href="../auth/logout.php" class="menu-link logout-btn text-danger">
            <i class="bi bi-box-arrow-right me-3"></i> Logout
        </a>
    </div>
</div>