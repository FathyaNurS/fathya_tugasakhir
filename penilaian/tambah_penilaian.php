<?php 
include '../config/koneksi.php';
include '../inc/header.php';
include '../inc/sidebar.php';

// Ambil mobil yang belum pernah dinilai
$mobil = mysqli_query($koneksi, "SELECT * FROM mobil WHERE id_mobil NOT IN (SELECT DISTINCT id_mobil FROM nilai_mobil)");
?>

<div class="main-content">
  <div class="container mt-4">
    <h4>Form Tambah Penilaian</h4>
<?php if (isset($_GET['error'])): ?>
  <?php if ($_GET['error'] == 1): ?>
    <div class="alert alert-danger text-center">Silahkan pilih mobil terlebih dahulu.</div>
  <?php elseif ($_GET['error'] == 2): ?>
    <div class="alert alert-danger text-center">Semua kriteria harus diisi!</div>
    <?php endif; ?>
<?php endif; ?>


    <?php if (mysqli_num_rows($mobil) == 0): ?>
      <div class="alert alert-warning text-center">
        Semua mobil sudah dinilai. Silakan tambahkan mobil baru.
      </div>
    <?php else: ?>
      <form method="POST" action="simpan_penilaian.php">
        <div class="mb-3">
          <label for="id_mobil" class="form-label">Pilih Mobil</label>
          <select name="id_mobil" class="form-control">
            <option value="">-- Pilih Mobil --</option>
            <?php while ($m = mysqli_fetch_assoc($mobil)) : ?>
              <option value="<?= $m['id_mobil'] ?>"><?= $m['no_polisi'] ?> - <?= $m['merk_mobil'] ?> <?= $m['tipe_mobil'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <?php
        $aspek = ['mesin', 'body', 'oli', 'instrumen', 'interior'];
        $label = ['Mesin', 'Body', 'Oli', 'Instrumen', 'Interior'];
        for ($i = 0; $i < count($aspek); $i++): ?>
          <div class="mb-3">
            <label><?= $label[$i] ?></label>
            <select name="<?= $aspek[$i] ?>" class="form-control">
              <option value="">-- Pilih Nilai --</option>
              <option value="1">1 - Buruk</option>
              <option value="2">2 - Cukup</option>
              <option value="3">3 - Baik</option>
            </select>
          </div>
        <?php endfor; ?>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="penilaian.php" class="btn btn-secondary">Kembali</a>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php include '../inc/footer.php'; ?>
