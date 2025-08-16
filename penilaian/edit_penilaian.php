<?php
include '../config/koneksi.php';
include '../inc/header.php';
include '../inc/sidebar.php';

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM nilai_mobil WHERE id_mobil = '$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
  $mesin = $_POST['mesin'];
  $body = $_POST['body'];
  $oli = $_POST['oli'];
  $instrumen = $_POST['instrumen'];
  $interior = $_POST['interior'];

  mysqli_query($koneksi, "UPDATE nilai_mobil SET mesin='$mesin', body='$body', oli='$oli', instrumen='$instrumen', interior='$interior' WHERE id_mobil='$id'");
  echo "<script>window.location='penilaian.php';</script>";
}
?>

<div class="main-content">
  <h2>Edit Penilaian Mobil</h2>
  <form method="post">
    <?php
    foreach (['mesin', 'body', 'oli', 'instrumen', 'interior'] as $k) {
      echo "
      <div style='margin-bottom: 10px;'>
        <label>".ucfirst($k).":</label>
        <input type='number' name='$k' value='{$data[$k]}' min='1' max='5' required>
      </div>";
    }
    ?>
    <button type="submit" name="update" class="btn-black">UPDATE</button>
  </form>
</div>

<?php include '../inc/footer.php'; ?>
