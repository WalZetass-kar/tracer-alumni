<?php
/**
 * Alumni Portal - Lupa Password
 * Alur: Alumni ajukan request → Admin ACC → Alumni buat password baru.
 */
require_once __DIR__ . '/config/session.php';
startAppSession();
require_once __DIR__ . '/config/Settings.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password - <?= htmlspecialchars(getSetting('system_title', 'Portal Alumni')) ?> <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --primary: #1e3a8a; }
    * { box-sizing: border-box; }
    body {
      font-family: 'Outfit', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      background: radial-gradient(circle at 10% 20%, rgb(15,23,42) 0%, rgb(30,58,138) 90%);
    }
    .card-reset {
      background: #fff;
      border-radius: 24px;
      padding: 44px 40px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    @media (max-width: 480px) { .card-reset { padding: 32px 20px; } }

    /* Tabs */
    .fp-tabs { display:flex; background:#f1f5f9; padding:4px; border-radius:12px; margin-bottom:24px; }
    .fp-tab { flex:1; padding:9px; font-size:13px; font-weight:600; border-radius:9px; border:none; background:transparent; color:#64748b; transition:all .2s ease; cursor:pointer; }
    .fp-tab.active { background:#fff; color:var(--primary); box-shadow:0 4px 10px rgba(15,23,42,.06); }

    /* Panels */
    .fp-panel { display:none; }
    .fp-panel.active { display:block; }

    /* Input wrapper */
    .iw { position:relative; }
    .iw .icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:16px; pointer-events:none; }
    .iw input, .iw input.form-control { padding-left:42px; height:48px; border-radius:12px; font-size:14px; border:1px solid #cbd5e1; transition:all .2s; }
    .iw input:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(30,58,138,.08); outline:none; }

    .btn-primary-custom { height:48px; border-radius:24px; background:var(--primary); border:none; color:#fff; font-weight:700; font-size:15px; transition:all .3s; width:100%; display:flex; align-items:center; justify-content:center; gap:8px; }
    .btn-primary-custom:hover { background:#1d4ed8; transform:translateY(-1px); box-shadow:0 10px 25px rgba(30,58,138,.25); }
    .btn-primary-custom:disabled { background:#94a3b8; transform:none; box-shadow:none; }

    .step-badge { width:26px; height:26px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; flex-shrink:0; }
    .back-link { color:#64748b; text-decoration:none; font-size:13px; }
    .back-link:hover { color:var(--primary); }

    /* Status card */
    .status-card { padding:16px; border-radius:14px; border:1px solid #e2e8f0; }
    .status-pending  { background:#fffbeb; border-color:#fde68a; }
    .status-approved { background:#f0fdf4; border-color:#86efac; }
    .status-none     { background:#f8fafc; border-color:#e2e8f0; }

    .form-group { margin-bottom:16px; }
  </style>
</head>
<body>
  <div class="card-reset">

    <!-- Logo & Heading -->
    <div class="text-center mb-4">
      <img src="<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="<?= htmlspecialchars(getSetting('campus_short_name', 'Kampus')) ?>" width="60" height="60" style="object-fit:contain;">
      <h4 class="fw-bold mt-3 mb-1" style="color:#1e3a8a;">Lupa Password?</h4>
      <p class="text-muted small mb-0"><?= htmlspecialchars(getSetting('system_title', 'Alumni Portal')) ?> <?= htmlspecialchars(getSetting('campus_name', 'LP3I Pekanbaru')) ?></p>
    </div>

    <!-- Tabs -->
    <div class="fp-tabs" role="tablist">
      <button class="fp-tab active" id="tab-request" onclick="switchTab('request')">
        <i class="bi bi-send me-1"></i>Ajukan Request
      </button>
      <button class="fp-tab" id="tab-check" onclick="switchTab('check')">
        <i class="bi bi-search me-1"></i>Cek Status
      </button>
    </div>

    <!-- ── PANEL 1: Ajukan Request ── -->
    <div class="fp-panel active" id="panel-request">

      <!-- How it works -->
      <div class="mb-4 p-3 rounded-3" style="background:#f8faff;border:1px solid #dbeafe;">
        <p class="fw-semibold small mb-2" style="color:#1e3a8a;">Cara Reset Password:</p>
        <div class="d-flex gap-2 align-items-start mb-2">
          <span class="step-badge" style="background:#1e3a8a;color:#fff;">1</span>
          <p class="mb-0 small text-muted">Masukkan Username dan Email yang terdaftar, lalu klik "Ajukan".</p>
        </div>
        <div class="d-flex gap-2 align-items-start mb-2">
          <span class="step-badge" style="background:#1e3a8a;color:#fff;">2</span>
          <p class="mb-0 small text-muted">Tunggu Admin menyetujui (ACC) pengajuan Anda.</p>
        </div>
        <div class="d-flex gap-2 align-items-start">
          <span class="step-badge" style="background:#16a34a;color:#fff;">3</span>
          <p class="mb-0 small text-muted">Setelah di-ACC, buka tab <b>"Cek Status"</b> untuk membuat password baru.</p>
        </div>
      </div>

      <!-- Alert -->
      <div id="req-alert" class="d-none mb-3 p-3 rounded-3" style="font-size:13.5px;"></div>

      <!-- Form -->
      <form id="request-form" onsubmit="submitRequest(event)">
        <div class="form-group">
          <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Username / NIM</label>
          <div class="iw">
            <i class="bi bi-person-fill icon"></i>
            <input type="text" id="req-username" name="username" class="form-control" placeholder="Masukkan username Anda" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Email Terdaftar</label>
          <div class="iw">
            <i class="bi bi-envelope-fill icon"></i>
            <input type="email" id="req-email" name="email" class="form-control" placeholder="contoh@email.com" required>
          </div>
        </div>
        <button type="submit" id="req-btn" class="btn-primary-custom mt-2">
          <i class="bi bi-send-fill"></i>
          <span id="req-btn-text">Ajukan Request</span>
        </button>
      </form>
    </div>

    <!-- ── PANEL 2: Cek Status & Set Password ── -->
    <div class="fp-panel" id="panel-check">

      <p class="text-muted small mb-3">Masukkan data Anda untuk mengecek status pengajuan.</p>

      <!-- Alert -->
      <div id="chk-alert" class="d-none mb-3 p-3 rounded-3" style="font-size:13.5px;"></div>

      <!-- Check form -->
      <form id="check-form" onsubmit="checkStatus(event)">
        <div class="form-group">
          <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Username / NIM</label>
          <div class="iw">
            <i class="bi bi-person-fill icon"></i>
            <input type="text" id="chk-username" name="username" class="form-control" placeholder="Masukkan username Anda" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Email Terdaftar</label>
          <div class="iw">
            <i class="bi bi-envelope-fill icon"></i>
            <input type="email" id="chk-email" name="email" class="form-control" placeholder="contoh@email.com" required>
          </div>
        </div>
        <button type="submit" id="chk-btn" class="btn-primary-custom mt-2">
          <i class="bi bi-search"></i>
          <span id="chk-btn-text">Cek Status</span>
        </button>
      </form>

      <!-- Status result -->
      <div id="status-result" class="d-none mt-4"></div>

      <!-- Set new password form (shows only when approved) -->
      <div id="newpass-form-wrap" class="d-none mt-3">
        <hr>
        <h6 class="fw-bold mb-3" style="color:#1e3a8a;"><i class="bi bi-key-fill me-2"></i>Buat Password Baru</h6>
        <div id="newpass-alert" class="d-none mb-3 p-3 rounded-3" style="font-size:13.5px;"></div>
        <form id="newpass-form" onsubmit="setNewPassword(event)">
          <div class="form-group">
            <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Password Baru</label>
            <div class="iw">
              <i class="bi bi-lock-fill icon"></i>
              <input type="password" id="new-password" name="new_password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Konfirmasi Password</label>
            <div class="iw">
              <i class="bi bi-lock-fill icon"></i>
              <input type="password" id="confirm-password" name="confirm_pass" class="form-control" placeholder="Ulangi password baru" required minlength="6">
            </div>
          </div>
          <button type="submit" id="newpass-btn" class="btn-primary-custom mt-2">
            <i class="bi bi-shield-check-fill"></i>
            <span id="newpass-btn-text">Simpan Password Baru</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Back to login -->
    <div class="text-center mt-4">
      <a href="login.php" class="back-link">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
      </a>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Track credentials used in check panel so we can pass to set-password
  let savedUsername = '';
  let savedEmail    = '';

  function switchTab(tab) {
    document.querySelectorAll('.fp-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.fp-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
  }

  function showAlert(elId, msg, type) {
    const el = document.getElementById(elId);
    const colors = {
      success: { bg:'#f0fdf4', border:'#86efac', color:'#16a34a' },
      danger:  { bg:'#fef2f2', border:'#fecaca', color:'#dc2626' },
      warning: { bg:'#fffbeb', border:'#fde68a', color:'#d97706' },
      info:    { bg:'#eff6ff', border:'#bfdbfe', color:'#1e3a8a' },
    };
    const c = colors[type] || colors.info;
    el.style.background   = c.bg;
    el.style.border       = `1px solid ${c.border}`;
    el.style.color        = c.color;
    el.style.borderRadius = '12px';
    el.innerHTML = msg;
    el.classList.remove('d-none');
  }

  // ── Submit request ──────────────────────────────────────────────────
  function submitRequest(e) {
    e.preventDefault();
    const btn  = document.getElementById('req-btn');
    const span = document.getElementById('req-btn-text');
    const username = document.getElementById('req-username').value.trim();
    const email    = document.getElementById('req-email').value.trim();

    btn.disabled = true;
    span.textContent = 'Mengirim...';
    document.getElementById('req-alert').classList.add('d-none');

    const fd = new FormData();
    fd.append('action',   'submit');
    fd.append('username', username);
    fd.append('email',    email);

    fetch('api/reset_request.php', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(data => {
        btn.disabled = false;
        span.textContent = 'Ajukan Request';
        if (data.success) {
          showAlert('req-alert',
            `<i class="bi bi-check-circle-fill me-2"></i>${data.message}`,
            data.already ? 'warning' : 'success'
          );
        } else {
          showAlert('req-alert',
            `<i class="bi bi-exclamation-triangle-fill me-2"></i>${data.message}`,
            'danger'
          );
        }
      })
      .catch(() => {
        btn.disabled = false;
        span.textContent = 'Ajukan Request';
        showAlert('req-alert', 'Terjadi kesalahan jaringan. Coba lagi.', 'danger');
      });
  }

  // ── Check status ────────────────────────────────────────────────────
  function checkStatus(e) {
    e.preventDefault();
    const btn  = document.getElementById('chk-btn');
    const span = document.getElementById('chk-btn-text');
    const username = document.getElementById('chk-username').value.trim();
    const email    = document.getElementById('chk-email').value.trim();

    btn.disabled = true;
    span.textContent = 'Mengecek...';
    document.getElementById('chk-alert').classList.add('d-none');
    document.getElementById('status-result').classList.add('d-none');
    document.getElementById('newpass-form-wrap').classList.add('d-none');

    const fd = new FormData();
    fd.append('action',   'check_status');
    fd.append('username', username);
    fd.append('email',    email);

    fetch('api/reset_request.php', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(data => {
        btn.disabled = false;
        span.textContent = 'Cek Status';

        if (!data.success) {
          showAlert('chk-alert', `<i class="bi bi-exclamation-triangle-fill me-2"></i>${data.message}`, 'danger');
          return;
        }

        savedUsername = username;
        savedEmail    = email;

        const resultEl = document.getElementById('status-result');
        resultEl.classList.remove('d-none');

        if (data.status === 'none') {
          resultEl.innerHTML = `
            <div class="status-card status-none">
              <i class="bi bi-inbox me-2 text-muted"></i>
              <span class="text-muted small">Tidak ada pengajuan aktif. Silakan buat pengajuan di tab "Ajukan Request".</span>
            </div>`;
        } else if (data.status === 'pending') {
          resultEl.innerHTML = `
            <div class="status-card status-pending">
              <div class="fw-semibold" style="color:#d97706;"><i class="bi bi-clock-fill me-2"></i>Menunggu ACC Admin</div>
              <p class="mb-0 small text-muted mt-1">Pengajuan Anda sedang menunggu persetujuan Admin. Coba cek kembali nanti.</p>
            </div>`;
        } else if (data.status === 'approved') {
          resultEl.innerHTML = `
            <div class="status-card status-approved">
              <div class="fw-semibold" style="color:#16a34a;"><i class="bi bi-check-circle-fill me-2"></i>Disetujui oleh Admin!</div>
              <p class="mb-0 small text-muted mt-1">Silakan buat password baru Anda di bawah ini.</p>
            </div>`;
          document.getElementById('newpass-form-wrap').classList.remove('d-none');
        }
      })
      .catch(() => {
        btn.disabled = false;
        span.textContent = 'Cek Status';
        showAlert('chk-alert', 'Terjadi kesalahan jaringan. Coba lagi.', 'danger');
      });
  }

  // ── Set new password ────────────────────────────────────────────────
  function setNewPassword(e) {
    e.preventDefault();
    const btn      = document.getElementById('newpass-btn');
    const span     = document.getElementById('newpass-btn-text');
    const newPass  = document.getElementById('new-password').value;
    const confPass = document.getElementById('confirm-password').value;

    document.getElementById('newpass-alert').classList.add('d-none');

    if (newPass !== confPass) {
      showAlert('newpass-alert', '<i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi password tidak cocok.', 'danger');
      return;
    }

    btn.disabled = true;
    span.textContent = 'Menyimpan...';

    const fd = new FormData();
    fd.append('action',       'set_password');
    fd.append('username',     savedUsername);
    fd.append('email',        savedEmail);
    fd.append('new_password', newPass);
    fd.append('confirm_pass', confPass);

    fetch('api/reset_request.php', { method: 'POST', body: fd })
      .then(r => r.json())
      .then(data => {
        btn.disabled = false;
        span.textContent = 'Simpan Password Baru';
        if (data.success) {
          showAlert('newpass-alert',
            `<i class="bi bi-check-circle-fill me-2"></i>${data.message} <a href="login.php" class="fw-bold ms-1">Login sekarang →</a>`,
            'success'
          );
          document.getElementById('newpass-form').reset();
          document.getElementById('newpass-form-wrap').style.pointerEvents = 'none';
        } else {
          showAlert('newpass-alert', `<i class="bi bi-exclamation-triangle-fill me-2"></i>${data.message}`, 'danger');
        }
      })
      .catch(() => {
        btn.disabled = false;
        span.textContent = 'Simpan Password Baru';
        showAlert('newpass-alert', 'Terjadi kesalahan jaringan. Coba lagi.', 'danger');
      });
  }
  </script>
</body>
</html>
