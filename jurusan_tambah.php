<?php
session_start();
if (!isset($_SESSION['login'])) { header("location:login.php"); exit; }
include 'config.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_jurusan'];
    $ket = $_POST['keterangan'];
    mysqli_query($koneksi, "INSERT INTO jurusan (nama_jurusan, keterangan) VALUES ('$nama','$ket')");
    header("location:jurusan_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Jurusan</title></head>
<body>
    <h2>Tambah Jurusan</h2>
    <form method="post">
        Nama Jurusan:<br><input type="text" name="nama_jurusan" required><br><br>
        Keterangan:<br><textarea name="keterangan"></textarea><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
