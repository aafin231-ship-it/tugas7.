<?php
session_start();
if (!isset($_SESSION['login'])) { header("location:login.php"); exit; }
include 'config.php';
$data = mysqli_query($koneksi, "SELECT * FROM jurusan");
?>
<!DOCTYPE html>
<html>
<head><title>Data Jurusan</title></head>
<body>
    <h2>Data Jurusan</h2>
    <a href="jurusan_tambah.php">Tambah Jurusan</a><br><br>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Nama Jurusan</th><th>Keterangan</th><th>Aksi</th></tr>
        <?php while ($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama_jurusan']; ?></td>
            <td><?= $d['keterangan']; ?></td>
            <td>
                <a href="jurusan_edit.php?id=<?= $d['id']; ?>">Edit</a> | 
                <a href="jurusan_hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
