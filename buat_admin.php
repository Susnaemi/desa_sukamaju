<?php
include "config/koneksi.php";

echo "<h3>--- DIAGNOSIS DATABASE ---</h3>";

// 1. Cek apakah koneksi database berhasil
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
} else {
    echo "✅ Koneksi ke database berhasil.<br>";
}

// 2. Cek apakah tabel 'users' benar-benar ada dan intip kolomnya
$check_structure = mysqli_query($conn, "DESCRIBE users");

if (!$check_structure) {
    echo "❌ Gagal membaca struktur tabel 'users': " . mysqli_error($conn) . "<br>";
    echo "Penyebab: Bisa jadi nama tabel di database bukan 'users', atau database-nya kosong/salah nama.<br>";
} else {
    echo "✅ Tabel 'users' ditemukan! Berikut adalah kolom yang ada di database kamu saat ini:<br>";
    echo "<ul>";
    $kolom_nik_ada = false;
    while ($row = mysqli_fetch_assoc($check_structure)) {
        echo "<li>Kolom: <b>" . $row['Field'] . "</b> (Tipe: " . $row['Type'] . ")</li>";
        if ($row['Field'] == 'nik') {
            $kolom_nik_ada = true;
        }
    }
    echo "</ul>";

    // 3. Jika kolom NIK ada, langsung eksekusi insert
    if ($kolom_nik_ada) {
        $nik = "1234567890";
        $nama = "Admin Tomy";
        $email = "admin@desa.com";
        $password = password_hash("admin123", PASSWORD_DEFAULT); 
        $role = "admin";

        $query = mysqli_query($conn, "INSERT INTO users (nik, nama, email, password, role) VALUES ('$nik', '$nama', '$email', '$password', '$role')");

        if ($query) {
            echo "🎉 <b>SUKSES!</b> Akun admin baru berhasil dibuat!<br>Email: <b>admin@desa.com</b><br>Password: <b>admin123</b>";
        } else {
            echo "❌ Gagal insert data: " . mysqli_error($conn);
        }
    } else {
        echo "❌ <b>ERROR:</b> Kolom 'nik' ternyata MEMANG TIDAK ADA di tabel 'users' database ini. Silakan tambahkan dulu lewat phpMyAdmin.";
    }
}
?>