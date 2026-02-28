<?php
require 'functions.php';

/* CEK ID */
if (!isset($_GET["id"])) {
    echo "
    <script>
        alert('ID tidak ditemukan!');
        document.location.href = 'index.php';
    </script>
    ";
    exit;
}

$id = (int) $_GET["id"];
$data = query("SELECT * FROM movies WHERE id = $id");

if (empty($data)) {
    echo "
    <script>
        alert('Data tidak ditemukan!');
        document.location.href = 'index.php';
    </script>
    ";
    exit;
}

$sis = $data[0];

/* PROSES UPDATE */
if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil diubah!');
            document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah!');
            document.location.href = 'ubah.php?id=$id';
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Movie</title>
    <link rel="stylesheet" href="styleForm.css">
</head>
<body>

<div class="container">
    <h1>Ubah Movie</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $sis['id']; ?>">
        <input type="hidden" name="fotoLama" value="<?= $sis['poster']; ?>">

        <ul>
            <li>
                <label>Poster :</label><br>
                <img src="img/<?= $sis['poster']; ?>" width="120"><br><br>
                <input type="file" name="poster">
                <small>Kosongkan jika tidak ingin mengganti poster</small>
            </li>

            <li>
                <label>Moviename :</label>
                <input type="text" name="MOVIE" value="<?= $sis['MOVIE']; ?>" required>
            </li>

            <li>
                <label>Jadwal :</label>
                <input type="date" name="Jadwal" value="<?= $sis['Jadwal']; ?>" required>
            </li>

            <li>
                <label>Ruangan :</label>
                <input type="text" name="Ruangan" value="<?= $sis['Ruangan']; ?>" required>
            </li>

            <li>
                <label>Harga :</label>
                <input type="number" name="Harga" value="<?= $sis['Harga']; ?>" min="0" required>
            </li>

            <!-- STOK -->
            <li>
                <label>Stok Tiket :</label>
                <input type="number" name="stok" value="<?= $sis['stok']; ?>" min="0" required>
            </li>

            <li>
                <button type="submit" name="submit">Ubah Movie</button>
            </li>
        </ul>

        <a href="index.php">HOME</a>
    </form>
</div>

</body>
</html>