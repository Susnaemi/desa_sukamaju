<?php
session_start();
include "../config/koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}

// PROSES 1: Jika Admin Menandai Pengaduan Selesai Ditangani
if (isset($_POST['selesaikan'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $query = mysqli_query($conn, "UPDATE pengaduan SET status='Selesai' WHERE id='$id_pengaduan'");
    if ($query) {
        echo "<script>alert('Pengaduan berhasil ditandai selesai!'); window.location='kelola_pengaduan.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses: " . mysqli_error($conn) . "');</script>";
    }
}

// PROSES 2: Jika Admin Memproses Pengaduan
if (isset($_POST['proses_pengaduan'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $query = mysqli_query($conn, "UPDATE pengaduan SET status='Diproses' WHERE id='$id_pengaduan'");
    if ($query) {
        echo "<script>alert('Pengaduan sedang diproses!'); window.location='kelola_pengaduan.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses: " . mysqli_error($conn) . "');</script>";
    }
}

// QUERY UTAMA PENGADUAN
$tampil_pengaduan = mysqli_query($conn, "SELECT p.*, u.nama AS nama_warga FROM pengaduan p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengaduan Warga - Admin Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            width: 100%;
        }
        
        .wrapper {
            display: flex;
            width: 100%;
        }

        /* Jarak 280px agar pas bersanding dengan sidebar.php milikmu */
        .main-content {
            flex: 1;
            margin-left: 280px; 
            padding: 40px;
            min-height: 100vh;
            background-color: #f8fafc;
            box-sizing: border-box;
        }

        .aduan-card-wrapper {
            background: white;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.01);
        }
        
        .badge-pending { background-color: #fef3c7; color: #d97706; }
        .badge-diproses { background-color: #e0f2fe; color: #0369a1; }
        .badge-selesai { background-color: #dcfce7; color: #15803d; }
        
        .aduan-item-row {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .aduan-box {
            background-color: #f1f5f9;
            border-radius: 8px;
            padding: 16px;
            font-size: 14px;
            word-wrap: break-word;
        }
        
        .aduan-img {
            max-width: 85px;
            max-height: 85px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .aduan-img:hover {
            transform: scale(1.05);
        }

        @media (max-width: 991px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="mb-4">
            <h4 class="fw-bold text-dark m-0">Kelola Pengaduan Warga</h4>
            <p class="text-muted small m-0">Pantau, proses, dan selesaikan laporan keluhan atau pengaduan yang diajukan oleh warga desa.</p>
        </div>

        <div class="aduan-card-wrapper">
            <?php if (mysqli_num_rows($tampil_pengaduan) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($tampil_pengaduan)): ?>
                
                <div class="aduan-item-row">
                    <div class="row align-items-center g-3">
                        
                        <div class="col-xl-2 col-lg-3 col-md-12">
                            <span class="text-muted small d-block">Warga Lapor:</span>
                            <span class="fw-bold text-dark d-block fs-5 text-truncate" title="<?= htmlspecialchars($row['nama_warga']); ?>">
                                <?= htmlspecialchars($row['nama_warga']); ?>
                            </span>
                            <small class="badge bg-secondary bg-opacity-10 text-secondary mt-1">#ADU-<?= $row['id']; ?></small>
                        </div>

                        <div class="col-xl-5 col-lg-5 col-md-12">
                            <div class="aduan-box">
                                <span class="badge bg-danger bg-opacity-10 text-danger mb-2 px-2 py-1 rounded fw-bold text-wrap text-start">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> <?= htmlspecialchars($row['judul'] ?? 'Pengaduan Warga'); ?>
                                </span>
                                <p class="text-dark fw-medium mb-2">"<?= htmlspecialchars($row['isi'] ?? ''); ?>"</p>
                                
                                <div class="pt-2 border-top border-secondary border-opacity-10">
                                    <small class="text-secondary d-block">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> 
                                        <strong>Lokasi:</strong> <?= htmlspecialchars($row['lokasi'] ?? 'Lokasi tidak spesifik'); ?>
                                    </small>
                                    <?php if(!empty($row['latitude']) && !empty($row['longitude'])): ?>
                                        <small class="text-muted d-block ps-3" style="font-size: 11px;">
                                            Koordinat: <?= $row['latitude']; ?>, <?= $row['longitude']; ?>
                                        </small>
                                    <?php endif; ?>
                                    <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                        <i class="bi bi-calendar3 me-1"></i> Tanggal Masuk: <?= date('d M Y', strtotime($row['created_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 text-center">
                            <span class="text-muted small d-block mb-1">Foto Bukti:</span>
                            <?php if(!empty($row['foto'])): ?>
                                <img src="../uploads/<?= $row['foto']; ?>" class="aduan-img border" alt="Bukti" onclick="window.open(this.src)">
                            <?php else: ?>
                                <div class="py-3 bg-light rounded text-muted small border border-dashed"><i class="bi bi-image d-block fs-5 text-muted mb-1"></i>Kosong</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-xl-1 col-lg-2 col-md-4 text-center">
                            <span class="text-muted small d-block mb-1">Status:</span>
                            <?php 
                                $status = strtolower($row['status'] ?? 'pending');
                                $badge_class = 'badge-pending';
                                if($status == 'diproses') $badge_class = 'badge-diproses';
                                if($status == 'selesai') $badge_class = 'badge-selesai';
                            ?>
                            <span class="badge <?= $badge_class; ?> px-3 py-2 rounded-pill fw-semibold text-capitalize"><?= $status; ?></span>
                        </div>

                        <div class="col-xl-2 col-lg-12 col-md-4 text-center">
                            <span class="text-muted small d-block mb-2">Aksi Pelayanan:</span>
                            <div class="d-grid gap-2 justify-content-center">
                                <?php if($status == 'pending' || $status == ''): ?>
                                    <form method="POST" action="" onsubmit="return confirm('Proses laporan pengaduan ini?');">
                                        <input type="hidden" name="id_pengaduan" value="<?= $row['id']; ?>">
                                        <button type="submit" name="proses_pengaduan" class="btn btn-primary btn-sm rounded-3 fw-bold px-3 py-2 w-100">
                                            <i class="bi bi-gear-fill me-1"></i> Proses
                                        </button>
                                    </form>
                                <?php elseif($status == 'diproses'): ?>
                                    <form method="POST" action="" onsubmit="return confirm('Tandai pengaduan ini telah selesai ditangani?');">
                                        <input type="hidden" name="id_pengaduan" value="<?= $row['id']; ?>">
                                        <button type="submit" name="selesaikan" class="btn btn-success btn-sm rounded-3 fw-bold px-3 py-2 w-100">
                                            <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-success small fw-bold d-block py-1">
                                        <i class="bi bi-shield-check fs-4 d-block"></i> Teratasi
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
                
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center p-5 text-muted">
                    <i class="bi bi-chat-left-x fs-1 d-block mb-2 text-secondary"></i>
                    Belum ada laporan pengaduan dari warga.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>