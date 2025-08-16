<?php 
include '../config/koneksi.php'; 
include '../inc/header.php'; 
include '../inc/sidebar.php'; 
?>

<div class="main-content">
  <div class="container-fluid p-4">
    <h2>Tambah Data Mobil</h2>

    <form action="simpan_mobil.php" method="POST">
      <div class="mb-3">
        <label for="no_polisi" class="form-label">No Polisi</label>
        <input type="text" name="no_polisi" id="no_polisi" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="tahun_pembuatan" class="form-label">Tahun Pembuatan</label>
        <input type="number" name="tahun_pembuatan" id="tahun_pembuatan" class="form-control" min="1901" max="2155" required>
      </div>

      <div class="mb-3">
        <label for="merk_mobil" class="form-label">Merk Mobil</label>
        <input type="text" name="merk_mobil" id="merk_mobil" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="tipe_mobil" class="form-label">Tipe Mobil</label>
        <input type="text" name="tipe_mobil" id="tipe_mobil" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="mobil.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php include '../inc/footer.php'; ?>
