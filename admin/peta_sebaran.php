<?php
// 1. Jalankan session wajib di paling atas
session_start();

// 2. Aktifkan pelacak error untuk berjaga-jaga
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

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Sebaran Pengaduan - Admin</title>
    
    <!-- Bootstrap 5.3.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Leaflet Peta CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    
    <!-- Google Fonts Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #0f172a;
        }

        /* MAIN CONTENT AREA - Menyesuaikan lebar Sidebar Fixed (280px) */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
            width: calc(100% - 280px);
            background-color: #f8fafc;
        }

        /* TOPBAR BANNER */
        .admin-topbar {
            background: white;
            border-radius: 16px;
            padding: 25px 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.01);
            border: 1px solid #f1f5f9;
            margin-bottom: 30px;
        }

        /* CONTAINER BOX PUTIH PETA */
        .map-container-wrapper {
            background: white;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid #edf2f7;
            box-shadow: 0 4px 25px rgba(0,0,0,0.01);
        }

        /* ID CONTAINER PETA USER STYLE */
        #mapUser {
            height: 550px; 
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
            outline: none;
        }

        /* Custom style untuk popup peta biar rapi */
        .leaflet-popup-content-wrapper {
            border-radius: 10px;
            padding: 5px;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <!-- Memanggil file komponen sidebar admin -->
        <?php include 'sidebar.php'; ?>

        <!-- AREA KONTEN UTAMA -->
        <div class="main-content">
            
            <!-- TOPBAR HEADER -->
            <div class="admin-topbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                        <i class="bi bi-map-fill fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold m-0 text-dark">Peta Sebaran Pengaduan</h4>
                        <small class="text-muted">Visualisasi titik lokasi laporan masuk dari warga secara Real-Time.</small>
                    </div>
                </div>
                <div>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small fw-bold">
                        Admin: <span class="text-primary"><?php echo htmlspecialchars($_SESSION['user']['nama'] ?? 'Admin Tomy'); ?></span>
                    </span>
                </div>
            </div>

            <!-- CONTAINER BOX PUTIH TEMPAT PETA -->
            <div class="map-container-wrapper">
                <div id="mapUser"></div>
            </div>

        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Library Leaflet Peta JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            try {
                // 1. Set titik koordinat awal peta secara umum dulu
                var map = L.map('mapUser').setView([-8.4500, 116.5000], 10);

                // 2. Load OpenStreetMap Layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                // 3. Array penampung semua koordinat marker baru untuk auto-zoom
                var markersArray = [];

                // 4. Ambil langsung data koordinat pengaduan dari database
                <?php
                $query_map = mysqli_query($conn, "SELECT * FROM pengaduan WHERE latitude IS NOT NULL AND longitude IS NOT NULL AND latitude != '' AND latitude != '0'");
                
                if ($query_map && mysqli_num_rows($query_map) > 0) {
                    while($m = mysqli_fetch_assoc($query_map)) {
                        // Konversi data agar aman dari karakter aneh javascript
                        $judul = addslashes($m['judul']);
                        $isi = addslashes($m['isi']);
                        $foto = addslashes($m['foto'] ?? '');
                        $status = trim(strtolower($m['status'] ?? 'diajukan'));
                        $lat = $m['latitude'];
                        $lng = $m['longitude'];

                        // Penentuan dinamis warna badge status di sisi admin
                        $badge_color = "bg-warning text-dark"; // Default diajukan
                        if($status == "diproses") $badge_color = "bg-primary text-white";
                        if($status == "selesai") $badge_color = "bg-success text-white";
                        if($status == "ditolak") $badge_color = "bg-danger text-white";
                ?>
                        // 5. Siapkan konten popup mewah ala halaman user
                        var popupContent = `
                            <div style="font-family: 'Segoe UI', sans-serif; min-width: 190px;">
                                <h6 class="fw-bold m-0 text-primary" style="font-size: 14px; text-transform: capitalize;"><?php echo $judul; ?></h6>
                                <hr class="my-1">
                                <p class="m-0 text-secondary mb-2" style="font-size: 12px; max-height: 80px; overflow-y:auto;"><?php echo $isi; ?></p>
                                
                                <?php if(!empty($foto)): ?>
                                    <div class="text-center mb-2">
                                        <!-- Path diarahkan naik satu folder ke folder uploads umum -->
                                        <img src="../uploads/<?php echo $foto; ?>" style="width: 100%; max-height: 95px; object-fit: cover; border-radius: 5px;" class="border shadow-sm">
                                    </div>
                                <?php endif; ?>
                                
                                <span class="badge <?php echo $badge_color; ?> d-block text-center text-uppercase" style="font-size: 10px; padding: 5px; border-radius: 4px;">
                                    Status: <?php echo $status; ?>
                                </span>
                            </div>
                        `;

                        // 6. Bikin marker, masukkan ke peta, dan pasang popup mewahnya
                        var markerLocation = [<?php echo $lat; ?>, <?php echo $lng; ?>];
                        L.marker(markerLocation).addTo(map).bindPopup(popupContent);
                        
                        // Simpan lokasi koordinat ke dalam array javascript
                        markersArray.push(markerLocation);
                <?php 
                    }
                } 
                ?>

                // 7. JURUS AUTO CENTER & AUTO ZOOM SINKRON DATA WARGA
                if (markersArray.length > 0) {
                    var bounds = new L.LatLngBounds(markersArray);
                    map.fitBounds(bounds, { padding: [60, 60] });
                }

                // 8. Tweak bypass bug layout agar render peta tidak terpotong abu-abu
                setTimeout(function(){ 
                    map.invalidateSize(); 
                }, 300);

            } catch (error) {
                console.error("Gagal meload map sebaran admin: ", error);
            }
        });
    </script>
</body>
</html>