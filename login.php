<?php
session_start();
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $result = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

  if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);   // ambil semua data admin
    $_SESSION['user'] = $user;             // simpan seluruh data ke session
    header("Location: index.php");
    exit;
  } else {
    echo "<script>alert('Login gagal!');window.location='login.php';</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - SPK MOORA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #004e92, #000428);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      max-width: 900px;
      width: 100%;
      display: flex;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .left-panel {
      flex: 1;
      background: linear-gradient(135deg, #004e92, #000428);
      color: white;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }

    .left-panel h1 {
      font-size: 32px;
      font-weight: bold;
    }

    .left-panel p {
      font-size: 15px;
      margin-top: 10px;
      color: #cddafd;
      text-align: center;
      max-width: 250px;
    }

    .right-panel {
      flex: 1;
      padding: 40px 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-icon {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
    }

    .form-input {
      padding-left: 2.2rem;
    }

    .show-pass {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      cursor: pointer;
    }

    .btn-primary {
      background-color: #004e92;
      border: none;
      border-radius: 8px;
    }

    .btn-primary:hover {
      background-color: #003570;
    }

    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
      }
      .left-panel {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Kiri: Logo & Branding -->
  <div class="left-panel">
  <i class="bi bi-car-front-fill" style="font-size: 60px; color: white;"></i>
  <h1 class="mt-3">Mina Inspector</h1>
</div>

  <!-- Kanan: Form Login -->
  <div class="right-panel">
    <h4 class="text-center mb-4">Login Admin</h4>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST" autocomplete="off">
      <div class="mb-3 position-relative">
        <i class="bi bi-person-fill form-icon"></i>
        <input type="text" name="username" class="form-control form-input" placeholder="Username" required>
      </div>
      <div class="mb-3 position-relative">
        <i class="bi bi-lock-fill form-icon"></i>
        <input type="password" name="password" id="password" class="form-control form-input" placeholder="Password" required>
        <i class="bi bi-eye-slash-fill show-pass" onclick="togglePassword()"></i>
      </div>
      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary">Masuk</button>
      </div>
    </form>
  </div>
</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    const icon = event.target;
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('bi-eye-slash-fill');
      icon.classList.add('bi-eye-fill');
    } else {
      input.type = 'password';
      icon.classList.remove('bi-eye-fill');
      icon.classList.add('bi-eye-slash-fill');
    }
  }
</script>

</body>
</html>