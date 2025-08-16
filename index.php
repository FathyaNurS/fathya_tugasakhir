<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// salam berdasarkan jam
$jam = date("H");
if ($jam >= 5 && $jam < 11) {
    $salam = "Selamat pagi";
} elseif ($jam >= 11 && $jam < 15) {
    $salam = "Selamat siang";
} elseif ($jam >= 15 && $jam < 18) {
    $salam = "Selamat sore";
} else {
    $salam = "Selamat malam";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - SPK MOORA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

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
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h5 class="mb-4">🚗 SPK MOORA</h5>
  <a href="index.php" class="active">Dashboard</a>
  <a href="mobil/mobil.php">Data Mobil</a>
  <a href="kriteria/kriteria.php">Kriteria</a>
  <a href="penilaian/penilaian.php">Penilaian</a>
  <a href="logout.php" class="text-danger mt-4 d-block">Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <div>
      <h3 class="mb-1">Dashboard</h3>
      <p><?= $salam ?>, <strong><?= $_SESSION['user']['nama_lengkap'] ?></strong></p>
    </div>
  </div>

  <!-- Statistik -->
  <?php
  $jumlah_mobil = $koneksi->query("SELECT COUNT(*) as total FROM mobil")->fetch_assoc()['total'];
  $jumlah_kriteria = $koneksi->query("SELECT COUNT(*) as total FROM kriteria")->fetch_assoc()['total'];
  $jumlah_penilaian = $koneksi->query("SELECT COUNT(DISTINCT id_mobil) as total FROM nilai_mobil")->fetch_assoc()['total'];
  ?>

  <div class="row mt-4 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="mb-2">Jumlah Mobil</h6>
          <h4 class="text-primary"><?= $jumlah_mobil ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="mb-2">Jumlah Kriteria</h6>
          <h4 class="text-success"><?= $jumlah_kriteria ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="mb-2">Mobil Sudah Dinilai</h6>
          <h4 class="text-warning"><?= $jumlah_penilaian ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Grafik Chart.js -->
  <div class="card mb-4">
    <div class="card-body">
      <h6 class="mb-3">Grafik Statistik Data</h6>
      <canvas id="dashboardChart" height="100"></canvas>
    </div>
  </div>

  <!-- Menu 2x2 -->
  <div class="row mt-3 g-4">
    <div class="col-md-6">
      <div class="card card-custom card-blue p-3">
        <i class="bi bi-car-front-fill card-icon"></i>
        <h5>Data Mobil</h5>
        <p>Kelola data alternatif mobil.</p>
        <a href="mobil/mobil.php" class="btn btn-light btn-sm">Lihat</a>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card card-custom card-green p-3">
        <i class="bi bi-list-task card-icon"></i>
        <h5>Kriteria</h5>
        <p>Kelola kriteria penilaian.</p>
        <a href="kriteria/kriteria.php" class="btn btn-light btn-sm">Lihat</a>
      </div>
    </div>
  </div>

  <div class="row mt-3 g-4">
    <div class="col-md-6">
      <div class="card card-custom card-yellow p-3">
        <i class="bi bi-pencil-square card-icon"></i>
        <h5>Penilaian</h5>
        <p>Input penilaian alternatif.</p>
        <a href="penilaian/penilaian.php" class="btn btn-light btn-sm">Lihat</a>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card card-custom card-red p-3">
        <i class="bi bi-graph-up-arrow card-icon"></i>
        <h5>Hasil MOORA</h5>
        <p>Lihat hasil perhitungan.</p>
        <a href="hasil.php" class="btn btn-light btn-sm">Lihat</a>
      </div>
    </div>
  </div>
</div>

<!-- Tambahkan ini sebelum </body> -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('dashboardChart').getContext('2d');
  const dashboardChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Mobil', 'Kriteria', 'Penilaian'],
      datasets: [{
        label: 'Jumlah Data',
        data: [<?= $jumlah_mobil ?>, <?= $jumlah_kriteria ?>, <?= $jumlah_penilaian ?>],
        backgroundColor: ['#4facfe', '#43e97b', '#f7971e'],
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 }
        }
      }
    }
  });
</script>


</body>
</html>
