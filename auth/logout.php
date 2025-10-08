<?php
session_start();
require 'accounting_helper.php';

if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    if (isset($_SESSION['user_id'])) {
        log_accounting($_SESSION['user_id'], $_SESSION['username'], 'logout', '/logout.php');
    }
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Logout</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
  Swal.fire({
    title: 'Anda yakin ingin logout?',
    text: "Sesi Anda akan diakhiri.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, Logout',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "logout.php?confirm=yes";
    } else {
      window.history.back();
    }
  });
</script>
</body>
</html>
