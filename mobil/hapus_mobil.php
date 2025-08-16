<?php
include '../config/koneksi.php';

// Ambil ID mobil dari parameter GET
$id = intval($_GET['id']); // pastikan integer untuk keamanan

// Hapus nilai yang berkaitan terlebih dahulu
mysqli_query($koneksi, "DELETE FROM nilai_mobil WHERE id_mobil = $id");

// Hapus data mobil
mysqli_query($koneksi, "DELETE FROM mobil WHERE id_mobil = $id");

// Redirect kembali
header("Location: mobil.php");
exit;
?>
