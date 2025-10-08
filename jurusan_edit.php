<?php
session_start();
if (!isset($_SESSION['login'])) { header("location:login.php"); exit; }
include 'config.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_jurusan'];
    $ket = $_POST['keterangan'];
    mysqli_query($koneksi, "UPDATE jurusan SET nama_jurusan='$nama', keterangan='$ket' WHERE id='$id'");
    header("location:jurusan_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Jurusan</title></head>
<body>
    <h2>Edit Jurusan</h2>
    <form method="post">
        Nama Jurusan:<br>
        <input type="text" name="nama_jurusan" value="<?= $d['nama_jurusan']; ?>"><br><br>
        Keterangan:<br>
        <textarea name="keterangan"><?= $d['keterangan']; ?></textarea><br><br>
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
