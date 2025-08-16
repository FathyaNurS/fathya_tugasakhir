<?php
include '../config/koneksi.php';
$id = $_GET['id'];

$query = $koneksi->query("DELETE FROM kriteria WHERE id_kriteria = $id");

if ($query) {
  header('Location: kriteria.php');
} else {
  echo "Gagal menghapus data";
}
?>
