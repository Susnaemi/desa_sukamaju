<?php

session_start();

include '../config/koneksi.php';



// Proteksi halaman user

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



if (isset($_POST['kirim'])) {

    // GANTI CARA PENULISAN INI DI KODE ASLIMU:
$jenis_surat = mysqli_real_escape_string($conn, $_POST['jenis_surat'] ?? '');
$keterangan = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');
$sub_tujuan_pengantar = mysqli_real_escape_string($conn, $_POST['sub_tujuan_pengantar'] ?? '');

   

    if (empty($jenis_surat) || empty($keterangan)) {

        $error_message = "Jenis surat dan alasan keperluan wajib diisi!";

    } else {

        $target_dir = "../uploads/berkas/";

        if (!file_exists($target_dir)) {

            mkdir($target_dir, 0777, true);

        }



        $upload_ok      = true;

        $nama_ktp       = "";

        $nama_kk        = "";

        $nama_pengantar = "";

        $nama_usaha     = "";



        // Fungsi Mesin Upload Berkas Standar Aman

        function uploadBerkas($file, $prefix, $target_dir, &$error_msg, &$upload_ok) {

            if (!isset($file) || $file['error'] != 0) return "";

           

            $nama_asli = $file['name'];

            $ukuran    = $file['size'];

            $tmp       = $file['tmp_name'];

            $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

           

            if (!in_array($ekstensi, ["jpg", "jpeg", "png", "pdf"])) {

                $error_msg = "Format salah! Hanya menerima dokumen gambar (JPG/PNG) atau PDF.";

                $upload_ok = false; return "";

            }

            if ($ukuran > 2 * 1024 * 1024) {

                $error_msg = "Ukuran file terlalu besar! Maksimal batas file adalah 2MB.";

                $upload_ok = false; return "";

            }

           

            $nama_baru = time() . "_" . $prefix . "_" . bin2hex(random_bytes(3)) . "." . $ekstensi;

            if (move_uploaded_file($tmp, $target_dir . $nama_baru)) {

                return $nama_baru;

            } else {

                $error_msg = "Gagal mengunggah berkas ke server desa.";

                $upload_ok = false; return "";

            }

        }



        // 1. VALIDASI BERKAS UTAMA (Berlaku untuk semua jenis surat)

        $nama_ktp       = uploadBerkas($_FILES['berkas_ktp'], 'ktp', $target_dir, $error_message, $upload_ok);

        $nama_kk        = uploadBerkas($_FILES['berkas_kk'], 'kk', $target_dir, $error_message, $upload_ok);

        $nama_pengantar = uploadBerkas($_FILES['berkas_pengantar'], 'rt_rw', $target_dir, $error_message, $upload_ok);



        if ($upload_ok && (empty($nama_ktp) || empty($nama_kk) || empty($nama_pengantar))) {

            $error_message = "KTP, KK, dan Surat Pengantar RT/RW wajib diunggah!";

            $upload_ok = false;

        }



        // 2. VALIDASI BERKAS TAMBAHAN KHUSUS (Hanya jika memilih SKU)

        if ($upload_ok && $jenis_surat == "Surat Keterangan Usaha") {

            $nama_usaha = uploadBerkas($_FILES['berkas_usaha'], 'usaha', $target_dir, $error_message, $upload_ok);

            if (empty($nama_usaha)) {

                $error_message = "Untuk permohonan SKU, wajib melampirkan Foto Tempat/Bukti Usaha!";

                $upload_ok = false;

            }

        }



        // 3. VALIDASI INPUT KHUSUS (Hanya jika memilih Surat Pengantar)

        if ($upload_ok && $jenis_surat == "Surat Pengantar" && empty($sub_tujuan_pengantar)) {

            $error_message = "Untuk Surat Pengantar, silakan pilih sub-tujuan instansi terlebih dahulu!";

            $upload_ok = false;

        }



        // JIKA SEMUA VALIDASI LOLOS, SIMPAN KE DATABASE

        if ($upload_ok) {

            $query = "INSERT INTO permohonan_surat (user_id, jenis_surat, sub_tujuan_pengantar, keterangan, status, berkas_ktp, berkas_kk, berkas_pengantar, berkas_usaha)

                      VALUES ('$user_id', '$jenis_surat', '$sub_tujuan_pengantar', '$keterangan', 'Pending', '$nama_ktp', '$nama_kk', '$nama_pengantar', '$nama_usaha')";

           

            if (mysqli_query($conn, $query)) {

                $success_message = "Permohonan surat berhasil dikirim! Berkas Anda akan segera diperiksa.";

            } else {

                $error_message = "Gagal menyimpan data: " . mysqli_error($conn);

            }

        }

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Layanan Surat Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/user.css">

    <style>

        body { background-color: #f6f9fc; font-family: 'Segoe UI', sans-serif; }

        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        .box-upload-wajib { background-color: #fff; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; }

        .box-upload-khusus { background-color: #eef2ff; border: 1px dashed #4f46e5; border-radius: 8px; padding: 15px; }

    </style>

</head>

<body>

<?php
$current_page = basename($_SERVER['PHP_SELF']);
include 'sidebar.php';
?>

<div class="main">

    <div class="container mt-5 mb-5">

        <div class="row g-4"> 

            <!-- PANEL SEBELAH KIRI: FORMULIR DINAMIS -->

            <div class="col-lg-5">

                <div class="card card-custom p-4 bg-white">

                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>Pengajuan Surat</h5>

                    <p class="text-muted small mb-4">Pilih jenis surat dan penuhi berkas yang diminta sistem.</p>      

                    <?php if(!empty($error_message)): ?>

                        <div class="alert alert-danger p-2 small"><?= $error_message; ?></div>

                    <?php endif; ?>

                    <?php if(!empty($success_message)): ?>

                        <div class="alert alert-success p-2 small"><?= $success_message; ?></div>

                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                      

                        <!-- 1. Pilihan 3 Jenis Surat Utama -->

                        <div class="mb-3">

                            <label class="form-label small fw-bold">Pilih Layanan Surat</label>

                            <select name="jenis_surat" id="jenis_surat" class="form-select" required>

                                <option value="" selected disabled>-- Pilih Surat --</option>

                                <option value="Surat Domisili">Surat Keterangan Domisili</option>

                                <option value="Surat Keterangan Usaha">Surat Keterangan Usaha (SKU)</option>

                                <option value="Surat Pengantar">Surat Pengantar</option>

                            </select>

                        </div>

                        <!-- 2. Sub-Tujuan Khusus untuk Surat Pengantar (Dinamis JavaScript) -->

                        <div id="box_sub_pengantar" class="mb-3 d-none">

                            <label class="form-label small fw-bold text-primary">Tujuan Instansi Surat Pengantar</label>

                            <select name="sub_tujuan_pengantar" id="sub_tujuan_pengantar" class="form-select border-primary">

                                <option value="" selected disabled>-- Pilih Tujuan Surat Pengantar --</option>

                                <option value="Pembuatan SKCK (Polsek/Polres)">Pembuatan SKCK (Polsek/Polres)</option>

                                <option value="Pengantar Nikah (KUA/Pencatatan Sipil)">Pengantar Nikah (KUA/Pencatatan Sipil)</option>

                                <option value="Pengurusan KTP / KK (Kecamatan/Dukcapil)">Pengurusan KTP / KK (Kecamatan)</option>

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label small fw-bold">Alasan / Maksud Keperluan</label>

                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Untuk melamar kerja di PT. Maju Jaya..." required></textarea>

                        </div>

                        <!-- 3. AREA UPLOAD BERKAS SESUAI SYARAT -->

                        <div class="mb-4">

                            <label class="form-label small fw-bold text-secondary mb-2"><i class="bi bi-paperclip"></i> Lampiran Dokumen Persyaratan</label>

                            <!-- Blok Berkas Umum (Selalu Wajib Muncul) -->

                            <div class="box-upload-wajib mb-3">

                                <div class="mb-2">

                                    <label class="form-label text-muted small m-0">Foto / Scan KTP Asli <span class="text-danger">*</span></label>

                                    <input type="file" name="berkas_ktp" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>

                                </div>

                                <div class="mb-2">

                                    <label class="form-label text-muted small m-0">Scan Kartu Keluarga (KK) <span class="text-danger">*</span></label>

                                    <input type="file" name="berkas_kk" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>

                                </div>

                                <div>

                                    <label class="form-label text-muted small m-0">Surat Pengantar RT / RW <span class="text-danger">*</span></label>

                                    <input type="file" name="berkas_pengantar" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>

                                </div>

                            </div>

                            <!-- Blok Berkas Khusus SKU (Dinamis JavaScript) -->

                            <div id="box_upload_sku" class="box-upload-khusus d-none">

                                <label class="form-label text-primary fw-bold small m-0"><i class="bi bi-camera-fill"></i> Foto Tempat Usaha / Bukti Nota Dagang <span class="text-danger">*</span></label>

                                <p class="text-muted" style="font-size: 11px;">Wajib mengunggah foto fisik lokasi usaha Anda sebagai bukti konfirmasi lapangan.</p>

                                <input type="file" name="berkas_usaha" id="input_berkas_usaha" class="form-control form-control-sm border-primary" accept=".jpg,.jpeg,.png,.pdf">

                            </div>

                        </div>

                        <button type="submit" name="kirim" class="btn btn-primary w-100 fw-bold">KIRIM PERMOHONAN</button>

                    </form>

                </div>

            </div>

            <!-- PANEL SEBELAH KANAN: TRACKING STATUS DATA -->

            <div class="col-lg-7">

                <div class="card card-custom p-4 bg-white">

                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan</h5>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle small">

                            <thead class="table-light">

                                <tr>

                                    <th>Detail Surat</th>

                                    <th>Keterangan Keperluan</th>

                                    <th class="text-center">Status</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $res = mysqli_query($conn, "SELECT * FROM permohonan_surat WHERE user_id='$user_id' ORDER BY id DESC");

                                if (mysqli_num_rows($res) == 0) {

                                    echo '<tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat permohonan.</td></tr>';

                                }

                                while ($row = mysqli_fetch_assoc($res)) {

                                    $status_lower = strtolower($row['status']);

                                   

                                    // Logika Pewarnaan Badge Dinamis Sisi User

                                    $badge_status = "bg-warning text-dark"; // Default: Pending / Diajukan

                                    if ($status_lower == 'diproses') {

                                        $badge_status = "bg-primary text-white";

                                    } elseif (in_array($status_lower, ['selesai', 'siap diambil'])) {

                                        $badge_status = "bg-success text-white";

                                    } elseif ($status_lower == 'ditolak') {

                                        $badge_status = "bg-danger text-white";

                                    }

                                ?>

                                <tr>

                                    <td>

                                        <span class="fw-bold text-dark"><?= $row['jenis_surat']; ?></span>

                                        <?php if(!empty($row['sub_tujuan_pengantar'])): ?>

                                            <br><small class="text-primary fw-semibold">(Untuk: <?= $row['sub_tujuan_pengantar']; ?>)</small>

                                        <?php endif; ?>

                                        <div class="d-flex gap-1 mt-1 flex-wrap" style="font-size: 10px;">

                                            <?php if(!empty($row['berkas_ktp'])): ?><span class="badge bg-light text-dark border">KTP</span><?php endif; ?>

                                            <?php if(!empty($row['berkas_kk'])): ?><span class="badge bg-light text-dark border">KK</span><?php endif; ?>

                                            <?php if(!empty($row['berkas_pengantar'])): ?><span class="badge bg-light text-dark border">Pengantar RT</span><?php endif; ?>

                                            <?php if(!empty($row['berkas_usaha'])): ?><span class="badge bg-indigo text-primary border border-primary-subtle">Foto Usaha</span><?php endif; ?>

                                        </div>

                                    </td>

                                    <td class="text-muted">

                                        <?= htmlspecialchars($row['keterangan']); ?>

                                        <!-- NOTIFIKASI BLOK MERAH TEPAT DI BAWAH ALASAN (MUNCUL JIKA DITOLAK) -->

                                        <?php if ($status_lower == 'ditolak' && !empty($row['keterangan_tolak'])): ?>

                                            <div class="mt-2 p-2 bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded" style="font-size: 11.5px;">

                                                <span class="fw-bold d-block text-uppercase text-danger mb-1" style="font-size: 10px;">

                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Alasan Berkas Ditolak Admin:

                                                </span>

                                                <div class="bg-white p-2 text-dark rounded border border-light small fw-medium">

                                                    "<?= htmlspecialchars($row['keterangan_tolak']); ?>"

                                                </div>

                                                <span class="d-block text-muted mt-1" style="font-size: 10px; font-style: italic;">

                                                    *Silakan upload ulang permohonan baru dengan berkas revisi yang benar.

                                                </span>

                                            </div>

                                        <?php endif; ?>

                                    </td>

                                    <td class="text-center">

                                        <span class="badge <?= $badge_status; ?> text-capitalize px-2.5 py-1.5 rounded-pill"><?= $row['status']; ?></span>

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



    <!-- ENGINE JAVASCRIPT VALIDASI INTERAKTIF -->

    <script>

        const selectSurat      = document.getElementById('jenis_surat');

        const boxSubPengantar  = document.getElementById('box_sub_pengantar');

        const selectSubTujuan  = document.getElementById('sub_tujuan_pengantar');

        const boxUploadSku     = document.getElementById('box_upload_sku');

        const inputBerkasUsaha = document.getElementById('input_berkas_usaha');



        selectSurat.addEventListener('change', function() {

            const value = this.value;



            // Logika 1: Kondisional Surat Pengantar

            if (value === "Surat Pengantar") {

                boxSubPengantar.classList.remove('d-none');

                selectSubTujuan.setAttribute('required', 'required');

            } else {

                boxSubPengantar.classList.add('d-none');

                selectSubTujuan.removeAttribute('required');

                selectSubTujuan.value = "";

            }



            // Logika 2: Kondisional Surat Keterangan Usaha (SKU)

            if (value === "Surat Keterangan Usaha") {

                boxUploadSku.classList.remove('d-none');

                inputBerkasUsaha.setAttribute('required', 'required');

            } else {

                boxUploadSku.classList.add('d-none');

                inputBerkasUsaha.removeAttribute('required');

                inputBerkasUsaha.value = "";

            }

        });

    </script>

</body>

</html> 