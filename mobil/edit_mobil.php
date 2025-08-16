<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM mobil WHERE id_mobil = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='mobil.php';</script>";
    exit;
}
?>



<?php include '../inc/header.php'; ?>
<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
<h2>Edit Mobil</h2>
<form action="update_mobil.php" method="POST">
  <input type="hidden" name="no_polisi" value="<?= $data['no_polisi']; ?>">
  <div class="mb-3">
    <label>Tahun Pembuatan</label>
    <input type="number" name="tahun_pembuatan" class="form-control" value="<?= $data['tahun_pembuatan']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Merk Mobil</label>
    <input type="text" name="merk_mobil" class="form-control" value="<?= $data['merk_mobil']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Tipe Mobil</label>
    <input type="text" name="tipe_mobil" class="form-control" value="<?= $data['tipe_mobil']; ?>" required>
  </div>
  <button type="submit" class="btn btn-success">Update</button>
  <a href="mobil.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php include '../inc/footer.php'; ?>
