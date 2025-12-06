<?php
require_once 'Novel.php';
$novel = new Novel();

$id = $_GET['id'];
$data = $novel->getById($id);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Detail Novel</title>
</head>
<body>

<div class="detail-box">
    <img src="images/<?= $data['cover'] ?>" class="detail-cover">

    <h2><?= $data['judul'] ?></h2>
    <p><b>Penulis:</b> <?= $data['penulis'] ?></p>
    <p><b>Genre:</b> <?= $data['genre'] ?></p>

    <h4>Deskripsi:</h4>
    <p><?= $data['deskripsi'] ?></p>

    <a class="btn" href="index.php">Kembali</a>
</div>

</body>
</html>
