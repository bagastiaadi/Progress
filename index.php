<?php
include 'db/koneksi.php';
session_start();
if (!isset($_SESSION['role'])) {
    header("Location:login.php");
    exit;
}

$cari = '';
if (isset($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $sql = "SELECT * FROM budaya WHERE nama LIKE '%$cari%'";
} else {
    $sql = "SELECT * FROM budaya";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Budaya Indonesia</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>
    <h1>Daftar Budaya Indonesia</h1>
    <form method="GET" action="">
    <input type="text" name="cari" placeholder="Cari budaya..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
    <input type="submit" value="Cari">
</form>
<?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="tambah.php">Tambah Budaya</a>
<?php endif; ?>
<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Daerah</th>
        <th>Deskripsi</th>
        <th>Gambar</th>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <th>Aksi</th>
        <?php endif; ?>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['daerah'] . "</td>";
        echo "<td>" . $row['deskripsi'] . "</td>";
        echo "<td><img src='img/" . $row['gambar'] . "' width='100'></td>";

        if ($_SESSION['role'] === 'admin') {
            echo "<td>
                <a href='edit.php?id=" . $row['id'] . "'>Edit</a> |
                <a href='hapus.php?id=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus?');\">Hapus</a>
            </td>";
        }

        echo "</tr>";
    }
    ?>
</table>

    
<a href="logout.php">Logout</a>



</body>
</html>
