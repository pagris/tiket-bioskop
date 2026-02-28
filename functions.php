<?php
// KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "bioskop");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// QUERY
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die(mysqli_error($conn));
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// TAMBAH 
function tambah($data) {
    global $conn;

    $poster = upload();
    if (!$poster) return false;

    $movie   = mysqli_real_escape_string($conn, $data["MOVIE"]);
    $Jadwal  = mysqli_real_escape_string($conn, $data["Jadwal"]);
    $Ruangan = mysqli_real_escape_string($conn, $data["Ruangan"]);
    $Harga   = (int) $data["Harga"];
    $stok    = (int) $data["stok"];

    $query = "INSERT INTO movies 
              (poster, MOVIE, Jadwal, Ruangan, Harga, stok)
              VALUES 
              ('$poster', '$movie', '$Jadwal', '$Ruangan', $Harga, $stok)";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// HAPUS
function hapus($id) {
    global $conn;
    $id = (int) $id;
    mysqli_query($conn, "DELETE FROM movies WHERE id = $id");
    return mysqli_affected_rows($conn);
}

// UBAH
function ubah($data) {
    global $conn;

    $id      = (int) $data["id"];
    $movie   = mysqli_real_escape_string($conn, $data["MOVIE"]);
    $Jadwal  = mysqli_real_escape_string($conn, $data["Jadwal"]);
    $Ruangan = mysqli_real_escape_string($conn, $data["Ruangan"]);
    $Harga   = (int) $data["Harga"];
    $stok    = (int) $data["stok"];
    $fotoLama = $data["fotoLama"];

    if ($_FILES['poster']['error'] === 4) {
        $poster = $fotoLama;
    } else {
        $poster = upload();
        if (!$poster) $poster = $fotoLama;
    }

    $query = "UPDATE movies SET
                poster  = '$poster',
                MOVIE   = '$movie',
                Jadwal  = '$Jadwal',
                Ruangan = '$Ruangan',
                Harga   = $Harga,
                stok    = $stok
              WHERE id = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// UPLOAD POSTER
function upload() {
    $namaFile = $_FILES['poster']['name'];
    $error    = $_FILES['poster']['error'];
    $tmpName  = $_FILES['poster']['tmp_name'];

    if ($error === 4) return false;

    $ekstensiValid = ['jpg','jpeg','png','webp'];
    $ekstensiFile  = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) return false;

    $namaFileBaru = uniqid() . '.' . $ekstensiFile;
    if (!is_dir('img')) mkdir('img', 0777, true);

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);
    return $namaFileBaru;
}
?>