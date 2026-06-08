<?php
// 1. Jalankan session wajib di paling atas
session_start();

// 2. Panggil koneksi database
include '../config/koneksi.php';

// 3. Proteksi Halaman Admin: Pastikan hanya ADMIN yang bisa masuk
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}

// 4. Proses Simpan Berita Baru (Jika Form di-Submit)
if (isset($_POST['simpan'])) {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $ringkasan = mysqli_real_escape_string($conn, $_POST['ringkasan']);
    $isi       = mysqli_real_escape_string($conn, $_POST['isi']);
    $created_at = date('Y-m-d H:i:s');
    
    // Variabel penampung nama file gambar di database
    $nama_gambar = '';

    // Logika Upload Gambar Berita
    if (isset($_FILES['gambar_upload']) && $_FILES['gambar_upload']['error'] == 0) {
        $ekstensi_diperbolehkan = ['jpg', 'jpeg', 'png', 'webp'];
        $nama_file = $_FILES['gambar_upload']['name'];
        $x = explode('.', $nama_file);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar_upload']['tmp_name'];

        // Acak nama file baru agar tidak duplikat
        $nama_gambar = time() . '_' . $nama_file;

        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            // Simpan gambar ke folder uploads (sejajar folder admin)
            move_uploaded_file($file_tmp, '../uploads/' . $nama_gambar);
        } else {
            echo "<script>alert('Ekstensi gambar yang boleh hanya JPG, JPEG, PNG, atau WEBP!');</script>";
        }
    }

    // QUERY FIX SINKRON DATABASE: Memasukkan semua kolom asli sesuai phpMyAdmin kamu
    $query = "INSERT INTO berita (judul, ringkasan, isi, gambar, created_at) VALUES ('$judul', '$ringkasan', '$isi', '$nama_gambar', '$created_at')";
    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
                alert('Berita baru berhasil diterbitkan!');
                window.location='dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menyimpan berita: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Berita Baru - Admin Desa Sukamaju</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Menggeser konten 280px ke kanan agar tidak tertimpa sidebar admin */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
            width: calc(100% - 280px);
            box-sizing: border-box;
        }

        .admin-topbar {
            background: white;
            border-radius: 16px;
            padding: 25px 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.01);
            border: 1px solid #f1f5f9;
            margin-bottom: 30px;
        }

        .form-container-wrapper {
            background: white;
            border-radius: 24px;
            padding: 35px;
            border: 1px solid #edf2f7;
            box-shadow: 0 4px 25px rgba(0,0,0,0.01);
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            
            <div class="admin-topbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                        <i class="bi bi-newspaper fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold m-0 text-dark">Tulis Berita Baru</h4>
                        <small class="text-muted">Publikasikan agenda kegiatan atau berita terbaru desa ke halaman warga.</small>
                    </div>
                </div>
                <div>
                    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="form-container-wrapper">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label for="judul" class="form-label">Judul Berita / Kegiatan</label>
                        <input type="text" class="form-control form-control-lg" id="judul" name="judul" placeholder="Masukkan judul berita yang menarik..." required>
                    </div>

                    <div class="mb-4">
                        <label for="ringkasan" class="form-label">Ringkasan Singkat</label>
                        <input type="text" class="form-control" id="ringkasan" name="ringkasan" placeholder="Masukkan ringkasan berita singkat untuk halaman depan..." required>
                    </div>

                    <div class="mb-4">
                        <label for="gambar_upload" class="form-label">Gambar Sampul Berita</label>
                        <input type="file" class="form-control" id="gambar_upload" name="gambar_upload" accept="image/*">
                        <div class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Kosongkan jika tidak ada gambar.</div>
                    </div>

                    <div class="mb-4">
                        <label for="isi" class="form-label">Isi Konten Berita Selengkapnya</label>
                        <textarea class="form-control" id="isi" name="isi" rows="10" placeholder="Tulis rincian berita lengkap di sini..." required></textarea>
                    </div>

                    <hr class="my-4" style="border-top: 1px solid #e2e8f0;">

                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-light px-4 py-2 rounded-3 fw-semibold">Reset</button>
                        <button type="submit" name="simpan" class="btn btn-primary px-5 py-2 rounded-3 fw-bold">
                            <i class="bi bi-send-fill me-2"></i> Terbitkan Berita
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>