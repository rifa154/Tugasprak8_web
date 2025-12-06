<?php
require_once 'Novel.php';
$novel = new Novel();

$id = $_GET['id'];
$data = $novel->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $genre = $_POST['genre'];
    $deskripsi = $_POST['deskripsi'];

    $novel->update($id, $judul, $penulis, $genre, $deskripsi);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Edit Novel</title>
</head>
<body>

<h2>Edit Novel</h2>

<form method="POST">
    <input type="text" name="judul" value="<?= $data['judul'] ?>" required>
    <input type="text" name="penulis" value="<?= $data['penulis'] ?>" required>
    <input type="text" name="genre" value="<?= $data['genre'] ?>" required>
    <textarea name="deskripsi"><?= $data['deskripsi'] ?></textarea>

    <button type="submit" class="btn">Update</button>
    <a href="index.php" class="btn-delete">Batal</a>
</form>

</body>
</html>
