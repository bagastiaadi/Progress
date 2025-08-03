<!DOCTYPE html>
<html>
<head>
    <title>Tambah Budaya</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>
    <h1>Form Tambah Budaya</h1>
    <form action="proses_tambah.php" method="post" enctype="multipart/form-data">
        <label>Nama Budaya:</label><br>
        <input type="text" name="nama"><br><br>

        <label>Daerah Asal:</label><br>
        <input type="text" name="daerah"><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="5" cols="40"></textarea><br><br>

        <label>Upload Gambar:</label><br>
        <input type="file" name="gambar"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
