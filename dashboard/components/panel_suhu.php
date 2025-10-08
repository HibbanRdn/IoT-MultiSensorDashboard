<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");
$latest = $conn->query("SELECT * FROM suhu ORDER BY id DESC LIMIT 1")->fetch_assoc();
?>
<div class="card shadow-lg p-4 mb-4" style="min-height:460px;">
  <h5 class="mb-3">🌡 Monitoring Suhu</h5>

  <!-- Indikator LED -->
  <div class="d-flex justify-content-center gap-3 mb-3">
    <div id="ledHijauSuhu" class="led off"></div>
    <div id="ledKuningSuhu" class="led off"></div>
    <div id="ledMerahSuhu" class="led off"></div>
  </div>

  <!-- Nilai Suhu -->
  <p id="suhuVal" class="fs-2 fw-bold mb-1"><?= $latest['nilai'] ?? '-' ?> °C</p>
  <span id="kategoriVal" class="badge 
    <?= ($latest['status'] ?? '') === 'Danger' ? 'bg-danger' : 
        (($latest['status'] ?? '') === 'Warning' ? 'bg-warning text-dark' : 'bg-success') ?>">
    <?= $latest['status'] ?? '-' ?>
  </span>
  <p class="text-muted small mt-2">
    Update: <span id="waktuSuhu"><?= $latest['waktu'] ?? '-' ?></span>
  </p>

  <!-- Grafik -->
  <div class="mt-4" style="position: relative; height: 400px; width:100%;">
    <h6>📊 Grafik Suhu</h6>
    <canvas id="chartSuhu"></canvas>
  </div>
</div>

<script>
let chartSuhu;

async function fetchSuhu() {
  try {
    const res = await fetch("gettemp.php");
    return await res.json();
  } catch (err) {
    console.error("Gagal ambil data suhu:", err);
    return [];
  }
}

async function loadChartSuhu() {
  const data = await fetchSuhu();
  if (!data.length) return;

  const labels = data.map(d => d.waktu);
  const values = data.map(d => d.nilai);

  const ctx = document.getElementById("chartSuhu").getContext("2d");

  if (!chartSuhu) {
    chartSuhu = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Suhu (°C)",
          data: values,
          borderColor: "orange",
          backgroundColor: "rgba(255,165,0,0.3)",
          tension: 0.3,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: "white"
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { color: "#fff" } } },
        scales: {
          x: { ticks: { color: "#fff" } },
          y: { ticks: { color: "#fff" }, beginAtZero: true, suggestedMax: 50 }
        }
      }
    });
  } else {
    chartSuhu.data.labels = labels;
    chartSuhu.data.datasets[0].data = values;
    chartSuhu.update();
  }

  // Update status suhu terakhir
  const latest = data[data.length - 1];
  document.getElementById("suhuVal").innerText = latest.nilai + " °C";
  document.getElementById("kategoriVal").innerText = latest.status;
  document.getElementById("waktuSuhu").innerText = latest.waktu;

  // Reset LED semua
  document.getElementById("ledHijauSuhu").className = "led off";
  document.getElementById("ledKuningSuhu").className = "led off";
  document.getElementById("ledMerahSuhu").className = "led off";

  // Badge dan LED berdasarkan status
  const badge = document.getElementById("kategoriVal");
  badge.className = "badge";

  if (latest.status === "Danger") {
    badge.classList.add("bg-danger");
    document.getElementById("ledMerahSuhu").className = "led red";
  } else if (latest.status === "Warning") {
    badge.classList.add("bg-warning", "text-dark");
    document.getElementById("ledKuningSuhu").className = "led yellow";
  } else {
    badge.classList.add("bg-success");
    document.getElementById("ledHijauSuhu").className = "led green";
  }
}

// pertama kali load
loadChartSuhu();
// refresh tiap 2 detik
setInterval(loadChartSuhu, 2000);
</script>