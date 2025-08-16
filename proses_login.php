<?php
session_start();
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $result = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

  if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION['user'] = $user; // Simpan semua data user (termasuk nama_lengkap)
    header("Location: index.php");
    exit;
  } else {
    echo "<script>alert('Login gagal!');window.location='login.php';</script>";
  }
}
?>
