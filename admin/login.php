<?php
/**
 * Admin Portal - Login Page (Khusus Administrator)
 */
require_once dirname(__DIR__) . '/config/session.php';
startAppSession();
require_once dirname(__DIR__) . '/config/Settings.php';

// Kalau sudah login sebagai admin, redirect ke dashboard admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && ($_SESSION['role'] ?? '') === 'admin') {
    header('Location: index.php');
    exit;
}

// Kalau sudah login sebagai alumni, redirect ke dashboard alumni
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'alumni') {
    header('Location: ../index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - <?= htmlspecialchars(getSetting('system_title', 'Portal Alumni')) ?> <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --admin-primary: #1e3a8a;
      --admin-dark: #0f172a;
      --admin-accent: #3b82f6;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 24px;
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }
    .admin-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #fca5a5;
      font-size: 11px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 20px;
    }
    .brand-logo {
      width: 70px;
      height: 70px;
      object-fit: contain;
      margin-bottom: 16px;
      filter: drop-shadow(0 4px 12px rgba(59,130,246,0.3));
    }
    .brand-title {
      font-size: 22px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 4px;
    }
    .brand-sub {
      font-size: 13px;
      color: rgba(255,255,255,0.5);
      margin-bottom: 32px;
    }
    .form-label {
      color: rgba(255,255,255,0.8);
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 6px;
    }
    .form-control {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 10px;
      color: #fff;
      padding: 12px 14px;
      font-size: 14px;
      transition: all 0.2s;
    }
    .form-control:focus {
      background: rgba(255,255,255,0.12);
      border-color: rgba(59,130,246,0.6);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
      color: #fff;
    }
    .form-control::placeholder { color: rgba(255,255,255,0.3); }
    .input-group .form-control { border-right: none; border-radius: 10px 0 0 10px !important; }
    .input-group .btn-toggle {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      border-left: none;
      border-radius: 0 10px 10px 0 !important;
      color: rgba(255,255,255,0.5);
      padding: 0 14px;
      cursor: pointer;
    }
    .input-group .btn-toggle:hover { color: #fff; }
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #1e3a8a, #3b82f6);
      border: none;
      border-radius: 12px;
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      padding: 13px;
      margin-top: 8px;
      cursor: pointer;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }
    .btn-login:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(59,130,246,0.4);
    }
    .btn-login:active { transform: translateY(0); }
    .btn-login.loading { opacity: 0.7; pointer-events: none; }
    #error-msg {
      background: rgba(239,68,68,0.12);
      border: 1px solid rgba(239,68,68,0.3);
      border-radius: 10px;
      color: #fca5a5;
      font-size: 13px;
      padding: 10px 14px;
      margin-top: 12px;
      display: none;
    }
    .divider {
      border-top: 1px solid rgba(255,255,255,0.1);
      margin: 24px 0;
    }
    .alumni-link {
      text-align: center;
      color: rgba(255,255,255,0.45);
      font-size: 13px;
    }
    .alumni-link a {
      color: #93c5fd;
      text-decoration: none;
      font-weight: 600;
    }
    .alumni-link a:hover { color: #fff; text-decoration: underline; }
    @media (max-width: 480px) {
      body { padding: 16px 12px; }
      .login-card { padding: 28px 20px; border-radius: 18px; }
      .form-control { font-size: 16px !important; }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="text-center">
      <img src="../<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="<?= htmlspecialchars(getSetting('campus_short_name', 'Kampus')) ?>" class="brand-logo">
      <div class="brand-title">Admin Portal</div>
      <div class="brand-sub"><?= htmlspecialchars(getSetting('campus_name', 'LP3I Pekanbaru')) ?> &mdash; Sistem Manajemen Alumni</div>
    </div>

    <form id="admin-login-form" novalidate>
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-person me-1"></i>Username Admin</label>
        <input type="text" id="admin-username" class="form-control" placeholder="Username administrator" autocomplete="username" required>
      </div>
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-lock me-1"></i>Password</label>
        <div class="input-group">
          <input type="password" id="admin-password" class="form-control" placeholder="Password administrator" autocomplete="current-password" required>
          <button type="button" class="btn-toggle" id="toggle-pw" tabindex="-1"><i class="bi bi-eye" id="pw-icon"></i></button>
        </div>
      </div>
      <div id="error-msg"><i class="bi bi-exclamation-triangle me-1"></i><span id="error-text"></span></div>
      <button type="submit" class="btn-login" id="login-btn">
        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Admin
      </button>
    </form>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Clean up any legacy Service Worker that could block fetch requests
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistrations().then(function(registrations) {
        for (var reg of registrations) {
          reg.unregister();
        }
      }).catch(function(err) {});
    }

    // Toggle password visibility
    document.getElementById('toggle-pw').addEventListener('click', function() {
      const pw = document.getElementById('admin-password');
      const icon = document.getElementById('pw-icon');
      if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'bi bi-eye-slash';
      } else {
        pw.type = 'password';
        icon.className = 'bi bi-eye';
      }
    });

    // Login form submit
    document.getElementById('admin-login-form').addEventListener('submit', async function(e) {
      e.preventDefault();
      const username = document.getElementById('admin-username').value.trim();
      const password = document.getElementById('admin-password').value;
      const btn = document.getElementById('login-btn');
      const errDiv = document.getElementById('error-msg');
      const errText = document.getElementById('error-text');

      if (!username || !password) {
        errText.textContent = 'Username dan password wajib diisi.';
        errDiv.style.display = 'block';
        return;
      }

      btn.classList.add('loading');
      btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memverifikasi...';
      errDiv.style.display = 'none';

      try {
        const fd = new FormData();
        fd.append('username', username);
        fd.append('password', password);
        fd.append('user_type', 'admin');

        const resp = await fetch('api/login.php', { method: 'POST', body: fd });
        const data = await resp.json();

        if (data.success) {
          btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Berhasil! Mengalihkan...';
          window.location.href = 'index.php';
        } else {
          errText.textContent = data.message || 'Login gagal. Periksa kembali kredensial Anda.';
          errDiv.style.display = 'block';
          btn.classList.remove('loading');
          btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Admin';
        }
      } catch (err) {
        errText.textContent = 'Koneksi ke server gagal. Coba lagi.';
        errDiv.style.display = 'block';
        btn.classList.remove('loading');
        btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Admin';
      }
    });
  </script>
</body>
</html>
