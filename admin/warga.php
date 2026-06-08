<?php
// 1. Jalankan session di paling atas (Wajib agar sidebar tidak crash)
session_start();

// Proteksi halaman: pastikan admin sudah login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}

// 2. Aktifkan pelacak error (biar kalau ada apa-apa langsung kelihatan teksnya)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 3. Panggil koneksi database
include '../config/koneksi.php';

// 4. Proses hapus warga jika tombol diklik
if (isset($_GET['hapus'])) {
    $id_warga = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query_hapus = "DELETE FROM users WHERE id = '$id_warga' AND role = 'user'";
    if (mysqli_query($conn, $query_hapus)) {
        echo "<script>alert('Data warga berhasil dihapus!'); window.location='warga.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Warga - Desa Sukamaju</title>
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
        
        /* FIX LAYOUT: Bergeser ke kanan pas di samping sidebar fixed premium */
        .main-content { 
            margin-left: 280px; 
            padding: 40px; 
            min-height: 100vh;
            flex: 1;
            width: calc(100% - 280px);
        }
        
        .card-custom { 
            border: 1px solid #f1f5f9; 
            border-radius: 20px; 
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.01); 
        }
        
        .avatar-placeholder { 
            width: 42px; 
            height: 42px; 
            border-radius: 12px; 
            background-color: #eff6ff; 
            color: #2563eb; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: 700; 
            font-size: 14px;
            border: 1px solid #dbeafe;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            
            <div class="d-flex align-items-center justify-content-between mb-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold m-0 text-dark">Data Warga Desa</h4>
                        <p class="text-muted small m-0">Daftar seluruh masyarakat yang terregistrasi dalam sistem informasi Desa Sukamaju.</p>
                    </div>
                </div>
                <span class="badge bg-light text-dark border border-light-subtle px-3 py-2 rounded-3 small">
                    Admin: <b class="text-primary"><?php echo htmlspecialchars($_SESSION['user']['nama']); ?></b>
                </span>
            </div>

            <div class="card card-custom bg-white p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0 small">
                        <thead>
                            <tr class="table-light text-secondary small fw-bold">
                                <th class="py-3 px-3" style="width: 5%;">No</th>
                                <th class="py-3" style="width: 8%;">Profil</th>
                                <th class="py-3" style="width: 25%;">Nama Lengkap</th>
                                <th class="py-3" style="width: 25%;">NIK</th>
                                <th class="py-3" style="width: 22%;">Alamat E-mail</th>
                                <th class="py-3 text-center" style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Mengambil data warga (role = user) dari database
                            $query_warga = mysqli_query($conn, "SELECT * FROM users WHERE role = 'user' ORDER BY id DESC");
                            $no = 1;

                            if (mysqli_num_rows($query_warga) == 0) {
                                echo '<tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i> Belum ada warga yang terdaftar di sistem.</td></tr>';
                            }

                            while ($w = mysqli_fetch_assoc($query_warga)) {
                                // Mengambil huruf pertama nama untuk dijadikan avatar
                                $inisial = !empty($w['nama']) ? strtoupper(substr($w['nama'], 0, 1)) : '?';
                            ?>
                            <tr>
                                <td class="text-secondary px-3 fw-medium"><?php echo $no++; ?></td>
                                <td>
                                    <div class="avatar-placeholder"><?php echo $inisial; ?></div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($w['nama']); ?></span>
                                </td>
                                <td>
                                    <span class="text-secondary font-monospace fw-semibold" style="letter-spacing: 0.5px;"><?php echo htmlspecialchars($w['nik']); ?></span>
                                </td>
                                <td class="text-secondary">
                                    <span class="d-inline-flex align-items-center">
                                        <i class="bi bi-envelope-fill me-2 text-neutral-400 small"></i> <?php echo htmlspecialchars($w['email']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="warga.php?hapus=<?php echo $w['id']; ?>" class="btn btn-sm btn-outline-danger shadow-sm px-3 rounded-2 fw-medium" title="Hapus Data Warga" onclick="return confirm('Apakah Anda yakin ingin menghapus akun warga ini?')">
                                        <i class="bi bi-trash3-fill me-1"></i> Hapus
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