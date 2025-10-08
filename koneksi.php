<?php
$koneksi = mysqli_connect("localhost", "xiirpl3-17", "0081156647", "db_xiirpl3-17_1");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
