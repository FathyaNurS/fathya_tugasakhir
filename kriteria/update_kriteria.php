<?php
include '../config/koneksi.php';

$id = $_POST['id_kriteria'];
$kode = $_POST['kode_kriteria'];
$nama = $_POST['nama_kriteria'];
$tipe = $_POST['tipe'];
$bobot = $_POST['bobot'];

$query = $koneksi->query("UPDATE kriteria SET 
              kode_kriteria = '$kode',
              nama_kriteria = '$nama',
              tipe = '$tipe',
              bobot = '$bobot'
            WHERE id_kriteria = $id");

if ($query) {
  header('Location: kriteria.php');
} else {
  echo "Gagal update data";
}
?>
