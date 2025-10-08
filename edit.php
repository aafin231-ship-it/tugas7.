<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE id_jurusan='$id'");
$row = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $kode = $_POST['kode_jurusan'];
    $nama = $_POST['nama_jurusan'];

    $query = mysqli_query($koneksi, "UPDATE jurusan SET kode_jurusan='$kode', nama_jurusan='$nama' WHERE id_jurusan='$id'");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jurusan</title>
</head>
<body>
    <h2>Edit Jurusan</h2>
    <form method="post">
        <label>Kode Jurusan:</label><br>
        <input type="text" name="kode_jurusan" value="<?= $row['kode_jurusan'] ?>" required><br><br>

        <label>Nama Jurusan:</label><br>
        <input type="text" name="nama_jurusan" value="<?= $row['nama_jurusan'] ?>" required><br><br>

        <input type="submit" name="update" value="Update">
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>

