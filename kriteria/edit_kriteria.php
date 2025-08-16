<?php include '../config/koneksi.php'; ?>
<?php include '../inc/header.php'; ?>
<?php include '../inc/sidebar.php'; ?>

<?php
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM kriteria WHERE id_kriteria = $id")->fetch_assoc();
?>
<div class="main-content">
<h2>Edit Kriteria</h2>
<form action="update_kriteria.php" method="post">
  <input type="hidden" name="id_kriteria" value="<?= $data['id_kriteria'] ?>">
  <div class="mb-3">
    <label>Kode Kriteria</label>
    <input type="text" name="kode_kriteria" class="form-control" value="<?= $data['kode_kriteria'] ?>" required>
  </div>
  <div class="mb-3">
    <label>Nama Kriteria</label>
    <input type="text" name="nama_kriteria" class="form-control" value="<?= $data['nama_kriteria'] ?>" required>
  </div>
  <div class="mb-3">
    <label>Tipe</label>
    <select name="tipe" class="form-control" required>
      <option value="benefit" <?= $data['tipe'] == 'benefit' ? 'selected' : '' ?>>Benefit</option>
      <option value="cost" <?= $data['tipe'] == 'cost' ? 'selected' : '' ?>>Cost</option>
    </select>
  </div>
  <div class="mb-3">
    <label>Bobot</label>
    <input type="number" step="0.01" name="bobot" class="form-control" value="<?= $data['bobot'] ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
  <a href="kriteria.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php include '../inc/footer.php'; ?>
