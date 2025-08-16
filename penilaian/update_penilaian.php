<?php
include '../config/koneksi.php';

$id_mobil = $_POST['id_mobil'];
$id_kriteria = $_POST['id_kriteria'];
$nilai = $_POST['nilai'];

// Hapus data penilaian lama untuk mobil ini
mysqli_query($koneksi, "DELETE FROM nilai_mobil WHERE id_mobil = '$id_mobil'");

// Simpan data penilaian baru
for ($i = 0; $i < count($id_kriteria); $i++) {
    $id_krit = $id_kriteria[$i];
    $val = $nilai[$i];

    mysqli_query($koneksi, "INSERT INTO nilai_mobil (id_mobil, id_kriteria, nilai) VALUES ('$id_mobil', '$id_krit', '$val')");
}

header("Location: penilaian.php");
?>
