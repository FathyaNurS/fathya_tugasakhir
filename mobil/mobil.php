<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/koneksi.php';
include '../inc/header.php';
include '../inc/sidebar.php';
?>

<div class="main-content">
  <h2>Data Mobil</h2>
  <a href="tambah_mobil.php" class="btn btn-primary mb-2">+ Tambah Mobil</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>No Polisi</th>
        <th>Tahun</th>
        <th>Merk</th>
        <th>Tipe</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = $koneksi->query("SELECT * FROM mobil");
      while($data = $query->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $data['no_polisi'] . "</td>";
        echo "<td>" . $data['tahun_pembuatan'] . "</td>";
        echo "<td>" . $data['merk_mobil'] . "</td>";
        echo "<td>" . $data['tipe_mobil'] . "</td>";
        echo "<td>";
echo "<a href='edit_mobil.php?id=" . $data['id_mobil'] . "' class='btn btn-warning btn-sm'>Edit</a> ";
echo "<a href='hapus_mobil.php?id=" . $data['id_mobil'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data mobil ini?')\">Hapus</a>";
echo "</td>";

        echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include '../inc/footer.php'; ?>