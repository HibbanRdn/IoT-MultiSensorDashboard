<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");

// Data terakhir Device 2
$latest2 = $conn->query("SELECT * FROM parkir WHERE device='Device2' ORDER BY id DESC LIMIT 1")->fetch_assoc();
?>
<div class="card shadow-lg p-4 mb-4">
  <h5 class="mb-3">🚘 Monitoring Parkir Device 2</h5>
  <!-- Indikator LED -->
  <div class="d-flex justify-content-center gap-3 mb-3">
    <div id="ledHijau2" class="led off"></div>
    <div id="ledKuning2" class="led off"></div>
    <div id="ledMerah2" class="led off"></div>
  </div>
  <p id="jarakVal2" class="fs-2 fw-bold"><?= $latest2['jarak'] ?? '-' ?> cm</p>
  <span id="statusVal2" class="badge bg-primary"><?= $latest2['status'] ?? '-' ?></span>
  <p class="text-muted small mt-2">Update: <span id="waktuVal2"><?= $latest2['waktu'] ?? '-' ?></span></p>
  <!-- Grafik -->
  <div class="mt-4">
    <h6>📊 Grafik Jarak Device 2</h6>
    <canvas id="chartJarak2"></canvas>
  </div>
</div>

<script>
let chart2;
async function loadChart2() {
  const res = await fetch("getdata.php?device=2");
  const data = await res.json();

  const labels = data.map(d => d.waktu);
  const values = data.map(d => d.jarak);

  const ctx = document.getElementById("chartJarak2").getContext("2d");

  if (chart2) {
    chart2.data.labels = labels;
    chart2.data.datasets[0].data = values;
    chart2.update();
  } else {
    chart2 = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Jarak (cm)",
          data: values,
          borderColor: "cyan",
          backgroundColor: "rgba(0,255,255,0.3)",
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

async function refreshStatus2() {
  const res = await fetch("getdata.php?device=2");
  const data = await res.json();

  if (data.length > 0) {
    const latest = data[data.length - 1];
    const jarak = parseInt(latest.jarak);
    let status = latest.status;

    // Jika status masih kosong → hitung manual dari jarak
    if (!status || status === "Device2") {
      if (jarak < 10) status = "Dekat";
      else if (jarak < 20) status = "Sedang";
      else status = "Jauh";
    }

    document.getElementById("jarakVal2").innerText = jarak + " cm";
    document.getElementById("statusVal2").innerText = status;
    document.getElementById("waktuVal2").innerText = latest.waktu;

    const statusBadge = document.getElementById("statusVal2");

    document.getElementById("ledHijau2").className = "led off";
    document.getElementById("ledKuning2").className = "led off";
    document.getElementById("ledMerah2").className = "led off";

    if (status === "Dekat") {
      statusBadge.className = "badge bg-danger";
      document.getElementById("ledMerah2").className = "led red";
    } else if (status === "Sedang") {
      statusBadge.className = "badge bg-warning text-dark";
      document.getElementById("ledKuning2").className = "led yellow";
    } else if (status === "Jauh") {
      statusBadge.className = "badge bg-success";
      document.getElementById("ledHijau2").className = "led green";
    } else {
      statusBadge.className = "badge bg-secondary";
    }
  }
}

loadChart2();
refreshStatus2();
setInterval(() => { loadChart2(); refreshStatus2(); }, 2000);
</script>
