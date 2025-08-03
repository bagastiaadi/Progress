<?php
session_start();
$kode = $_POST['kode_admin'];

// Ganti ini sesuai kebutuhan
$kodeBenar = "admin123";

if ($kode === $kodeBenar) {
    $_SESSION['role'] = 'admin';
    header("Location: index.php");
    exit;
} else {
    echo "Kode salah. <a href='verifikasi_admin.php'>Coba lagi</a>";
}
