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

<title>Edit Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f7fb;
    font-family:'Segoe UI',sans-serif;
}

.card-edit{
    max-width:700px;
    margin:auto;
    margin-top:50px;
    border:none;
    border-radius:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.card-header{
    background:#198754;
    color:white;
    border-radius:25px 25px 0 0 !important;
    padding:20px;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.btn{
    border-radius:12px;
}
</style>

</head>
<body>

<div class="container">

<div class="card card-edit">

<div class="card-header">
    <h3>Edit Profil</h3>
</div>

<div class="card-body">

<form action="update_profil.php" method="POST">

<input type="hidden" name="id"
value="<?= $user['id'] ?>">

<div class="mb-3">
<label class="form-label">NIK</label>
<input type="text"
class="form-control"
value="<?= $user['nik'] ?>"
readonly>
</div>

<div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input type="text"
name="nama"
class="form-control"
value="<?= $user['nama'] ?>"
required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email"
name="email"
class="form-control"
value="<?= $user['email'] ?>"
required>
</div>

<div class="mb-3">
<label class="form-label">Alamat</label>
<textarea
name="alamat"
class="form-control"
rows="4"
required><?= $user['alamat'] ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Jenis Kelamin</label>

<select
name="jenis_kelamin"
class="form-control">

<option value="Laki-laki"
<?= ($user['jenis_kelamin']=='Laki-laki') ? 'selected' : '' ?>>
Laki-laki
</option>

<option value="Perempuan"
<?= ($user['jenis_kelamin']=='Perempuan') ? 'selected' : '' ?>>
Perempuan
</option>

</select>
</div>

<button type="submit"
class="btn btn-success">

💾 Simpan Perubahan

</button>

<a href="profil.php"
class="btn btn-secondary">

← Kembali

</a>

</form>

</div>
</div>

</div>

</body>
</html>