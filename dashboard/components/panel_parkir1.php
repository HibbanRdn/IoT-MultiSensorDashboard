<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");

// Data terakhir Device 1
$latest1 = $conn->query("SELECT * FROM parkir WHERE device='Device1' ORDER BY id DESC LIMIT 1")->fetch_assoc();
?>
<div class="card shadow-lg p-4 mb-4">
  <h5 class="mb-3">🚗 Monitoring Parkir Device 1</h5>
  <!-- Indikator LED -->
  <div class="d-flex justify-content-center gap-3 mb-3">
    <div id="ledHijau1" class="led off"></div>
    <div id="ledKuning1" class="led off"></div>
    <div id="ledMerah1" class="led off"></div>
  </div>
  <p id="jarakVal1" class="fs-2 fw-bold"><?= $latest1['jarak'] ?? '-' ?> cm</p>
  <span id="statusVal1" class="badge bg-primary"><?= $latest1['status'] ?? '-' ?></span>
  <p class="text-muted small mt-2">Update: <span id="waktuVal1"><?= $latest1['waktu'] ?? '-' ?></span></p>
  <!-- Grafik -->
  <div class="mt-4">
    <h6>📊 Grafik Jarak Device 1</h6>
    <canvas id="chartJarak1"></canvas>
  </div>
</div>

<script>
let chart1;
async function loadChart1() {
  const res = await fetch("getdata.php?device=1");
  const data = await res.json();

  const labels = data.map(d => d.waktu);
  const values = data.map(d => d.jarak);

  const ctx = document.getElementById("chartJarak1").getContext("2d");

  if (chart1) {
    chart1.data.labels = labels;
    chart1.data.datasets[0].data = values;
    chart1.update();
  } else {
    chart1 = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Jarak (cm)",
          data: values,
          borderColor: "yellow",
          backgroundColor: "rgba(255,255,0,0.3)",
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
          y: { ticks: { color: "#fff" }, beginAtZero: true, suggestedMax: 250 }
        }
      }
    });
  }
}

async function refreshStatus1() {
  const res = await fetch("getdata.php?device=1");
  const data = await res.json();

  if (data.length > 0) {
    const latest = data[data.length - 1];
    const jarak = parseInt(latest.jarak);
    const status = latest.status;

    document.getElementById("jarakVal1").innerText = jarak + " cm";
    document.getElementById("statusVal1").innerText = status;
    document.getElementById("waktuVal1").innerText = latest.waktu;

    const statusBadge = document.getElementById("statusVal1");

    document.getElementById("ledHijau1").className = "led off";
    document.getElementById("ledKuning1").className = "led off";
    document.getElementById("ledMerah1").className = "led off";

    if (status === "Dekat") {
      statusBadge.className = "badge bg-danger";
      document.getElementById("ledMerah1").className = "led red";
    } else if (status === "Sedang") {
      statusBadge.className = "badge bg-warning text-dark";
      document.getElementById("ledKuning1").className = "led yellow";
    } else if (status === "Jauh") {
      statusBadge.className = "badge bg-success";
      document.getElementById("ledHijau1").className = "led green";
    } else {
      statusBadge.className = "badge bg-secondary";
    }
  }
}

loadChart1();
refreshStatus1();
setInterval(() => { loadChart1(); refreshStatus1(); }, 2000);
</script>
