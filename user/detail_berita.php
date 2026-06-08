<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Pastikan hanya 'user' yang bisa masuk
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit;
}
// Tangkap ID berita dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_berita = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data berita berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = '$id_berita'");
if (mysqli_num_rows($query) == 0) {
    echo "<script>alert('Berita tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

$b = mysqli_fetch_assoc($query);

// Cek Jalur Gambar
$gambar_path = "../uploads/" . $b['gambar'];
if (empty($b['gambar']) || !file_exists($gambar_path)) {
    $gambar_path = "https://placehold.co/800x450?text=Desa+Sakamaju";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($b['judul']); ?> - Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f7fe; font-family: 'Segoe UI', Roboto, sans-serif; }
        .main-card { border: none; border-radius: 16px; box-shadow: 0 4px 25px rgba(0,0,0,0.02); }
        .img-detail { width: 100%; max-height: 450px; object-fit: cover; border-radius: 12px; }
        .konten-berita { line-height: 1.8; color: #334155; font-size: 16px; white-space: pre-line; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="mb-4">
                    <a href="dashboard.php" class="btn btn-white bg-white border rounded-3 fw-semibold small shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card main-card bg-white p-4 p-md-5">
                    <div class="d-flex align-items-center text-muted small mb-3">
                        <span class="bg-success text-white px-2 py-1 rounded me-3 fw-semibold" style="font-size: 10px;">KABAR DESA</span>
                        <i class="bi bi-calendar3 me-2"></i> <?php echo date('d M Y', strtotime($b['created_at'])); ?>
                    </div>

                    <h2 class="fw-bold text-dark mb-4" style="line-height: 1.3;"><?php echo htmlspecialchars($b['judul']); ?></h2>

                    <div class="mb-4 text-center">
                        <img src="<?php echo $gambar_path; ?>" class="img-detail img-fluid shadow-sm" alt="Gambar">
                    </div>

                    <div class="konten-berita">
                        <?php echo $b['isi']; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>