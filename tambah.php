<?php
require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil ditambahkan!');
            document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambahkan!');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Movie</title>
    <link rel="stylesheet" href="styleForm.css">
</head>
<body>

<div class="container">
    <h1>Tambah Movie</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label>Poster :</label>
                <input type="file" name="poster" required>
            </li>

            <li>
                <label>Moviename :</label>
                <input type="text" name="MOVIE" required>
            </li>

            <li>
                <label>Jadwal :</label>
                <input type="date" name="Jadwal" required>
            </li>

            <li>
                <label>Ruangan :</label>
                <input type="text" name="Ruangan" required>
            </li>

            <li>
                <label>Harga :</label>
                <input type="number" name="Harga" min="0" required>
            </li>

            <!--  STOK -->
            <li>
                <label>Stok Tiket :</label>
                <input type="number" name="stok" min="0" required>
            </li>

            <li>
                <button type="submit" name="submit">Tambah Movie</button>
            </li>
        </ul>

        <a href="index.php">HOME</a>
    </form>
</div>

</body>
</html>