<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: ../auth/login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Desa - Sukamaju</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="../assets/css/user.css"> <style>
        body { background: radial-gradient(circle at 50% 0%, #121026 0%, #070614 100%); color: white; }
        .main { margin-left: 260px; padding: 50px; }
        #mapUser { height: 500px; width: 100%; border-radius: 20px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <h2 class="fw-bold mb-4">Peta Desa Sukamaju</h2>
    <div class="card p-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px;">
        <div id="mapUser"></div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('mapUser').setView([-8.4500, 116.5000], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
</script>
</body>
</html>