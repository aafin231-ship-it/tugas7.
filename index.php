<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
</head>
<body>
    <h2>Data Jurusan</h2>
    <a href="tambah.php">+ Tambah Jurusan</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Jurusan</th>
            <th>Nama Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM jurusan");
        while ($row = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['kode_jurusan'] ?></td>
            <td><?= $row['nama_jurusan'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_jurusan'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id_jurusan'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

