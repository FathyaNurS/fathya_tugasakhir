<?php
$base = (strpos($_SERVER['PHP_SELF'], 'mobil/') !== false || 
         strpos($_SERVER['PHP_SELF'], 'kriteria/') !== false || 
         strpos($_SERVER['PHP_SELF'], 'penilaian/') !== false) ? '../' : '';
?>

<style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      margin: 0;
    }

    .sidebar {
      width: 230px;
      height: 100vh;
      background-color: #1e1e2f;
      color: white;
      position: fixed;
      padding: 20px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 12px;
      border-radius: 6px;
      margin-bottom: 8px;
      transition: background 0.2s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #343a40;
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    .card-custom {
      border: none;
      border-radius: 12px;
      color: white;
      transition: transform 0.3s ease;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-custom:hover {
      transform: translateY(-5px);
    }

    .card-icon {
      font-size: 2.5rem;
      margin-bottom: 10px;
      opacity: 0.85;
    }

    .card-blue { background: linear-gradient(to right, #4facfe, #00f2fe); }
    .card-green { background: linear-gradient(to right, #43e97b, #38f9d7); }
    .card-yellow { background: linear-gradient(to right, #f7971e, #ffd200); }
    .card-red { background: linear-gradient(to right, #f857a6, #ff5858); }

    h3, h5 {
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
        padding: 15px;
      }

      .sidebar {
        position: relative;
        height: auto;
        width: 100%;
        margin-bottom: 20px;
      }
    }
</style>

<div class="sidebar">
  <h5 class="mb-4">🚗 SPK MOORA</h5>
  <a href="<?= $base ?>index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Dashboard</a>
  <a href="<?= $base ?>mobil/mobil.php" class="<?= strpos($_SERVER['PHP_SELF'], 'mobil') !== false ? 'active' : '' ?>">Data Mobil</a>
  <a href="<?= $base ?>kriteria/kriteria.php" class="<?= strpos($_SERVER['PHP_SELF'], 'kriteria') !== false ? 'active' : '' ?>">Kriteria</a>
  <a href="<?= $base ?>penilaian/penilaian.php" class="<?= strpos($_SERVER['PHP_SELF'], 'penilaian') !== false ? 'active' : '' ?>">Penilaian</a>
  <a href="<?= $base ?>logout.php" class="text-danger mt-4 d-block">Logout</a>
</div>
