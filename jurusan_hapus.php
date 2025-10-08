<?php
session_start();
if (!isset($_SESSION['login'])) { header("location:login.php"); exit; }
include 'config.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jurusan WHERE id='$id'");
header("location:jurusan_data.php");
?>
