<?php
include "koneksi.php";
$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM jurusan WHERE id_jurusan='$id'");

if ($query) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus data!";
}
?>

