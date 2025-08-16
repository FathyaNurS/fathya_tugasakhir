<?php include '../inc/header.php'; ?>
<?php include '../inc/sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>
<?php include '../config/url.php'; ?>

<div class="main-content">
  <div class="container-fluid p-4">
    <h2 class="mb-4">DATA KRITERIA</h2>

    <!-- Skala Penilaian Mesin -->
    <h5>Skala Penilaian Mesin</h5>
    <table class="table table-bordered">
      <thead class="table-dark text-center">
        <tr>
          <th>NO</th>
          <th>Nilai</th>
          <th>Keterangan</th>
          <th>Sub-Kriteria</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>3</td><td>Bagus</td><td>Tidak Ada Kerusakan Oli & Lumpur di dalam mesin, oli masih bersih</td></tr>
        <tr><td>2</td><td>2</td><td>Cukup</td><td>Ruang bakar bersih, oli hitam atau kotor</td></tr>
        <tr><td>3</td><td>1</td><td>Jelek</td><td>Ada kerusakan dalam mesin, lumpur dalam mesin, dan oli hitam pekat</td></tr>
      </tbody>
    </table>

    <!-- Skala Penilaian Body -->
    <h5>Skala Penilaian Body</h5>
    <table class="table table-bordered">
      <thead class="table-dark text-center">
        <tr>
          <th>NO</th>
          <th>Nilai</th>
          <th>Keterangan</th>
          <th>Sub-Kriteria</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>3</td><td>Bagus</td><td>Tidak ada bekas tabrak atau lecet dan warna cat masih mengkilat</td></tr>
        <tr><td>2</td><td>2</td><td>Cukup</td><td>Ada beberapa bagian lecet dan sudah dicat ulang</td></tr>
        <tr><td>3</td><td>1</td><td>Jelek</td><td>Ada bekas benturan atau tabrak dan body tidak mulus</td></tr>
      </tbody>
    </table>

    <!-- Skala Penilaian Oli -->
    <h5>Skala Penilaian Oli</h5>
    <table class="table table-bordered">
      <thead class="table-dark text-center">
        <tr>
          <th>NO</th>
          <th>Nilai</th>
          <th>Keterangan</th>
          <th>Sub-Kriteria</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>3</td><td>Bagus</td><td>Warna oli masih jernih dan kekentalannya masih cair</td></tr>
        <tr><td>2</td><td>2</td><td>Cukup</td><td>Warna oli sudah mulai hitam</td></tr>
        <tr><td>3</td><td>1</td><td>Jelek</td><td>Warna oli sudah hitam pekat dan menimbulkan kerak pada mesin</td></tr>
      </tbody>
    </table>

    <!-- Skala Penilaian Instrumen -->
    <h5>Skala Penilaian Instrumen</h5>
    <table class="table table-bordered">
      <thead class="table-dark text-center">
        <tr>
          <th>NO</th>
          <th>Nilai</th>
          <th>Keterangan</th>
          <th>Sub-Kriteria</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>3</td><td>Bagus</td><td>Semua fitur instrumen berfungsi normal</td></tr>
        <tr><td>2</td><td>2</td><td>Cukup</td><td>Ada beberapa fitur yang tidak menyala</td></tr>
        <tr><td>3</td><td>1</td><td>Jelek</td><td>Instrumen tidak berfungsi atau rusak</td></tr>
      </tbody>
    </table>

    <!-- Skala Penilaian Interior -->
    <h5>Skala Penilaian Interior</h5>
    <table class="table table-bordered">
      <thead class="table-dark text-center">
        <tr>
          <th>NO</th>
          <th>Nilai</th>
          <th>Keterangan</th>
          <th>Sub-Kriteria</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>3</td><td>Bagus</td><td>Interior sangat bersih, jok nyaman & utuh, AC dingin, dashboard lengkap, tidak ada kerusakan atau bau</td></tr>
        <tr><td>2</td><td>2</td><td>Cukup</td><td>Interior agak kotor atau ada kerusakan ringan</td></tr>
        <tr><td>3</td><td>1</td><td>Jelek</td><td>Interior kotor, rusak, fitur tidak berfungsi, AC mati, jok tidak nyaman, atau bau tidak sedap</td></tr>
      </tbody>
    </table>

  </div>
</div>

<?php include '../inc/footer.php'; ?>
