<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_jurusan'];
    $nama = $_POST['nama_jurusan'];

    $query = mysqli_query($koneksi, "INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES ('$kode', '$nama')");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal menambah data!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jurusan</title>
</head>
<body>
    <h2>Tambah Jurusan</h2>
    <form method="post">
        <label>Kode Jurusan:</label><br>
        <input type="text" name="kode_jurusan" required><br><br>

        <label>Nama Jurusan:</label><br>
        <input type="text" name="nama_jurusan" required><br><br>

        <input type="submit" name="simpan" value="Simpan">
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>

