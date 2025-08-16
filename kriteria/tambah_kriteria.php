<?php include '../config/koneksi.php'; ?>
<?php include '../inc/header.php'; ?>
<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <h2>Tambah Data Kriteria</h2>

  <form action="simpan_kriteria.php" method="post">
    <div class="mb-3">
      <label>Tipe Mobil</label>
      <input type="text" name="tipe_mobil" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Mesin (1–3)</label>
      <input type="number" name="mesin" class="form-control" min="1" max="5" step="1" required>
    </div>

    <div class="mb-3">
      <label>Body (1–3)</label>
      <input type="number" name="body" class="form-control" min="1" max="5" step="1" required>
    </div>

    <div class="mb-3">
      <label>Oli (1–3)</label>
      <input type="number" name="oli" class="form-control" min="1" max="5" step="1" required>
    </div>

    <div class="mb-3">
      <label>Instrumen (1–3)</label>
      <input type="number" name="instrumen" class="form-control" min="1" max="5" step="1" required>
    </div>

    <div class="mb-3">
      <label>Interior (1–3)</label>
      <input type="number" name="interior" class="form-control" min="1" max="5" step="1" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="kriteria.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include '../inc/footer.php'; ?>
