<?php
$host = "sql312.infinityfree.com"; // Ganti XXX sesuai info MySQL Host dari cPanel
$user = "if0_39625631";           // Username MySQL kamu
$pass = "0i9hYDnzImJXls";            // Password MySQL kamu (saat buat DB)
$db   = "if0_39625631_budaya";    // Nama database yang kamu buat di cPanel

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
