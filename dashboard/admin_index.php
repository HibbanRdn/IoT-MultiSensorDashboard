<?php
require 'auth_check.php';
require_role(['admin']); // hanya admin

$conn = new mysqli("localhost", "root", "", "parkir_db");

// Ambil data awal untuk masing-masing panel
$latestParkir1 = $conn->query("SELECT * FROM parkir WHERE device='Device1' ORDER BY id DESC LIMIT 1")->fetch_assoc();
$latestParkir2 = $conn->query("SELECT * FROM parkir WHERE device='Device2' ORDER BY id DESC LIMIT 1")->fetch_assoc();
$latestSuhu   = $conn->query("SELECT * FROM suhu ORDER BY id DESC LIMIT 1")->fetch_assoc();
$led          = $conn->query("SELECT status FROM kontrol WHERE device='LED_TV' LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Parkir & Suhu</title>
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
    .led {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    .led.red    { background: #dc3545; box-shadow: 0 0 25px #dc3545; }
    .led.yellow { background: #ffc107; box-shadow: 0 0 25px #ffc107; }
    .led.green  { background: #28a745; box-shadow: 0 0 25px #28a745; }
    .led.off    { background: #6c757d; box-shadow: inset 0 0 5px #000; }
    .btn {
      border-radius: 12px;
      font-weight: bold;
      padding: 10px 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      transition: all 0.3s;
    }
    .btn:hover { transform: scale(1.05); opacity: 0.9; }
    canvas { max-width: 100%; height: 350px !important; }
    .badge { font-size: 1rem; padding: 8px 14px; }
    .text-muted { color: rgba(255,255,255,0.7) !important; }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container py-5">
    <h2 class="text-center fw-bold mb-5">🛠 Dashboard Admin - Monitoring Parkir & Suhu</h2>

    <div class="row g-4 mb-4">
      <!-- Panel Parkir Device 1 -->
      <div class="col-md-6">
        <?php include 'panel_parkir1.php'; ?>
      </div>

      <!-- Panel Parkir Device 2 -->
      <div class="col-md-6">
        <?php include 'panel_parkir2.php'; ?>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <!-- Panel Suhu -->
      <div class="col-md-12">
        <?php include 'panel_suhu.php'; ?>
      </div>
    </div>

    <!-- Kontrol LED TV -->
    <div class="card shadow-lg p-4 text-center mb-4">
      <h5 class="mb-3">📺 Kontrol TV</h5>
      <form method="post" action="kontrol.php">
        <button name="status" value="ON" class="btn btn-success me-2">ON</button>
        <button name="status" value="OFF" class="btn btn-danger">OFF</button>
      </form>
      <p class="mt-4">Status sekarang: 
        <span id="ledStatus" class="badge bg-<?= ($led['status'] == 'ON') ? 'success' : 'secondary' ?>">
          <?= $led['status'] ?? 'OFF' ?>
        </span>
      </p>
    </div>

    <!-- Log Kontrol -->
    <div class="card shadow-lg p-4">
      <h5 class="mb-3">📜 Log Kontrol TV</h5>
      <div class="table-responsive">
        <table class="table table-dark table-striped table-hover align-middle text-center">
          <thead>
            <tr>
              <th>ID</th>
              <th>Device</th>
              <th>Status</th>
              <th>Waktu</th>
            </tr>
          </thead>
          <tbody id="logTable">
            <tr><td colspan="4">Memuat data...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
async function refreshLogs() {
  const res = await fetch("getlog.php");
  const logs = await res.json();
  const tbody = document.getElementById("logTable");
  tbody.innerHTML = "";

  if (logs.length === 0) {
    tbody.innerHTML = "<tr><td colspan='4'>Belum ada data</td></tr>";
    return;
  }

  logs.forEach(row => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${row.id}</td>
      <td>${row.device}</td>
      <td><span class="badge ${row.status === "ON" ? "bg-success" : "bg-danger"}">${row.status}</span></td>
      <td>${row.created_at}</td>
    `;
    tbody.appendChild(tr);
  });
}

async function refreshLedStatus() {
  const resLed = await fetch("status.php");
  const led = await resLed.json();
  const ledBadge = document.getElementById("ledStatus");
  ledBadge.innerText = led.status;
  ledBadge.className = "badge " + (led.status === "ON" ? "bg-success" : "bg-secondary");
}

refreshLogs();
refreshLedStatus();
setInterval(() => { refreshLogs(); refreshLedStatus(); }, 2000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
