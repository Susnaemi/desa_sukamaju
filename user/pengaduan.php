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

$user_id = $_SESSION['user']['id'];
$success_message = "";
$error_message = "";

// PROSES INPUT PENGADUAN
if (isset($_POST['kirim'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['kategori']); 
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    // PROSES UPLOAD FOTO BUKTI
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    if (!empty($foto)) {
        $foto_baru = time() . "_" . $foto;
        move_uploaded_file($tmp, "../uploads/" . $foto_baru);
    } else {
        $foto_baru = "";
    }

    if (empty($judul) || empty($isi)) {
        $error_message = "Kategori dan isi pengaduan wajib diisi!";
    } else {
        // QUERY PRESISI: Menyimpan sesuai phpMyAdmin kamu
        $query = "INSERT INTO pengaduan (user_id, judul, isi, foto, latitude, longitude) 
                  VALUES ('$user_id', '$judul', '$isi', '$foto_baru', '$latitude', '$longitude')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Pengaduan berhasil dikirim dengan bukti foto! Terima kasih.";
        } else {
            $error_message = "Gagal mengirim pengaduan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Masyarakat - Desa Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/user.css">
    <style>
        body {
            background-color: #f4f7fe;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e3e6f0;
        }
        .form-card, .table-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .btn-submit {
            background: linear-gradient(135deg, #dc3545 0%, #bb2d3b 100%);
            border: none;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        .btn-gps {
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-gps:hover {
            background-color: #0b5ed7;
            color: white;
            box-shadow: 0 3px 10px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>

<?php
$current_page = basename($_SERVER['PHP_SELF']);
include 'sidebar.php';
?>

    <div class="main">
    <div class="container-fluid py-4">
    
        <div class="d-flex align-items-center mb-4 p-3 bg-white rounded-3 shadow-sm">
            <div class="bg-danger text-white p-3 rounded-3 me-3">
                <i class="bi bi-megaphone-fill fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold m-0 text-dark">Lapor Pengaduan Masalah Desa</h4>
                <p class="text-muted small m-0">Laporkan masalah fasilitas publik, jalan rusak, kebersihan, atau keamanan di sekitar lingkungan Anda.</p>
            </div>
        </div>

        <?php if (!empty($error_message)) : ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            
            <div class="col-lg-5">
                <div class="card form-card p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-pencil-square text-danger me-2"></i>Form Pengaduan</h5>
                    <hr class="text-secondary opacity-25 mt-0 mb-4">
                    
                    <form method="POST" enctype="multipart/form-data" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Kategori Pengaduan</label>
                            <select name="kategori" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <option value="Infrastruktur">Infrastruktur (Jalan, Lampu, Jembatan)</option>
                                <option value="Kebersihan">Kebersihan (Sampah, Selokan)</option>
                                <option value="Keamanan">Keamanan (Ronda, Gangguan Kamtibmas)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Isi Laporan Pengaduan</label>
                            <textarea name="isi" class="form-control" rows="4" placeholder="Jelaskan kronologi kejadian atau lokasi detail fasilitas yang rusak..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Upload Foto Bukti</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary d-block">Titik Lokasi Pengaduan (GPS)</label>
                            <button type="button" onclick="getLocation()" class="btn btn-sm btn-gps w-100 mb-2 py-2">
                                <i class="bi bi-geo-alt-fill me-1"></i> Hubungkan Lokasi Maps (Ambil GPS)
                            </button>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" name="latitude" id="lat" class="form-control bg-light" placeholder="Latitude Kosong" required readonly>
                                </div>
                                <div class="col-6">
                                    <input type="text" name="longitude" id="lng" class="form-control bg-light" placeholder="Longitude Kosong" required readonly>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="kirim" class="btn btn-danger w-100 btn-submit py-2 fw-bold text-uppercase">
                            Kirim Laporan Pengaduan <i class="bi bi-send ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card table-card p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-danger me-2"></i>Status Laporan Anda</h5>
                    <hr class="text-secondary opacity-25 mt-0 mb-3">
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori</th>
                                    <th>Isi Laporan</th>
                                    <th>Foto</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE user_id='$user_id' ORDER BY id DESC");
                                
                                if(mysqli_num_rows($data) == 0) {
                                    echo '<tr><td colspan="4" class="text-center text-muted py-4 small">Belum ada riwayat pengaduan yang dibuat.</td></tr>';
                                }
                                
                                while($d = mysqli_fetch_assoc($data)) {
                                    $badge_color = 'bg-warning text-dark';
                                    if (isset($d['status']) && $d['status'] == 'Diproses') {
                                        $badge_color = 'bg-primary';
                                    } elseif (isset($d['status']) && $d['status'] == 'Selesai') {
                                        $badge_color = 'bg-success';
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-dark small d-block"><?php echo $d['judul']; ?></span>
                                    </td>
                                    <td class="text-muted small text-truncate" style="max-width: 150px;">
                                        <?php echo $d['isi']; ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($d['foto'])): ?>
                                            <img src="../uploads/<?php echo $d['foto']; ?>" class="rounded shadow-sm border" width="55" height="45" style="object-fit: cover;">
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?php echo $badge_color; ?> px-2 py-1" style="font-size: 11px;">
                                            <?php echo !empty($d['status']) ? $d['status'] : 'Diajukan'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script>
        function getLocation() {
            // Ubah teks tombol biar ada status loading keren
            const btn = document.querySelector('.btn-gps');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghubungkan Satelit...';
            btn.disabled = true;

            if (navigator.geolocation) {
                var options = {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0
                };
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        // Jika sukses dapet GPS
                        document.getElementById("lat").value = position.coords.latitude;
                        document.getElementById("lng").value = position.coords.longitude;
                        
                        // Kembalikan tombol seperti semula
                        btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Sukses Terhubung!';
                        btn.classList.remove('btn-off');
                        btn.style.backgroundColor = '#198754'; // Ganti warna hijau sukses
                        btn.disabled = false;
                    }, 
                    function(error) {
                        // Jika eror / ditolak
                        showError(error);
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 
                    options
                );
            } else { 
                alert("Geolocation tidak didukung oleh browser ini.");
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        function showError(error) {
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    alert("Akses GPS ditolak! Harap beri izin lokasi di browser kamu agar koordinat bisa terisi otomatis pas tombol ditekan.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Akses lokasi gagal karena informasi koordinat tidak tersedia.");
                    break;
                case error.TIMEOUT:
                    alert("Koneksi GPS habis waktu (timeout). Silakan klik ulang tombolnya.");
                    break;
            }
        }
        
        // Bagian window.onload / DOMContentLoaded otomatis bawaan sebelumnya sudah KITA HAPUS TOTAL!
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>