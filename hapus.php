<?php
include 'db/koneksi.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$query = "DELETE FROM budaya WHERE id=$id";
mysqli_query($conn, $query);

header("Location: index.php");
exit;
?>
