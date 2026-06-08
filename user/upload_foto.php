<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

if(isset($_POST['upload'])){

    $id = $_SESSION['user']['id'];

    $namaFile = time()."_".$_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../uploads/profil/".$namaFile
    );

    mysqli_query(
        $conn,
        "UPDATE users SET foto='$namaFile' WHERE id='$id'"
    );

    $_SESSION['user']['foto'] = $namaFile;

    header("Location: profil.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Foto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow border-0">

<div class="card-body p-4">

<h3 class="mb-4">
Upload Foto Profil
</h3>

<form method="POST"
enctype="multipart/form-data">

<input type="file"
name="foto"
class="form-control mb-3"
accept="image/*"
required>

<button
type="submit"
name="upload"
class="btn btn-success">

Upload Foto

</button>

</form>

</div>

</div>

</div>

</body>
</html>