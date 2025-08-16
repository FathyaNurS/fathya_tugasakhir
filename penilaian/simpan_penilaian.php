<?php 
include '../config/koneksi.php';

// Validasi input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_mobil = $_POST['id_mobil'];
    $mesin = $_POST['mesin'];
    $body = $_POST['body'];
    $oli = $_POST['oli'];
    $instrumen = $_POST['instrumen'];
    $interior = $_POST['interior'];

    // Cek apakah semua diisi
    if (empty($id_mobil)) {
        header("Location: tambah_penilaian.php?error=1");
        exit();
    }

    if (empty($mesin) || empty($body) || empty($oli) || empty($instrumen) || empty($interior)) {
        header("Location: tambah_penilaian.php?error=2");
        exit();
    }

    // BOBOT dan KATEGORI (mesin sebagai benefit, sisanya cost)
    $bobot = [
        'mesin' => 0.5,
        'body' => 0.1,
        'oli' => 0.3,
        'instrumen' => 0.4,
        'interior' => 0.3
    ];
    $benefit = ['mesin']; // hanya mesin yang benefit, lainnya cost

    // Normalisasi nilai (1-3) ke 0-1 dan kalikan bobot
    $skor = [
        'mesin' => ($mesin / 3) * $bobot['mesin'],
        'body' => ($body / 3) * $bobot['body'],
        'oli' => ($oli / 3) * $bobot['oli'],
        'instrumen' => ($instrumen / 3) * $bobot['instrumen'],
        'interior' => ($interior / 3) * $bobot['interior']
    ];

    // Hitung Yi (skor akhir)
    $yi = 0;
    foreach ($skor as $k => $v) {
        $yi += in_array($k, $benefit) ? $v : -$v;
    }

    // Tentukan status berdasarkan Yi
    $status = $yi >= 0 ? 'Layak' : 'Tidak Layak';

    // Simpan ke tabel nilai_mobil
    $simpan = mysqli_query($koneksi, "INSERT INTO nilai_mobil 
        (id_mobil, mesin, body, oli, instrumen, interior, nilai_yi, status) 
        VALUES ('$id_mobil', '$mesin', '$body', '$oli', '$instrumen', '$interior', '$yi', '$status')");

    if ($simpan) {
        header("Location: penilaian.php?success=1");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>
