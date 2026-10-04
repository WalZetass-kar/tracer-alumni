<?php
/**
 * Alumni Portal - Login Akun Alumni
 * Redesigned with Antislop Craftsmanship: Grounded Institutional Experience.
 */
require_once __DIR__ . '/config/session.php';
startAppSession();

// Check if already logged in as alumni
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'alumni') {
    header("Location: index.php");
    exit;
}

// Check if already logged in as admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: admin/index.php");
    exit;
}

// If session is active but doesn't match a valid role flow, clear it to avoid loops
if (isset($_SESSION['user_id'])) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Settings.php';

$campusName    = getSetting('campus_name',       'POLITEKNIK LP3I PEKANBARU');
$campusShort   = getSetting('campus_short_name',  'LP3I');
$systemTitle   = getSetting('system_title',       'Portal Tracer Study & Alumni');
$campusLogo    = getSetting('campus_logo',        'assets/logo_univ.png');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="theme-color" content="#0f2460">
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="assets/logo_univ.png">
  <link rel="icon" type="image/png" href="<?= htmlspecialchars($campusLogo) ?>">
  <title>Login - <?= htmlspecialchars($systemTitle) ?> | <?= htmlspecialchars($campusShort) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&display=swap" rel="stylesheet">
  <style>
    /* ── Institutional Design Tokens (Antislop: No AI Gradients or Glowing Orbs) ── */
    :root {
      --brand-navy: #0f2460;
      --brand-blue: #1e3a8a;
      --brand-hover: #173b9e;
      --surface-subtle: #f8fafc;
      --surface-border: #e2e8f0;
      --text-main: #0f172a;
      --text-body: #334155;
      --text-muted: #64748b;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    body {
      font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      min-height: 100vh;
      margin: 0;
      background-color: #f1f5f9;
      color: var(--text-body);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    .login-container {
      width: 100%;
      max-width: 960px;
    }

    /* ── Two-Panel Institutional Card ── */
    .auth-card {
      background-color: #ffffff;
      border: 1px solid var(--surface-border);
      border-radius: 12px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 1.05fr 1fr;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    }

    /* ── Left Side: Institutional Identity & Purpose ── */
    .brand-side {
      background: linear-gradient(145deg, #0f2460 0%, #1e3a8a 100%);
      color: #ffffff;
      padding: 44px 38px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
    }

    .brand-logo-badge {
      width: 44px;
      height: 44px;
      background: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4px;
      flex-shrink: 0;
    }

    .brand-logo-badge img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .brand-kicker {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 2px;
    }

    .brand-title {
      font-size: 18px;
      font-weight: 800;
      color: #ffffff;
      line-height: 1.25;
      margin: 0;
    }

    .brand-summary {
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.85);
      line-height: 1.55;
      margin-top: 14px;
      margin-bottom: 28px;
    }

    /* Purposeful Service Highlights */
    .service-highlight-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .service-highlight-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 8px;
      padding: 12px 14px;
    }

    .service-icon-box {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 15px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .service-title {
      font-size: 13px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 2px;
    }

    .service-desc {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.75);
      line-height: 1.4;
      margin: 0;
    }

    .brand-footer-note {
      font-size: 11.5px;
      color: rgba(255, 255, 255, 0.65);
      display: flex;
      align-items: center;
      gap: 6px;
      padding-top: 24px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      margin-top: 24px;
    }

    /* ── Right Side: Alumni Login Form ── */
    .form-side {
      background-color: #ffffff;
      padding: 44px 38px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-kicker {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--brand-blue);
      display: inline-block;
      margin-bottom: 4px;
    }

    .form-heading {
      font-size: 22px;
      font-weight: 800;
      color: var(--text-main);
      margin-bottom: 6px;
    }

    .form-subtext {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
    }

    .form-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--text-body);
      margin-bottom: 6px;
      display: block;
    }

    .input-box {
      position: relative;
    }

    .input-box .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 15px;
    }

    .input-box .form-control {
      padding-left: 38px;
      padding-right: 38px;
      height: 44px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      font-size: 13.5px;
      color: var(--text-main);
      background-color: var(--surface-subtle);
      transition: all 0.15s ease;
    }

    .input-box .form-control:focus {
      background-color: #ffffff;
      border-color: var(--brand-blue);
      box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
    }

    .password-toggle-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: var(--text-muted);
      cursor: pointer;
      padding: 4px;
      font-size: 15px;
    }

    .password-toggle-btn:hover {
      color: var(--text-main);
    }

    .options-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin: 18px 0 22px;
      font-size: 12.5px;
    }

    .options-row .form-check-label {
      color: var(--text-body);
      cursor: pointer;
    }

    .forgot-link {
      color: var(--brand-blue);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.15s ease;
    }

    .forgot-link:hover {
      color: #1d4ed8;
      text-decoration: underline;
    }

    .btn-auth-primary {
      width: 100%;
      height: 44px;
      background-color: var(--brand-navy);
      border: 1px solid var(--brand-navy);
      border-radius: 8px;
      color: #ffffff;
      font-weight: 700;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      transition: background-color 0.15s ease;
      cursor: pointer;
    }

    .btn-auth-primary:hover {
      background-color: var(--brand-hover);
      border-color: var(--brand-hover);
      color: #ffffff;
    }

    .btn-auth-primary:disabled {
      background-color: #94a3b8;
      border-color: #94a3b8;
      cursor: not-allowed;
    }

    .divider-wrap {
      display: flex;
      align-items: center;
      margin: 20px 0 16px;
      text-align: center;
    }

    .divider-wrap::before,
    .divider-wrap::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid var(--surface-border);
    }

    .divider-wrap span {
      padding: 0 12px;
      font-size: 11.5px;
      font-weight: 600;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .btn-auth-secondary {
      width: 100%;
      height: 42px;
      background-color: transparent;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      color: var(--brand-navy);
      font-weight: 600;
      font-size: 13.5px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .btn-auth-secondary:hover {
      background-color: var(--surface-subtle);
      border-color: var(--brand-navy);
      color: var(--brand-navy);
    }

    .back-home-wrap {
      text-align: center;
      margin-top: 18px;
    }

    .back-home-link {
      font-size: 12.5px;
      color: var(--text-muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: color 0.15s ease;
    }

    .back-home-link:hover {
      color: var(--text-main);
    }

    /* Responsive Grid */
    @media (max-width: 820px) {
      .auth-card {
        grid-template-columns: 1fr;
      }
      .brand-side {
        padding: 30px 22px;
      }
      .brand-summary {
        margin-bottom: 16px;
      }
      .form-side {
        padding: 30px 22px;
      }
    }

    @media (max-width: 576px) {
      body {
        padding: 18px 10px;
      }
      .brand-side {
        padding: 22px 16px 20px;
      }
      .brand-summary {
        font-size: 13px;
        margin-bottom: 12px;
      }
      .service-highlight-list {
        display: none;
      }
      .brand-footer-note {
        margin-top: 14px;
        padding-top: 14px;
      }
      .form-side {
        padding: 22px 16px 24px;
      }
      .form-heading {
        font-size: 19px;
      }
      .input-box .form-control {
        font-size: 16px !important;
        height: 46px;
      }
      .btn-auth-primary,
      .btn-auth-secondary {
        min-height: 44px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="auth-card">

      <!-- ══ LEFT PANEL: INSTITUTIONAL IDENTITY & PURPOSE ══ -->
      <div class="brand-side">
        <div>
          <!-- Logo & Campus Info -->
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="brand-logo-badge">
              <img src="<?= htmlspecialchars($campusLogo) ?>" alt="<?= htmlspecialchars($campusShort) ?>">
            </div>
            <div>
              <div class="brand-kicker"><?= htmlspecialchars($campusShort) ?></div>
              <h1 class="brand-title"><?= htmlspecialchars($campusName) ?></h1>
            </div>
          </div>

          <p class="brand-summary">
            Sistem informasi resmi penelusuran jejak alumni, instrumen evaluasi mutu pendidikan vokasi, serta layanan terpadu kartu keanggotaan digital.
          </p>

          <!-- 3 Concrete Value Pillars -->
          <div class="service-highlight-list">
            <div class="service-highlight-item">
              <div class="service-icon-box">
                <i class="bi bi-journal-check"></i>
              </div>
              <div>
                <div class="service-title">Kuesioner Tracer Study</div>
                <p class="service-desc">Pengisian instrumen resmi evaluasi karir lulusan untuk pemenuhan IKU-1 institusi.</p>
              </div>
            </div>

            <div class="service-highlight-item">
              <div class="service-icon-box">
                <i class="bi bi-file-earmark-person"></i>
              </div>
              <div>
                <div class="service-title">Dokumen Alumni Resmi</div>
                <p class="service-desc">Akses dan pencetakan lembar data alumni serta bukti pengisian tracer study resmi.</p>
              </div>
            </div>

            <div class="service-highlight-item">
              <div class="service-icon-box">
                <i class="bi bi-briefcase"></i>
              </div>
              <div>
                <div class="service-title">Bursa Karir Rekanan</div>
                <p class="service-desc">Peluang kerja dan informasi rekrutmen terverifikasi langsung dari mitra industri.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="brand-footer-note">
          <i class="bi bi-shield-check"></i>
          <span>Kerahasiaan data alumni dilindungi sesuai ketentuan institusi.</span>
        </div>
      </div>

      <!-- ══ RIGHT PANEL: AUTHENTICATION FORM ══ -->
      <div class="form-side">
        <div>
          <div class="form-kicker">Autentikasi Akun</div>
          <h2 class="form-heading">Masuk ke Portal</h2>
          <p class="form-subtext">Gunakan username dan kata sandi alumni Anda untuk mengakses layanan.</p>

          <!-- Unified Login Form -->
          <form id="login-form">
            <?= getCsrfTokenInput() ?>
            <input type="hidden" id="user-type" name="user_type" value="alumni">

            <!-- Username Input -->
            <div class="mb-3">
              <label class="form-label" for="username">Username Alumni</label>
              <div class="input-box">
                <i class="bi bi-person input-icon"></i>
                <input id="username" name="username" type="text" placeholder="Masukkan username Anda" required class="form-control" autocomplete="username">
              </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
              <label class="form-label" for="password">Kata Sandi</label>
              <div class="input-box">
                <i class="bi bi-lock input-icon"></i>
                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required class="form-control" autocomplete="current-password">
                <button type="button" id="eye-toggle-btn" class="password-toggle-btn" title="Tampilkan sandi" aria-label="Tampilkan sandi">
                  <i class="bi bi-eye-slash" id="eye-icon"></i>
                </button>
              </div>
            </div>

            <!-- Alert box for validation messages -->
            <div id="alert-box" class="alert d-none mb-3 py-2 px-3" role="alert" style="font-size: 13px; border-radius: 6px;"></div>

            <!-- Actions area -->
            <div class="options-row">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember-me" name="remember_me">
                <label class="form-check-label" for="remember-me">Ingat saya</label>
              </div>
              <a href="forgot_password.php" class="forgot-link">Lupa kata sandi?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submit-btn" class="btn-auth-primary">
              <span>Masuk ke Akun</span>
              <i class="bi bi-arrow-right"></i>
            </button>
          </form>

          <!-- Divider -->
          <div class="divider-wrap">
            <span>Belum Punya Akun?</span>
          </div>

          <!-- Register Action -->
          <a href="register.php" class="btn-auth-secondary">
            <i class="bi bi-person-plus"></i> Registrasi Akun Alumni Baru
          </a>

          <!-- Reset success message -->
          <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
          <div class="alert mt-3 py-2 px-3" style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:6px; color:#065f46; font-size:12.5px;">
            <i class="bi bi-check-circle-fill me-1"></i> Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru.
          </div>
          <?php endif; ?>

          <!-- Back to Homepage Link -->
          <div class="back-home-wrap">
            <a href="home.php" class="back-home-link">
              <i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistrations().then(function(registrations) {
        for (var reg of registrations) {
          reg.unregister();
        }
      }).catch(function(err) {});
    }

    const eyeToggleBtn = document.getElementById('eye-toggle-btn');
    const eyeIcon = document.getElementById('eye-icon');
    const passwordInput = document.getElementById('password');

    // Password view/hide toggle
    eyeToggleBtn.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      eyeIcon.classList.toggle('bi-eye');
      eyeIcon.classList.toggle('bi-eye-slash');
    });

    // Handle form submit via AJAX Fetch
    const form = document.getElementById('login-form');
    const submitBtn = document.getElementById('submit-btn');
    const alertBox = document.getElementById('alert-box');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      alertBox.className = 'alert d-none mb-3 py-2 px-3';
      alertBox.textContent = '';
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Memverifikasi...</span> <div class="spinner-border spinner-border-sm text-light ms-2" role="status"></div>';

      const formData = new FormData(form);

      fetch('api/login.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alertBox.className = 'alert alert-success mb-3 py-2 px-3';
          alertBox.textContent = data.message;
          submitBtn.innerHTML = '<span>Sukses! Mengalihkan...</span>';
          setTimeout(() => { window.location.href = data.redirect || 'index.php'; }, 1000);
        } else {
          alertBox.className = 'alert alert-danger mb-3 py-2 px-3';
          alertBox.textContent = data.message;
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span>Masuk ke Akun</span> <i class="bi bi-arrow-right"></i>';
        }
      })
      .catch(() => {
        alertBox.className = 'alert alert-danger mb-3 py-2 px-3';
        alertBox.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<span>Masuk ke Akun</span> <i class="bi bi-arrow-right"></i>';
      });
    });
  </script>
</body>
</html>
