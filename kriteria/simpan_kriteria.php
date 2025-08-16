<?php
include '../config/koneksi.php';

$tipe_mobil = $_POST['tipe_mobil'];
$mesin = $_POST['mesin'];
$body = $_POST['body'];
$oli = $_POST['oli'];
$instrumen = $_POST['instrumen'];
$interior = $_POST['interior'];

$query = $koneksi->query("INSERT INTO kriteria (
    tipe_mobil, mesin, body, oli, instrumen, interior
) VALUES (
    '$tipe_mobil', '$mesin', '$body', '$oli', '$instrumen', '$interior'
)");

if ($query) {
    header('Location: kriteria.php');
} else {
    echo "Gagal menyimpan data: " . $koneksi->error;
}
?>
