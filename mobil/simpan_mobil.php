<?php
include '../config/koneksi.php';

$no_polisi = trim($_POST['no_polisi']);
$tahun     = (int) $_POST['tahun_pembuatan'];
$merk      = trim($_POST['merk_mobil']);
$tipe      = trim($_POST['tipe_mobil']);

// Validasi tahun
if ($tahun < 2010 || $tahun > 2025) {
    echo "<script>
        alert('Tahun pembuatan tidak valid. Masukkan tahun antara 2010 dan 2025.');
        window.location='tambah_mobil.php';
    </script>";
    exit;
}

// Cek apakah No Polisi sudah ada
$cek = $koneksi->prepare("SELECT id_mobil FROM mobil WHERE no_polisi = ?");
$cek->bind_param("s", $no_polisi);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo "<script>
        alert('No Polisi sudah terdaftar, gunakan nomor lain!');
        window.location='tambah_mobil.php';
    </script>";
    exit;
}
$cek->close();

// Simpan data
$stmt = $koneksi->prepare("INSERT INTO mobil (no_polisi, tahun_pembuatan, merk_mobil, tipe_mobil) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siss", $no_polisi, $tahun, $merk, $tipe);

if ($stmt->execute()) {
    echo "<script>
        alert('Data berhasil disimpan');
        window.location='mobil.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menyimpan data!');
        window.location='tambah_mobil.php';
    </script>";
}
$stmt->close();
?>
