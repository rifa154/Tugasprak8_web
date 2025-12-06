<?php
require_once 'novel.php';
$novel = new Novel();
$data = $novel->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Daftar Novel</title>
</head>
<body>

<h1>📚 Rekomendasi Novel Fizzo</h1>
<a class="btn" href="create.php">+ Tambah Novel</a>

<div class="grid">
<?php while ($row = $data->fetch_assoc()): ?>
    <div class="card">
        <img src="images/<?= $row['cover'] ?>" class="cover">
        <h3><?= $row['judul'] ?></h3>
        <p><b>Penulis:</b> <?= $row['penulis'] ?></p>

        <a class="btn" href="noveldetail.php?id=<?= $row['id'] ?>">Detail</a>
        <a class="btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="btn-delete" href="delete.php?id=<?= $row['id'] ?>">Hapus</a>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
