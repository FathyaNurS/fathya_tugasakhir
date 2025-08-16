<?php
require '../config/koneksi.php';
require '../vendor/autoload.php';

use Dompdf\Dompdf;

// Ambil data dari database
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
$benefit = ['mesin'];

$total_kuadrat = array_fill_keys(array_keys($bobot), 0);
while ($row = mysqli_fetch_assoc($query)) {
  foreach ($bobot as $k => $v) {
    $total_kuadrat[$k] += pow($row[$k], 2);
  }
  $data[] = $row;
}

// Normalisasi
$normalisasi = [];
foreach ($data as $i => $row) {
  $normalisasi[$i] = ['merk_mobil' => $row['merk_mobil']];
  foreach ($bobot as $k => $v) {
    $normalisasi[$i][$k] = $row[$k] / sqrt($total_kuadrat[$k]);
  }
}

// Normalisasi x Bobot
$terbobot = [];
foreach ($normalisasi as $i => $row) {
  $terbobot[$i] = ['merk_mobil' => $row['merk_mobil']];
  foreach ($bobot as $k => $v) {
    $terbobot[$i][$k] = $row[$k] * $v;
  }
}

// Hitung Yi dan status
$yi_list = [];
foreach ($terbobot as $row) {
  $yi = 0;
  foreach ($row as $k => $v) {
    if ($k == 'merk_mobil') continue;
    $yi += in_array($k, $benefit) ? $v : -$v;
  }
  $yi_list[] = ['merk_mobil' => $row['merk_mobil'], 'yi' => $yi];
}

$avg_yi = array_sum(array_column($yi_list, 'yi')) / count($yi_list);

// Siapkan HTML untuk PDF
$html = '
<style>
  body { font-family: Arial, sans-serif; font-size: 12px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
  table, th, td { border: 1px solid black; }
  th, td { padding: 6px; text-align: center; }
  h2 { text-align: center; }
</style>

<h2>Hasil Penilaian Mobil - Metode MOORA</h2>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Merk Mobil</th>
      <th>Yi</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>';

$no = 1;
foreach ($yi_list as $row) {
  $status = $row['yi'] >= $avg_yi ? 'Layak' : 'Tidak Layak';
  $html .= '
    <tr>
      <td>' . $no++ . '</td>
      <td>' . $row['merk_mobil'] . '</td>
      <td>' . number_format($row['yi'], 4) . '</td>
      <td>' . $status . '</td>
    </tr>';
}

$html .= '</tbody></table>';

// Cetak PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("penilaian_mobil.pdf", array("Attachment" => false)); // false = preview
?>
