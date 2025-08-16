<?php

include '../config/koneksi.php';
include '../inc/header.php';
include '../inc/sidebar.php';

// Proses hapus
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM nilai_mobil WHERE id_mobil = '$id'");
  echo "<script>window.location='penilaian.php';</script>";
}
?>

<style>
.main-content {
  margin-left: 220px;
  padding: 40px;
  font-family: 'Arial', sans-serif;
}

.btn-black {
  background-color: black;
  color: white;
  border-radius: 30px;
  padding: 10px 30px;
  font-weight: bold;
  text-decoration: none;
}

.table-bordered th, .table-bordered td {
  text-align: center;
  vertical-align: middle;
}

.badge-success { background-color: #28a745; color: white; padding: 5px 10px; border-radius: 6px; }
.badge-danger { background-color: #dc3545; color: white; padding: 5px 10px; border-radius: 6px; }
</style>

<div class="main-content">
  <h2>DATA PENILAIAN</h2>
  <a href="cetak_pdf.php" target="_blank" class="btn-black" style="margin-bottom: 20px; display: inline-block;">Cetak PDF</a>
  <hr style="border: 2px solid black; width: 95%;">

  <a href="tambah_penilaian.php" class="btn-black mb-3">TAMBAH</a>

<?php
// Ambil data
$query = mysqli_query($koneksi, "
  SELECT m.id_mobil, m.merk_mobil, n.mesin, n.body, n.oli, n.instrumen, n.interior
  FROM mobil m
  JOIN nilai_mobil n ON m.id_mobil = n.id_mobil
");

$data = [];
$bobot = [
  'mesin' => 0.6,
  'body' => 0.1,
  'oli' => 0.1,
  'instrumen' => 0.1,
  'interior' => 0.1
];

// Hanya mesin yang cost, jadi benefitnya semua kecuali mesin
$benefit = ['body', 'oli', 'instrumen', 'interior'];

// Total kuadrat
$total_kuadrat = array_fill_keys(array_keys($bobot), 0);
while ($row = mysqli_fetch_assoc($query)) {
  foreach ($bobot as $k => $v) {
    $total_kuadrat[$k] += pow($row[$k], 2);
  }
  $data[] = $row;
}
?>

<!-- STEP 1: TABEL NILAI ASLI -->
<h4 class="mt-5">1. Nilai Awal</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>Merk Mobil</th>
      <?php foreach ($bobot as $k => $v): ?>
        <th><?= ucfirst($k) ?></th>
      <?php endforeach; ?>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $row): ?>
      <tr>
        <td><?= $row['merk_mobil'] ?></td>
        <?php foreach ($bobot as $k => $v): ?>
          <td><?= $row[$k] ?></td>
        <?php endforeach; ?>
        <td>
          <a href="edit_penilaian.php?id=<?= $row['id_mobil'] ?>" title="Edit">&#9998;</a>
          |
          <a href="penilaian.php?hapus=<?= $row['id_mobil'] ?>" onclick="return confirm('Yakin hapus?')" title="Hapus">&#128465;</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- STEP 2: NORMALISASI -->
<h4 class="mt-4">2. Normalisasi</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>Merk Mobil</th>
      <?php foreach ($bobot as $k => $v): ?>
        <th><?= ucfirst($k) ?></th>
      <?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php
    $normalisasi = [];
    foreach ($data as $i => $row):
      $normalisasi[$i] = ['merk_mobil' => $row['merk_mobil']];
    ?>
      <tr>
        <td><?= $row['merk_mobil'] ?></td>
        <?php foreach ($bobot as $k => $v): 
          $penyebut = sqrt($total_kuadrat[$k]);
          $norm = ($penyebut != 0) ? $row[$k] / $penyebut : 0;
          $normalisasi[$i][$k] = $norm;
        ?>
          <td><?= number_format($norm, 4) ?></td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- STEP 3: NORMALISASI × BOBOT -->
<h4 class="mt-4">3. Normalisasi × Bobot</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>Merk Mobil</th>
      <?php foreach ($bobot as $k => $v): ?>
        <th><?= ucfirst($k) ?> (×<?= $v ?>)</th>
      <?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php
    $terbobot = [];
    foreach ($normalisasi as $i => $row):
      $terbobot[$i] = ['merk_mobil' => $row['merk_mobil']];
    ?>
      <tr>
        <td><?= $row['merk_mobil'] ?></td>
        <?php foreach ($bobot as $k => $bobot_val): 
          $val = $row[$k] * $bobot_val;
          $terbobot[$i][$k] = $val;
        ?>
          <td><?= number_format($val, 4) ?></td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- STEP 4: NILAI PREFERENSI Yi -->
<h4 class="mt-4">4. Nilai Yi (∑Benefit - ∑Cost)</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>No</th>
      <th>Merk Mobil</th>
      <th>Yi</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $yi_list = [];
    foreach ($terbobot as $row) {
      $yi = 0;
      foreach ($row as $k => $v) {
        if ($k == 'merk_mobil') continue;
        $yi += in_array($k, $benefit) ? $v : -$v; // mesin otomatis jadi cost
      }
      $yi_list[] = ['merk_mobil' => $row['merk_mobil'], 'yi' => $yi];
    }

    if (count($yi_list) > 0) {
        $avg_yi = array_sum(array_column($yi_list, 'yi')) / count($yi_list);
        
        $no = 1;
        foreach ($yi_list as $row):
          $status = $row['yi'] >= $avg_yi ? 'Layak' : 'Tidak Layak';
          $badge = $status == 'Layak' ? 'success' : 'danger';
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['merk_mobil'] ?></td>
            <td><?= number_format($row['yi'], 4) ?></td>
            <td><span class="badge badge-<?= $badge ?>"><?= $status ?></span></td>
          </tr>
        <?php endforeach;
    } else {
        echo '<tr><td colspan="4">Belum ada data penilaian</td></tr>';
    }
    ?>
  </tbody>
</table>

</div>

<?php include '../inc/footer.php'; ?>
