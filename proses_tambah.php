<?php
include 'db/koneksi.php';

$nama = $_POST['nama'];
$daerah = $_POST['daerah'];
$deskripsi = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];
$folder = "img/";

move_uploaded_file($tmp, $folder . $gambar);

$query = "INSERT INTO budaya (nama, daerah, deskripsi, gambar) 
          VALUES ('$nama', '$daerah', '$deskripsi', '$gambar')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal menyimpan data.";
}
?>
