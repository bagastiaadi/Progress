<?php
include 'db/koneksi.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM budaya WHERE id=$id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Budaya</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>
    <h1>Edit Data Budaya</h1>
    <form action="proses_edit.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <label>Nama Budaya:</label><br>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

        <label>Daerah:</label><br>
        <input type="text" name="daerah" value="<?= $data['daerah'] ?>" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="4" cols="40"><?= $data['deskripsi'] ?></textarea><br><br>

        <label>Ganti Gambar (opsional):</label><br>
        <input type="file" name="gambar"><br>
        <small>Gambar sekarang: <?= $data['gambar'] ?></small><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
