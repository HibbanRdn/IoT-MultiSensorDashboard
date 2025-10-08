<?php
require 'auth_check.php';
require_role(['admin']);
require 'db.php';

$keyword = $_GET['search'] ?? '';
$per_page = isset($_GET['per_page']) && in_array($_GET['per_page'], ['25','50','100','200']) 
            ? (int)$_GET['per_page'] : 25;
$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 
        ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

if ($keyword) {
    $like = "%$keyword%";
    $count_stmt = $db->prepare("SELECT COUNT(*) FROM accounting_logs 
                                WHERE username LIKE ? OR action LIKE ? OR endpoint LIKE ?");
    $count_stmt->execute([$like,$like,$like]);
    $total_rows = $count_stmt->fetchColumn();

    $stmt = $db->prepare("SELECT * FROM accounting_logs 
                          WHERE username LIKE ? OR action LIKE ? OR endpoint LIKE ?
                          ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1,$like);
    $stmt->bindValue(2,$like);
    $stmt->bindValue(3,$like);
    $stmt->bindValue(4,$per_page,PDO::PARAM_INT);
    $stmt->bindValue(5,$offset,PDO::PARAM_INT);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $count_stmt = $db->query("SELECT COUNT(*) FROM accounting_logs");
    $total_rows = $count_stmt->fetchColumn();

    $stmt = $db->prepare("SELECT * FROM accounting_logs 
                          ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1,$per_page,PDO::PARAM_INT);
    $stmt->bindValue(2,$offset,PDO::PARAM_INT);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$total_pages = ceil($total_rows / $per_page);

// Hitung range data yang ditampilkan
$start_row = $total_rows > 0 ? $offset + 1 : 0;
$end_row   = min($offset + $per_page, $total_rows);

// Fungsi bantu buat URL
function page_url($p,$keyword,$per_page){
    return "?search=".urlencode($keyword)."&per_page=".$per_page."&page=".$p;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📜 Accounting Logs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --bg-gradient-1: #001f3f;
      --bg-gradient-2: #00aaff;
      --card-bg: rgba(255,255,255,0.08);
      --card-radius: 20px;
      --glass-blur: 8px;
    }
    body {
      background: linear-gradient(135deg, var(--bg-gradient-1), var(--bg-gradient-2));
      min-height: 100vh; color:#fff; font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
    }
    .container { margin-top:40px; margin-bottom:60px; }
    .card { border:none; border-radius:var(--card-radius); background:var(--card-bg); backdrop-filter:blur(var(--glass-blur)); color:#fff; box-shadow:0 6px 20px rgba(0,0,0,0.3);}
    h2 { font-weight:700; text-shadow:0 2px 14px rgba(0,0,0,0.4);}
    .btn{border-radius:12px;font-weight:700;padding:8px 20px;box-shadow:0 4px 12px rgba(0,0,0,0.25);transition:transform .18s ease,opacity .18s ease;}
    .btn:hover{transform:translateY(-2px) scale(1.02); opacity:0.96;}
    .btn-primary{background:linear-gradient(90deg,#0066cc,#0099ff);border:none;}
    .form-control{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.06);color:#fff;}
    .form-control:focus{outline:none;box-shadow:0 0 0 4px rgba(0,170,255,0.12);border-color:rgba(0,170,255,0.6);background:rgba(255,255,255,0.06);}
    .form-control::placeholder{color:rgba(255,255,255,0.65);}
    .table-dark-custom thead{background:linear-gradient(180deg,rgba(255,255,255,0.03),rgba(0,0,0,0.25));color:#fff;}
    .table td,.table th{vertical-align:middle;} .table thead th{border:0;font-weight:600;}
    .table tbody tr{background:rgba(0,0,0,0.12);} .table tbody tr:nth-child(even){background:rgba(255,255,255,0.03);}
    .small-muted{color:rgba(255,255,255,0.75);font-size:.95rem;}
    .pagination .page-link{background:rgba(255,255,255,0.08);border:none;color:#fff;}
    .pagination .page-link:hover{background:rgba(255,255,255,0.2);}
    .pagination .active .page-link{background:linear-gradient(90deg,#0066cc,#0099ff);}
    @media(max-width:768px){
      .container{padding-left:12px;padding-right:12px;}
      .card{border-radius:14px;}
      .table-responsive{overflow-x:auto;}
      form.d-flex{flex-direction:column;gap:.6rem;}
      form.d-flex .form-control, form.d-flex .btn{width:100%;}
    }
  </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
  <h2 class="text-center mb-4">📜 Accounting Logs</h2>

  <!-- Form Pencarian + Dropdown -->
<form method="get" class="mb-4 d-flex flex-wrap justify-content-between align-items-center">

  <!-- Input Cari di kiri -->
  <div class="d-flex align-items-center flex-grow-1 me-2">
    <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>"
           class="form-control" placeholder="Cari username, action, atau endpoint...">
  </div>

  <!-- Dropdown + Tombol di kanan -->
  <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
    <select name="per_page" class="form-select w-auto">
      <?php foreach ([25,50,100,200] as $opt): ?>
        <option value="<?= $opt ?>" <?= $per_page==$opt?'selected':'' ?>><?= $opt ?>/halaman</option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">🔍 Cari</button>
    <?php if ($keyword): ?>
      <a href="logs.php" class="btn btn-secondary">♻️ Reset</a>
    <?php endif; ?>
  </div>

</form>


  <div class="card shadow-lg">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h5 class="mb-0">🗂 Riwayat Aktivitas</h5>
        <div class="small-muted">
          <?= $keyword ? "Hasil pencarian ($total_rows data)" : "Total $total_rows log" ?>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle text-center table-dark-custom">
          <thead>
            <tr>
              <th>ID</th><th>User ID</th><th>Username</th><th>Action</th>
              <th>Endpoint / Data</th><th>IP</th><th>Waktu</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$logs): ?>
              <tr><td colspan="7" class="text-center small-muted">Tidak ada log ditemukan.</td></tr>
            <?php else: foreach ($logs as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['user_id']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><span class="badge bg-info"><?= htmlspecialchars($row['action']) ?></span></td>
                <td style="max-width:380px; overflow-wrap:break-word;" class="text-start"><?= htmlspecialchars($row['endpoint']) ?></td>
                <td><?= htmlspecialchars($row['ip']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Info Range Data -->
      <div class="small-muted mt-2">
        Menampilkan <?= $start_row ?>–<?= $end_row ?> dari <?= $total_rows ?> data
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
        <nav>
          <ul class="pagination justify-content-center mt-3 flex-wrap">

            <!-- Tombol Prev -->
            <li class="page-item <?= $page<=1?'disabled':'' ?>">
              <a class="page-link" href="<?= page_url(max(1,$page-1),$keyword,$per_page) ?>">⬅️ Prev</a>
            </li>

            <!-- Nomor Halaman Dinamis -->
            <?php
              $start = max(1, $page - 2);
              $end   = min($total_pages, $page + 2);

              if ($start > 1) {
                  echo '<li class="page-item"><a class="page-link" href="'.page_url(1,$keyword,$per_page).'">1</a></li>';
                  if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
              }

              for ($i=$start; $i <= $end; $i++) {
                  $active = $i==$page?'active':'';
                  echo '<li class="page-item '.$active.'"><a class="page-link" href="'.page_url($i,$keyword,$per_page).'">'.$i.'</a></li>';
              }

              if ($end < $total_pages) {
                  if ($end < $total_pages-1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                  echo '<li class="page-item"><a class="page-link" href="'.page_url($total_pages,$keyword,$per_page).'">'.$total_pages.'</a></li>';
              }
            ?>

            <!-- Tombol Next -->
            <li class="page-item <?= $page>=$total_pages?'disabled':'' ?>">
              <a class="page-link" href="<?= page_url(min($total_pages,$page+1),$keyword,$per_page) ?>">Next ➡️</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
