<?php
require_once 'Novel.php';
$novel = new Novel();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $genre = $_POST['genre'];
    $deskripsi = $_POST['deskripsi'];

    $cover = $_FILES['cover']['name'];
    move_uploaded_file($_FILES['cover']['tmp_name'], "images/" . $cover);

    $novel->create($judul, $penulis, $genre, $deskripsi, $cover);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tambah Novel</title>
</head>

<body>
<h2>Tambah Novel</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="judul" placeholder="Judul" required>
    <input type="text" name="penulis" placeholder="Penulis" required>
    <input type="text" name="genre" placeholder="Genre" required>
    <textarea name="deskripsi" placeholder="Deskripsi..."></textarea>
    <input type="file" name="cover" required>

    <button type="submit" class="btn">Simpan</button>
    <a href="index.php" class="btn-delete">Batal</a>
</form>
</body>
</html>
