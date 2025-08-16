<?php
include '../config/koneksi.php';
$id_mobil = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM nilai_mobil WHERE id_mobil = '$id_mobil'");
header("Location: penilaian.php");
?>
