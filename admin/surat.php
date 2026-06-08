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

// Penanda halaman aktif untuk sidebar
$page = 'surat';

// PROSES 1: Jika Admin Memproses Surat (Status diubah menjadi 'Siap Diambil')
if (isset($_POST['proses_surat'])) {
    $id_surat = $_POST['id_surat'];
    $query = mysqli_query($conn, "UPDATE permohonan_surat SET status='Siap Diambil' WHERE id='$id_surat'");
    if ($query) {
        echo "<script>alert('Permohonan surat berhasil diproses dan siap diambil!'); window.location='surat.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses: " . mysqli_error($conn) . "');</script>";
    }
}

// PROSES 2: Jika Admin Menolak Surat (Menyimpan ke kolom 'keterangan_tolak' agar terbaca di user)
if (isset($_POST['tolak_surat'])) {
    $id_surat = $_POST['id_surat'];
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan_tolak']);
    // Disesuaikan ke kolom 'keterangan_tolak' sesuai struktur pembacaan file user kamu
    $query = mysqli_query($conn, "UPDATE permohonan_surat SET status='Ditolak', keterangan_tolak='$alasan' WHERE id='$id_surat'");
    if ($query) {
        echo "<script>alert('Permohonan surat berhasil ditolak!'); window.location='surat.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses: " . mysqli_error($conn) . "');</script>";
    }
}

// QUERY UTAMA SURAT
$tampil_surat = mysqli_query($conn, "SELECT s.*, u.nama AS nama_warga FROM permohonan_surat s JOIN users u ON s.user_id = u.id ORDER BY s.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Surat - Admin Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            width: 100%;
        }
        
        .wrapper {
            display: flex;
            width: 100%;
        }

        .main-content {
            flex: 1;
            margin-left: 280px; 
            padding: 40px;
            min-height: 100vh;
            background-color: #f8fafc;
            box-sizing: border-box;
        }

        /* GRID CARD STYLING */
        .surat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .surat-card:hover {
            transform: translateY(-4px);
            border-color: #cbd5e1;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .card-header-custom {
            padding: 20px 20px 15px 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .card-body-custom {
            padding: 20px;
            flex-grow: 1;
        }

        .card-footer-custom {
            padding: 15px 20px 20px 20px;
            background-color: #fafafa;
            border-top: 1px solid #f1f5f9;
            border-radius: 0 0 16px 16px;
        }
        
        /* Badge Status */
        .badge-status {
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 30px;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-pending { background-color: #fef3c7; color: #d97706; }
        .status-ditolak { background-color: #fee2e2; color: #ef4444; }
        .status-selesai { background-color: #dcfce7; color: #15803d; }
        
        /* Dinamis Berkas Layout Wrapper */
        .berkas-container-box {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }

        .berkas-grid {
            display: grid;
            gap: 8px;
        }
        .grid-3-col { grid-template-columns: repeat(3, 1fr); }
        .grid-4-col { grid-template-columns: repeat(4, 1fr); }

        .btn-doc {
            font-size: 11.5px;
            font-weight: 600;
            padding: 8px 4px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            background-color: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            transition: all 0.2s;
        }

        .btn-doc:hover {
            background-color: #4f46e5;
            color: white;
            border-color: #4f46e5;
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Kelola Permohonan Surat</h4>
                <p class="text-muted small m-0">Validasi berkas kependudukan berdasarkan kategori surat yang diajukan warga.</p>
            </div>
            <div class="bg-white px-3 py-2 border rounded-3 shadow-sm text-end">
                <span class="text-muted small d-block">Total Permohonan</span>
                <span class="fw-bold text-primary fs-5"><?= mysqli_num_rows($tampil_surat); ?> Surat</span>
            </div>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($tampil_surat) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($tampil_surat)): ?>
                
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="surat-card">
                        
                        <div class="card-header-custom d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="text-muted small d-block">Pemohon:</span>
                                <h6 class="fw-bold text-dark m-0 text-truncate" style="max-width: 140px;" title="<?= htmlspecialchars($row['nama_warga']); ?>">
                                    <?= htmlspecialchars($row['nama_warga']); ?>
                                </h6>
                                <small class="text-secondary" style="font-size: 11px;">UID: #<?= $row['user_id']; ?></small>
                            </div>
                            <?php 
                                $status = strtolower($row['status'] ?? 'pending');
                                $status_class = 'status-pending';
                                
                                if($status == 'selesai' || $status == 'siap diambil') {
                                    $status_class = 'status-selesai';
                                }
                                if($status == 'ditolak') {
                                    $status_class = 'status-ditolak';
                                }
                            ?>
                            <span class="badge-status <?= $status_class; ?>"><?= htmlspecialchars($row['status'] ?? 'Pending'); ?></span>
                        </div>

                        <div class="card-body-custom">
                            <div class="mb-3">
                                <span class="text-muted small d-block">Jenis Surat Layanan:</span>
                                <span class="fw-bold text-primary fs-6 d-block text-truncate">
                                    <i class="bi bi-file-earmark-text-fill me-1"></i> <?= htmlspecialchars($row['jenis_surat']); ?>
                                </span>
                                <?php if(!empty($row['sub_tujuan_pengantar'])): ?>
                                    <small class="text-indigo d-block fw-semibold mt-0.5" style="font-size: 11.5px; color: #4f46e5;">
                                        <i class="bi bi-arrow-right-short"></i> Ke: <?= htmlspecialchars($row['sub_tujuan_pengantar']); ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <span class="text-muted small d-block">Maksud Keperluan Warga:</span>
                                <p class="text-dark small m-0 fw-medium text-wrap" style="min-height: 38px; line-height: 1.4;">
                                    "<?= htmlspecialchars($row['keterangan'] ?? '-'); ?>"
                                </p>
                            </div>

                            <div>
                                <span class="text-muted small d-block mb-1.5"><i class="bi bi-folder-check"></i> Kelengkapan Dokumen:</span>
                                
                                <?php 
                                    // Deteksi jenis surat untuk mengubah jumlah kolom grid layout berkas
                                    $is_sku = ($row['jenis_surat'] == "Surat Keterangan Usaha");
                                    $grid_class = $is_sku ? 'grid-4-col' : 'grid-3-col';
                                ?>
                                
                                <div class="berkas-container-box">
                                    <div class="berkas-grid <?= $grid_class; ?>">
                                        <?php if(!empty($row['berkas_ktp'])): ?>
                                            <a href="../uploads/berkas/<?= $row['berkas_ktp']; ?>" target="_blank" class="btn-doc" title="Lihat KTP"><i class="bi bi-card-image d-block fs-6 mb-0.5"></i>KTP</a>
                                        <?php endif; ?>

                                        <?php if(!empty($row['berkas_kk'])): ?>
                                            <a href="../uploads/berkas/<?= $row['berkas_kk']; ?>" target="_blank" class="btn-doc" title="Lihat Kartu Keluarga"><i class="bi bi-people-fill d-block fs-6 mb-0.5"></i>KK</a>
                                        <?php endif; ?>

                                        <?php if(!empty($row['berkas_pengantar'])): ?>
                                            <a href="../uploads/berkas/<?= $row['berkas_pengantar']; ?>" target="_blank" class="btn-doc" title="Lihat Surat Pengantar RT/RW"><i class="bi bi-file-earmark-text d-block fs-6 mb-0.5"></i>RT/RW</a>
                                        <?php endif; ?>

                                        <?php if($is_sku): ?>
                                            <?php if(!empty($row['berkas_usaha'])): ?>
                                                <a href="../uploads/berkas/<?= $row['berkas_usaha']; ?>" target="_blank" class="btn-doc border-primary text-primary" title="Lihat Bukti Tempat Usaha">
                                                    <i class="bi bi-shop d-block fs-6 mb-0.5 text-primary"></i>Usaha
                                                </a>
                                            <?php else: ?>
                                                <span class="btn-doc bg-light text-muted opacity-50"><i class="bi bi-x-circle d-block fs-6 mb-0.5"></i>Usaha</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if(!empty($row['keterangan_tolak'])): ?>
                                <div class="mt-3 p-2 rounded bg-danger bg-opacity-10 border border-danger border-opacity-10">
                                    <small class="text-danger d-block" style="font-size: 11px;">
                                        <strong>Alasan Ditolak:</strong> "<?= htmlspecialchars($row['keterangan_tolak']); ?>"
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer-custom d-flex justify-content-between align-items-center">
                            <div class="text-muted" style="font-size: 11px;">
                                <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($row['created_at'])); ?>
                            </div>
                            
                            <div class="d-flex gap-1">
                                <?php if($status == 'pending' || $status == ''): ?>
                                    <form method="POST" action="" onsubmit="return confirm('Setujui dan ubah status menjadi Siap Diambil?');" class="m-0">
                                        <input type="hidden" name="id_surat" value="<?= $row['id']; ?>">
                                        <button type="submit" name="proses_surat" class="btn btn-primary btn-sm rounded-3 px-2 py-1.5 fw-bold" style="font-size: 12px;">
                                            <i class="bi bi-check2"></i> Setujui
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 px-2 py-1.5 fw-bold" style="font-size: 12px;"
                                            onclick="tolakPermohonan(<?= $row['id']; ?>)">
                                        <i class="bi bi-trash3"></i> Tolak
                                    </button>
                                <?php elseif($status == 'selesai' || $status == 'siap diambil'): ?>
                                    <span class="text-success small fw-bold"><i class="bi bi-shield-check me-1"></i>Siap Diambil</span>
                                <?php else: ?>
                                    <span class="text-danger small fw-bold"><i class="bi bi-x-octagon me-1"></i>Ditolak</span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
                
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center p-5 text-muted bg-white border rounded-4">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2 text-secondary"></i>
                        Belum ada permohonan surat masuk dari warga.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<form id="form_tolak_global" method="POST" action="" style="display:none;">
    <input type="hidden" name="id_surat" id="input_tolak_id">
    <input type="hidden" name="alasan_tolak" id="input_tolak_alasan">
    <input type="hidden" name="tolak_surat" value="1">
</form>

<script>
function tolakPermohonan(id) {
    var alasan = prompt("Masukkan alasan penolakan permohonan surat ini:");
    if (alasan != null && alasan.trim() !== "") {
        document.getElementById('input_tolak_id').value = id;
        document.getElementById('input_tolak_alasan').value = alasan;
        document.getElementById('form_tolak_global').submit();
    } else if (alasan !== null) {
        alert("Alasan penolakan tidak boleh kosong!");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>