<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman: pastikan admin sudah login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}

$success_message = "";
$error_message = "";

// PROSES HAPUS BERITA (DIJALANKAN KETIKA TOMBOL HAPUS DIKLIK)
if (isset($_GET['hapus'])) {
    $id_berita = mysqli_real_escape_string($conn, $_GET['hapus']);

    // 1. Ambil nama gambar dari database dulu agar file fisiknya di folder uploads bisa dihapus
    $query_gambar = mysqli_query($conn, "SELECT gambar FROM berita WHERE id = '$id_berita'");
    if (mysqli_num_rows($query_gambar) > 0) {
        $data_berita = mysqli_fetch_assoc($query_gambar);
        $nama_gambar = $data_berita['gambar'];

        // Jika ada file gambarnya, hapus dari folder uploads agar tidak nyampah di server
        if (!empty($nama_gambar) && file_exists("../uploads/" . $nama_gambar)) {
            unlink("../uploads/" . $nama_gambar);
        }
    }

    // 2. Hapus data baris berita dari tabel database
    $query_hapus = "DELETE FROM berita WHERE id = '$id_berita'";
    if (mysqli_query($conn, $query_hapus)) {
        $success_message = "Berita berhasil dihapus secara permanen!";
    } else {
        $error_message = "Gagal menghapus berita: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            overflow-x: hidden;
        }
        
        /* SOLUSI: Memberi pembatas layout agar konten tidak tertimpa sidebar fixed */
        .main-content { 
            margin-left: 280px; /* Jarak pas sesuai lebar sidebar premium */
            padding: 40px; 
            min-height: 100vh;
            flex: 1;
            width: calc(100% - 280px);
        }
        
        .card-custom { 
            border: 1px solid #f1f5f9; 
            border-radius: 20px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.01); 
        }
        
        .img-berita { 
            width: 90px; 
            height: 60px; 
            object-fit: cover; 
            border-radius: 10px; 
        }
        
        /* Membatasi teks konten berita agar tidak merusak baris tabel (maksimal 2 baris) */
        .text-truncate-multi {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
    </style>
</head>
<body>

    <div class="d-flex">

        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            
            <div class="d-flex align-items-center justify-content-between mb-4 p-4 bg-white rounded-3 border border-light-subtle">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="bi bi-newspaper fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold m-0 text-dark">Kelola Berita Desa</h4>
                        <p class="text-muted small m-0">Manajemen informasi, berita kegiatan, dan artikel seputar Desa Sukamaju.</p>
                    </div>
                </div>
                <a href="tambah_berita.php" class="btn btn-primary px-4 py-2 rounded-3 fw-bold small shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i> Tulis Berita Baru
                </a>
            </div>

            <?php if (!empty($success_message)) : ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)) : ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card card-custom bg-white p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr class="table-light text-secondary small fw-bold">
                                <th class="py-3 px-3" style="width: 15%;">Gambar</th>
                                <th class="py-3" style="width: 25%;">Judul Berita</th>
                                <th class="py-3" style="width: 42%;">Isi Konten</th>
                                <th class="py-3" style="width: 13%;">Tanggal Rilis</th>
                                <th class="py-3 text-center" style="width: 5%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Mengambil data berita dari yang paling baru diupload
                            $query_berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC");

                            if (mysqli_num_rows($query_berita) == 0) {
                                echo '<tr><td colspan="5" class="text-center text-muted py-5 small"><i class="bi bi-folder-x fs-2 d-block mb-2 text-secondary"></i> Belum ada berita yang diterbitkan.</td></tr>';
                            }

                            while ($b = mysqli_fetch_assoc($query_berita)) {
                                // Cek ketersediaan file gambar sampul
                                $gambar_path = "../uploads/" . $b['gambar'];
                                if (empty($b['gambar']) || !file_exists($gambar_path)) {
                                    $gambar_path = "https://placehold.co/150x100?text=No+Image";
                                }
                            ?>
                            <tr>
                                <td class="px-3">
                                    <img src="<?php echo $gambar_path; ?>" class="img-berita" alt="Sampul">
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 220px;"><?php echo htmlspecialchars($b['judul']); ?></span>
                                </td>
                                <td>
                                    <p class="m-0 small text-muted text-truncate-multi" style="max-width: 450px;">
                                        <?php echo strip_tags($b['isi']); ?>
                                    </p>
                                </td>
                                <td class="text-secondary small">
                                    <?php echo date('d M Y', strtotime($b['created_at'])); ?>
                                </td>
                                <td class="text-center">
                                    <a href="berita.php?hapus=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger shadow-sm px-2.5 rounded-2" title="Hapus Berita" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>