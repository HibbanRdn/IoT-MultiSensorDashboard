<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? '';
$name = $_SESSION['name'] ?? '-';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .navbar-modern {
    background: linear-gradient(90deg, #0f172a, #1e3a8a, #3b82f6);
  }
  .navbar-modern .nav-link {
    color: #e2e8f0 !important;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 8px;
    padding: 8px 14px;
    margin-right: 6px;
  }
  .navbar-modern .nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: #fff !important;
  }
  .navbar-brand {
    font-weight: 700;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .user-badge {
    background: rgba(255,255,255,0.15);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.9rem;
    color: #f8fafc;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .user-badge i {
    font-size: 1.2rem;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-modern shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <i class="bi bi-cpu"></i> Monitoring IoT
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <?php if ($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="admin_index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="logs.php"><i class="bi bi-journal-text"></i> Logs</a></li>
          <li class="nav-item"><a class="nav-link" href="manage_users.php"><i class="bi bi-people"></i> User</a></li>
        <?php elseif ($role === 'dosen'): ?>
          <li class="nav-item"><a class="nav-link" href="dosen_index.php"><i class="bi bi-car-front"></i> Dashboard Parkir</a></li>
        <?php elseif ($role === 'mahasiswa'): ?>
          <li class="nav-item"><a class="nav-link" href="mahasiswa_index.php"><i class="bi bi-thermometer-half"></i> Dashboard Suhu</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="user-badge">
          <i class="bi bi-person-circle"></i> <?= htmlspecialchars($name) ?> (<?= htmlspecialchars($role) ?>)
        </span>
        <a href="logout.php" class="btn btn-light btn-sm fw-semibold">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </div>
</nav>
