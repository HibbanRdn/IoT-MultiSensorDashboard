<?php
session_start();
require 'db.php';
require 'accounting_helper.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // simpan ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        // catat log
        log_accounting($user['id'], $user['username'], 'login', '/login.php');

        // redirect sesuai role
        if ($user['role'] === 'admin') {
            header("Location: admin_index.php");
        } elseif ($user['role'] === 'dosen') {
            header("Location: dosen_index.php");
        } elseif ($user['role'] === 'mahasiswa') {
            header("Location: mahasiswa_index.php");
        } else {
            header("Location: login.php"); // fallback
        }
        exit;
    } else {
        $error = "Username atau password salah!";
        log_accounting(null, $username, 'failed_login', '/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Sistem Monitoring</title>
  <link href="https://fonts.googleapis.com/css2?family=Dongle:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    :root{
  --color-bg1: #0a192f;   /* navy tua */
  --color-bg2: #112240;   /* navy medium */
  --accent1:   #1e3a8a;   /* biru navy */
  --accent2:   #3b82f6;   /* biru cerah */
  --accent3:   rgba(59,130,246,0.4); /* bayangan biru */
}

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: 'Dongle', sans-serif;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      background: linear-gradient(-45deg, var(--color-bg1), var(--color-bg2), var(--accent1), var(--accent2));
      background-size: 400% 400%;
      animation: gradientMove 15s ease infinite;
      color: #111;
      font-size: 22px;
    }

    @keyframes gradientMove{
      0%{ background-position:0% 50% }
      50%{ background-position:100% 50% }
      100%{ background-position:0% 50% }
    }

    .page-wrap{
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .login-wrapper{
      width: min(92vw, 920px);
      min-width: 320px;
      display: flex;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 18px 40px rgba(2,6,23,0.45);
      background: transparent;
      min-height: 420px;
    }

    /* LEFT PANEL */
    .left-panel{
      flex: 1;
      min-width: 280px;
      display:flex;
      align-items:flex-end;
      justify-content:flex-start;
      padding: 28px;
      color: white;
      position:relative;
      background: url('rektor.jpg') center/cover no-repeat,
                  linear-gradient(135deg, var(--accent1), var(--accent2));
    }
    .left-panel::before{
      content:"";
      position:absolute;
      inset:0;
      background: rgba(0,0,0,0.55); /* layer hitam transparan */
      z-index:1;
    }
    .left-panel .left-content{
      position:relative;
      z-index:2;
      max-width: 85%;
    }
    .left-panel h3{
      margin:0 0 10px 0;
      letter-spacing:0.6px;
      font-weight:700;
      font-size: 48px; /* lebih besar */
    }
    .left-panel p{
      margin:0;
      opacity:0.9;
      font-size: 26px; /* lebih besar */
    }

    /* RIGHT PANEL */
    .right-panel{
      flex: 1;
      padding: 40px;
      background: rgba(255,255,255,0.98);
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap:14px;
    }

    .logo{
      display:block;
      width: 90px;
      height: 90px;
      margin: 0 auto 12px;
      object-fit:contain;
      border-radius:10px;
    }

    .right-panel h2{
      text-align:center;
      margin: 8px 0 28px 0;
      font-size: 42px;  /* lebih besar */
      color: #222;
    }

    .form-group{ margin-bottom:20px }
    label{
      display:block;
      margin-bottom:8px;
      color:#333;
      font-size: 22px; /* lebih besar */
      font-weight: 600;
    }
    input[type="text"],
    input[type="password"]{
      width:100%;
      padding:14px 16px;
      border-radius:10px;
      border:1px solid #e6e6e6;
      transition: all .18s ease;
      font-size:18px;
      background: #fff;
    }
    input[type="text"]:focus,
    input[type="password"]:focus{
      outline:none;
      box-shadow: 0 6px 18px var(--accent3);
      border-color: var(--accent1);
    }

    .btn{
      width:100%;
      padding:14px;
      border-radius:12px;
      border:none;
      cursor:pointer;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      color:white;
      font-weight:700;
      font-size:20px;
      box-shadow: 0 12px 30px rgba(102,126,234,0.18);
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .btn:hover{ transform: translateY(-3px); box-shadow: 0 18px 40px rgba(102,126,234,0.22) }

    .error {
      color: #ef4444;
      text-align:center;
      margin-top:8px;
    }

    @media (max-width:760px){
      .login-wrapper{
        flex-direction:column;
        width: min(96vw,540px);
        min-height: auto;
      }
      .login-wrapper .left-panel{
        min-height:160px;
        width:100%;
        border-radius:14px 14px 0 0;
        align-items:center;
        justify-content:center;
        text-align:center;
      }
      .login-wrapper .right-panel{
        border-radius:0 0 14px 14px;
        padding:24px;
      }
      .left-panel h3{ font-size:32px }
      .left-panel p{ font-size:18px }
    }
  </style>
</head>
<body>
  <div class="page-wrap">
    <div class="login-wrapper" role="main" aria-labelledby="login-title">
      <aside class="left-panel">
        <div class="left-content">
          <h3>SELAMAT DATANG</h3>
          <p>Sistem Monitoring IoT</p>
        </div>
      </aside>

      <section class="right-panel">
        <?php if (file_exists(__DIR__ . '/unila.png')): ?>
         <img src="unila.png" alt="Logo" class="logo">
        <?php endif; ?>

        <h2 id="login-title">Silakan Login</h2>

        <form method="POST" action="">
          <div class="form-group">
            <label for="username">Akun Pengguna</label>
            <input id="username" type="text" name="username" placeholder="Masukkan Akun Pengguna" required>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" placeholder="Masukkan Kata Sandi" required>
          </div>

          <button class="btn" type="submit">Masuk</button>
        </form>

        <?php if (!empty($error)): ?>
          <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
      </section>
    </div>
  </div>
</body>
</html>
