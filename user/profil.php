<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user']['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Profil Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../assets/css/user.css">
<style>

body{
    background:#f4f7fb;
    font-family:'Segoe UI',sans-serif;
}

.profile-wrapper{
    max-width:1000px;
    margin:40px auto;
    margin-left:320px;
}

.profile-card{
    background:white;
    border:none;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.profile-header{
    background:linear-gradient(135deg,#198754,#0ea5e9);
    padding:50px;
    text-align:center;
    color:white;
}

.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:white;
    color:#198754;
    font-size:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:auto;
    margin-bottom:20px;
}

.profile-header h2{
    font-weight:700;
}

.profile-body{
    padding:40px;
}

.info-box{
    background:#f8fafc;
    border-radius:18px;
    padding:20px;
    margin-bottom:15px;
}

.label{
    color:#888;
    font-size:13px;
    margin-bottom:5px;
}

.value{
    font-size:17px;
    font-weight:600;
    color:#222;
}

.btn-premium{
    border:none;
    border-radius:15px;
    padding:12px 25px;
    font-weight:600;
}

</style>
</head>

<body>

<?php
$current_page = basename($_SERVER['PHP_SELF']);
include 'sidebar.php';
?>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    <?= $_SESSION['success']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="container profile-wrapper">

    <div class="profile-card">

        <div class="profile-header">

            <div class="avatar">

<?php if(!empty($user['foto'])): ?>

<img src="../uploads/profil/<?= $user['foto'] ?>"
     style="
        width:120px;
        height:120px;
        border-radius:50%;
        object-fit:cover;
     ">

<?php else: ?>

<i class="bi bi-person-fill"></i>

<?php endif; ?>

</div>

            <h2>
                <?= htmlspecialchars($user['nama']) ?>
            </h2>

            <p class="mb-0">
                <?= htmlspecialchars($user['email']) ?>
            </p>

        </div>

        <div class="profile-body">

            <div class="row">

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">NIK</div>
                        <div class="value">
                            <?= htmlspecialchars($user['nik']) ?>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">Nama Lengkap</div>
                        <div class="value">
                            <?= htmlspecialchars($user['nama']) ?>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">Email</div>
                        <div class="value">
                            <?= htmlspecialchars($user['email']) ?>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">Jenis Kelamin</div>
                        <div class="value">
                            <?= htmlspecialchars($user['jenis_kelamin']) ?>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">Role Akun</div>
                        <div class="value">
                            <?= ucfirst($user['role']) ?>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">
                        <div class="label">Bergabung Sejak</div>
                        <div class="value">
                            <?= date('d F Y', strtotime($user['created_at'])) ?>
                        </div>
                    </div>

                </div>

                <div class="col-12">

                    <div class="info-box">
                        <div class="label">Alamat</div>
                        <div class="value">
                            <?= htmlspecialchars($user['alamat']) ?>
                        </div>
                    </div>

                </div>

            </div>

            <div class="mt-4 d-flex gap-3">

                <a href="edit_profil.php"
                class="btn btn-success btn-premium">

                    <i class="bi bi-pencil-square"></i>
                    Edit Profil

                </a>

                <a href="upload_foto.php"
                class="btn btn-warning btn-premium">
                   
                    <i class="bi bi-camera"></i>
                    Upload Foto
                </a>

                <a href="ganti_password.php"
                class="btn btn-primary btn-premium">

                    <i class="bi bi-key"></i>
                    Ganti Password

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>