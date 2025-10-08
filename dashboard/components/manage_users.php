<?php
require 'auth_check.php';
require_role(['admin']); // hanya admin
require 'db.php';
require 'accounting_helper.php';

$alert = null; // pesan notifikasi

// ============ Tambah User ============
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $name     = trim($_POST['name']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $db->prepare("INSERT INTO users (username, password, role, name) VALUES (?,?,?,?)");
    $stmt->execute([$username, $password, $role, $name]);

    log_accounting($_SESSION['user_id'], $_SESSION['username'], "create_user:$username", "/manage_users.php");
    header("Location: manage_users.php");
    exit;
}

// ============ Hapus User ============
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id !== $_SESSION['user_id']) { // admin tidak bisa hapus dirinya sendiri
        $stmt = $db->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        log_accounting($_SESSION['user_id'], $_SESSION['username'], "delete_user:$id", "/manage_users.php");
    }
    header("Location: manage_users.php");
    exit;
}

// ============ Reset Password ============
if (isset($_POST['reset_password'])) {
    $id = intval($_POST['id']);
    $newPass = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
    $stmt = $db->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->execute([$newPass, $id]);
    log_accounting($_SESSION['user_id'], $_SESSION['username'], "reset_password_user:$id", "/manage_users.php");
    header("Location: manage_users.php");
    exit;
}

// ============ Pencarian + Pagination ============
$keyword = $_GET['search'] ?? '';
$page    = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit   = 10;
$offset  = ($page - 1) * $limit;

if ($keyword) {
    $like = "%$keyword%";
    $stmt = $db->prepare("SELECT COUNT(*) FROM users 
                          WHERE username LIKE ? OR name LIKE ? OR role LIKE ?");
    $stmt->execute([$like, $like, $like]);
    $total = $stmt->fetchColumn();

    $stmt = $db->prepare("SELECT id, username, role, name, created_at 
                          FROM users 
                          WHERE username LIKE ? OR name LIKE ? OR role LIKE ?
                          ORDER BY id ASC LIMIT $limit OFFSET $offset");
    $stmt->execute([$like, $like, $like]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $total = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stmt = $db->query("SELECT id, username, role, name, created_at 
                        FROM users ORDER BY id ASC LIMIT $limit OFFSET $offset");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$totalPages = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>👥 Manajemen User</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* --- Layout dasar (tema konsisten dengan dashboard) --- */
    :root{
      --bg-gradient-1: #001f3f;
      --bg-gradient-2: #00aaff;
      --card-bg: rgba(255,255,255,0.08);
      --card-radius: 20px;
      --glass-blur: 8px;
    }

    html,body {
      height:100%;
    }

    body {
      background: linear-gradient(135deg, var(--bg-gradient-1), var(--bg-gradient-2));
      min-height: 100vh;
      color: #fff;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing:antialiased;
    }

    .container {
      margin-top: 40px;
      margin-bottom: 60px;
    }

    .card {
      border: none;
      border-radius: var(--card-radius);
      background: var(--card-bg);
      backdrop-filter: blur(var(--glass-blur));
      color: #fff;
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    h2, h5 { font-weight: 700; }
    h2 { letter-spacing: 0.2px; }

    /* tombol */
    .btn {
      border-radius: 12px;
      font-weight: 700;
      padding: 8px 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      transition: transform .18s ease, opacity .18s ease, box-shadow .18s ease;
    }
    .btn:hover { transform: translateY(-2px) scale(1.02); opacity: 0.96; box-shadow: 0 8px 24px rgba(0,0,0,0.3); }

    /* form control gelap */
    .form-control, .form-select {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.06);
      color: #fff;
      height: calc(2.35rem + 6px);
    }
    .form-control:focus, .form-select:focus {
      outline: none;
      box-shadow: 0 0 0 4px rgba(0,170,255,0.12);
      border-color: rgba(0,170,255,0.6);
      background: rgba(255,255,255,0.06);
    }
    .form-control::placeholder { color: rgba(255,255,255,0.65); }

    /* tabel dark + responsif */
    .table-dark-custom thead {
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(0,0,0,0.25));
      color: #fff;
    }
    .table td, .table th { vertical-align: middle; }
    .table thead th { border: 0; font-weight:600; }
    .table tbody tr { background: rgba(0,0,0,0.12); }
    .table tbody tr:nth-child(even) { background: rgba(255,255,255,0.02); }

    /* badge */
    .badge {
      font-size: 0.85rem;
      padding: 6px 10px;
      border-radius: 8px;
      font-weight:600;
    }

    /* pagination */
    .pagination .page-link {
      background: rgba(255,255,255,0.06);
      border: none;
      color: #fff;
      border-radius: 8px;
      margin: 0 4px;
      min-width: 38px;
      text-align:center;
    }
    .pagination .page-item.active .page-link {
      background: linear-gradient(90deg,#00aaff,#00e0ff);
      color:#031025;
      font-weight:700;
    }

    /* input action (reset password) */
    .action-input {
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.05);
      color: #fff;
      width: 180px;
      display: inline-block;
      padding: .35rem .5rem;
      border-radius: 8px;
      vertical-align: middle;
    }
    .action-input::placeholder { color: rgba(255,255,255,0.65); }

    /* ikon dan teks kecil */
    .small-muted { color: rgba(255,255,255,0.75); font-size: .95rem; }

    /* adaptasi pada layar kecil */
    @media (max-width: 768px) {
      .action-input { width: 100%; display: block; margin-bottom: .5rem; }
      .table-responsive { overflow-x:auto; }
      form.d-flex { flex-direction: column; gap: .6rem; }
      form.d-flex .form-control { width:100%; }
      form.d-flex .btn { width: 100%; }
      .card { border-radius: 14px; }
      .container { padding-left:12px;padding-right:12px; }
      .btn-sm { padding: .35rem .6rem; font-size:.82rem; }
    }

    /* aksesibilitas kontras tombol */
    .btn-primary { background: linear-gradient(90deg,#0066cc,#0099ff); border: none; }
    .btn-success { background: linear-gradient(90deg,#1fb16f,#28a745); border: none; color:#fff; }
    .btn-warning { background: linear-gradient(90deg,#f0b84b,#f39c12); border:none; color:#031025; }
    .btn-danger { background: linear-gradient(90deg,#e14b4b,#dc3545); border:none; color:#fff; }

    /* sedikit spacing untuk judul */
    .page-title { text-shadow: 0 2px 14px rgba(0,0,0,0.4); }
  </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
  <h2 class="text-center page-title mb-4">👥 Manajemen User</h2>

      <!-- Notifikasi -->
    <?php if ($alert): ?>
        <div class="p-4 rounded-lg 
            <?= $alert['type'] === 'success' ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300' ?>">
            <?= $alert['msg'] ?>
        </div>
    <?php endif; ?>

    <!-- Form Pencarian -->
<form method="get" class="mb-4">
  <div class="row g-2">
    <div class="<?= $keyword ? 'col-md-6 col-lg-9' : 'col-md-6 col-lg-11' ?>">
      <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>"
             class="form-control" placeholder="Cari username, nama, atau role...">
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary w-100">🔍 Cari</button>
    </div>
    <?php if ($keyword): ?>
    <div class="col-auto">
      <a href="manage_users.php" class="btn btn-secondary w-100">♻️ Reset</a>
    </div>
    <?php endif; ?>
  </div>
</form>

  <!-- Tabel User -->
  <div class="card shadow-lg mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">📋 Daftar User</h5>
        <div class="small-muted">Total: <?= intval($total) ?> user</div>
      </div>

      <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle text-center table-dark-custom">
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Role</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($users) === 0): ?>
              <tr><td colspan="6" class="text-center small-muted">Tidak ada user ditemukan.</td></tr>
            <?php else: ?>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><?= htmlspecialchars($u['id']) ?></td>
                  <td class="text-start"><?= htmlspecialchars($u['username']) ?></td>
                  <td class="text-start"><?= htmlspecialchars($u['name']) ?></td>
                  <td><span class="badge bg-primary"><?= htmlspecialchars($u['role']) ?></span></td>
                  <td><?= htmlspecialchars($u['created_at']) ?></td>
                  <td>
                    <!-- Reset Password -->
                    <form method="post" class="d-inline" style="margin-right:.35rem;">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <input type="password" name="new_password" class="action-input me-2" placeholder="Password Baru" required>
                      <button type="submit" name="reset_password" class="btn btn-warning btn-sm">🔑 Reset</button>
                    </form>

                    <!-- Hapus -->
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                      <a href="manage_users.php?delete=<?= $u['id'] ?>"
                         class="btn btn-danger btn-sm"
                         onclick="return confirm('Yakin hapus user ini?')">🗑 Hapus</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
        <nav class="mt-3">
          <ul class="pagination justify-content-center mb-0">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?search=<?= urlencode($keyword) ?>&page=<?= $p ?>">
                  <?= $p ?>
                </a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>

  <!-- Form Tambah User -->
<div class="card shadow-lg">
  <div class="card-body">
    <h5 class="mb-3">➕ Tambah User Baru</h5>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="dosen">Dosen</option>
            <option value="mahasiswa">Mahasiswa</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-12 d-flex justify-content-end">
          <button type="submit" name="add_user" class="btn btn-success px-4">➕ Tambah</button>
        </div>
      </div>
    </form>
  </div>
</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
