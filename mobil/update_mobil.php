<?php
include '../config/koneksi.php';

$id     = $_POST['no_polisi'];
$tahun  = $_POST['tahun_pembuatan'];
$merk   = $_POST['merk_mobil'];
$tipe   = $_POST['tipe_mobil'];

$koneksi->query("UPDATE mobil SET tahun_pembuatan='$tahun', merk_mobil='$merk', tipe_mobil='$tipe' WHERE no_polisi='$id'");
header("Location: mobil.php");
?>
