<?php
require 'functions.php';
$movies = query("SELECT * FROM movies");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Daftar Movie</h1>

    <a href="tambah.php" class="add-movie-link">+ Tambah Data Movie</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Poster</th>
                    <th>Moviename</th>
                    <th>Jadwal</th>
                    <th>Ruangan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($movies)) : ?>
                <tr>
                    <td colspan="8" class="empty-state">Belum ada data movie</td>
                </tr>
            <?php else : ?>
                <?php $i = 1; ?>
                <?php foreach ($movies as $row) : ?>
                <tr>
                    <td><?= $i++; ?></td>

                    <td>
                        <img src="img/<?= htmlspecialchars($row['poster']); ?>" width="150">
                    </td>

                    <td><?= htmlspecialchars($row['MOVIE']); ?></td>
                    <td><?= htmlspecialchars($row['Jadwal']); ?></td>
                    <td><?= htmlspecialchars($row['Ruangan']); ?></td>

                    <!-- HARGA -->
                    <td>Rp <?= number_format($row['Harga'], 0, ',', '.'); ?></td>

                    <!-- STOK -->
                    <td>
                        <?php if ($row['stok'] > 0) : ?>
                            <?= $row['stok']; ?> tiket
                        <?php else : ?>
                            <span style="color:red; font-weight:bold;">Habis</span>
                        <?php endif; ?>
                    </td>

                    <!-- AKSI -->
                    <td>
                        <div class="action-buttons">
                            <a href="ubah.php?id=<?= $row['id']; ?>" class="btn-edit">Ubah</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>"
                               class="btn-delete"
                               onclick="return confirm('Yakin ingin menghapus data ini?');">
                               Hapus
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>