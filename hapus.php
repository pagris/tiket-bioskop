<?php
require 'functions.php';

$id = $_GET["id"];
$status = hapus($id) > 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Data</title>
    <meta http-equiv="refresh" content="2;url=index.php">
</head>
<body style="
    margin:0;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f2f2f2;
    font-family:Arial, sans-serif;
">

    <div style="
        padding:30px 45px;
        border-radius:10px;
        text-align:center;
        background:#ffffff;
        box-shadow:0 5px 15px rgba(0,0,0,0.2);
        border-top:6px solid <?= $status ? '#00ccff' : '#000000' ?>;
    ">
        <h3 style="
            margin:0 0 10px;
            color:<?= $status ? '#00ccff' : '#000000' ?>;
        ">
            <?= $status ? 'Data Berhasil Dihapus!' : 'Data Gagal Dihapus!' ?>
        </h3>

        <p style="
            margin:0;
            font-size:14px;
            color:#555;
        ">
            Anda akan dialihkan ke halaman utama...
        </p>
    </div>

</body>
</html>