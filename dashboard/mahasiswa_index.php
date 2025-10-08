<?php
require 'auth_check.php';
require_role(['mahasiswa']); // hanya mahasiswa

$conn = new mysqli("localhost", "root", "", "parkir_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Data terakhir device2
$latestParkir2 = $conn->query("SELECT * FROM parkir WHERE device='Device2' ORDER BY id DESC LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Mahasiswa - Monitoring Parkir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #001f3f, #00aaff);
      min-height: 100vh;
      color: #fff;
    }
    .card {
      border: none;
      border-radius: 20px;
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(8px);
      color: #fff;
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    h2, h5 { font-weight: bold; }
    .led { width:40px; height:40px; border-radius:50%; box-shadow:0 0 10px rgba(0,0,0,0.3); }
    .led.red { background:#dc3545; box-shadow:0 0 25px #dc3545; }
    .led.yellow { background:#ffc107; box-shadow:0 0 25px #ffc107; }
    .led.green { background:#28a745; box-shadow:0 0 25px #28a745; }
    .led.off { background:#6c757d; box-shadow: inset 0 0 5px #000; }
    canvas { max-width:100%; height:350px !important; }
    .badge { font-size:1rem; padding:8px 14px; }
    .text-muted { color: rgba(255,255,255,0.7) !important; }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container py-5">
    <h2 class="text-center fw-bold mb-5">🚗 Dashboard Mahasiswa - Monitoring Parkir Device 2
    </h2>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <?php include 'panel_parkir2.php'; ?>
      </div>
    </div>
  </div>
</body>
</html>
