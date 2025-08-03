<?php
include 'db/koneksi.php';

$id       = $_POST['id'];
$nama     = $_POST['nama'];
$daerah   = $_POST['daerah'];
$deskripsi= $_POST['deskripsi'];

$query = "SELECT gambar FROM budaya WHERE id=$id";
$result = mysqli_query($conn, $query);
$oldData = mysqli_fetch_assoc($result);
$gambar = $oldData['gambar'];

// Jika user upload gambar baru
if ($_FILES['gambar']['name'] != '') {
    $gambar = basename($_FILES['gambar']['name']);
    $target = "img/" . $gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
}

$update = "UPDATE budaya SET 
            nama='$nama', 
            daerah='$daerah', 
            deskripsi='$deskripsi', 
            gambar='$gambar'
           WHERE id=$id";
mysqli_query($conn, $update);

header("Location: index.php");
exit;
?>
