<?php
/**
 * Alumni Portal - Registration Page
 * Redesigned with Antislop Craftsmanship: Grounded Institutional Multi-Step Setup.
 */
require_once __DIR__ . '/config/Database.php';

// Check for maintenance mode
if (\Config\Database::$maintenance_mode) {
    if (session_status() === PHP_SESSION_NONE) {
        require_once __DIR__ . '/config/session.php';
        \startAppSession();
    }
    if (($_SESSION['role'] ?? '') !== 'admin') {
        include __DIR__ . '/maintenance.php';
        exit;
    }
}

require_once __DIR__ . '/config/Settings.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
use Controllers\AuthController;

if (AuthController::isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$campusName    = getSetting('campus_name',       'POLITEKNIK LP3I PEKANBARU');
$campusShort   = getSetting('campus_short_name',  'LP3I');
$systemTitle   = getSetting('system_title',       'Portal Tracer Study & Alumni');
$campusLogo    = getSetting('campus_logo',        'assets/logo_univ.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Alumni - <?= htmlspecialchars($systemTitle) ?> | <?= htmlspecialchars($campusShort) ?></title>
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
      --accent-green: #059669;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      -webkit-font-smoothing: antialiased;
      background-color: #f1f5f9;
      color: var(--text-body);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
      line-height: 1.5;
    }

    .register-wrapper {
      width: 100%;
      max-width: 640px;
    }

    /* ── Brand Top Header ── */
    .brand-top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      padding: 0 4px;
    }

    .brand-logo-frame {
      width: 38px;
      height: 38px;
      border-radius: 8px;
      background: #ffffff;
      border: 1px solid var(--surface-border);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4px;
      flex-shrink: 0;
    }

    .brand-logo-frame img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .login-return-link {
      font-size: 13px;
      color: var(--text-muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      transition: color 0.15s ease;
    }

    .login-return-link strong {
      color: var(--brand-blue);
    }

    .login-return-link:hover strong {
      text-decoration: underline;
    }

    /* ── Setup Card Container ── */
    .setup-card {
      background: #ffffff;
      border-radius: 12px;
      border: 1px solid var(--surface-border);
      box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
      padding: 36px 36px 28px;
      display: flex;
      flex-direction: column;
      min-height: 520px;
      position: relative;
    }

    /* ── Stepper Navigation Bar ── */
    .stepper-nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      margin-bottom: 28px;
      padding: 0 8px;
    }

    .stepper-track {
      position: absolute;
      top: 15px;
      left: 36px;
      right: 36px;
      height: 2px;
      background-color: var(--surface-border);
      z-index: 1;
    }

    .stepper-track-fill {
      height: 100%;
      background-color: var(--brand-blue);
      transition: width 0.3s ease;
      width: 0%;
    }

    .step-node {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
    }

    .step-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background-color: #ffffff;
      border: 2px solid var(--surface-border);
      color: var(--text-muted);
      font-size: 12px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.25s ease;
    }

    .step-node.active .step-circle {
      border-color: var(--brand-navy);
      background-color: var(--brand-navy);
      color: #ffffff;
      box-shadow: 0 0 0 3px rgba(15, 36, 96, 0.15);
    }

    .step-node.done .step-circle {
      border-color: var(--accent-green);
      background-color: var(--accent-green);
      color: #ffffff;
    }

    .step-label {
      font-size: 11px;
      font-weight: 600;
      color: var(--text-muted);
      transition: color 0.25s ease;
      white-space: nowrap;
    }

    .step-node.active .step-label {
      color: var(--brand-navy);
      font-weight: 700;
    }

    .step-node.done .step-label {
      color: var(--text-body);
    }

    /* ── Step Section Transitions ── */
    .step-section {
      display: none;
      flex: 1;
      flex-direction: column;
      animation: fadeInSmooth 0.25s ease forwards;
    }

    .step-section.active {
      display: flex;
    }

    @keyframes fadeInSmooth {
      from { opacity: 0; transform: translateY(8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .step-header {
      margin-bottom: 22px;
      text-align: center;
    }

    .step-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background-color: #eff6ff;
      border: 1px solid #bfdbfe;
      color: var(--brand-blue);
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 4px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 8px;
    }

    .step-title {
      font-size: 20px;
      font-weight: 800;
      color: var(--text-main);
      margin-bottom: 4px;
    }

    .step-subtext {
      font-size: 13px;
      color: var(--text-muted);
      max-width: 480px;
      margin: 0 auto;
    }

    /* ── Form Controls & Field Groups ── */
    .field-group {
      margin-bottom: 15px;
    }

    .field-group label {
      font-size: 11.5px;
      font-weight: 600;
      color: var(--text-body);
      display: block;
      margin-bottom: 5px;
    }

    .inp-wrap {
      position: relative;
    }

    .inp-wrap .inp-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 14px;
      pointer-events: none;
    }

    .inp-wrap input,
    .inp-wrap select {
      width: 100%;
      height: 42px;
      padding: 0 12px 0 36px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background-color: var(--surface-subtle);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--text-main);
      transition: all 0.15s ease;
      outline: none;
    }

    .inp-wrap input:focus,
    .inp-wrap select:focus {
      border-color: var(--brand-blue);
      background-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
    }

    .two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .validation-indicator {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 14px;
      display: flex;
      align-items: center;
      pointer-events: none;
    }

    .password-toggle-btn {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: var(--text-muted);
      cursor: pointer;
      padding: 4px;
      font-size: 14px;
    }

    .password-toggle-btn:hover {
      color: var(--text-main);
    }

    /* ── Status Option Cards ── */
    .status-option-card {
      border: 1px solid var(--surface-border);
      border-radius: 8px;
      padding: 12px 8px;
      text-align: center;
      cursor: pointer;
      background-color: var(--surface-subtle);
      transition: all 0.15s ease;
      color: var(--text-muted);
    }

    .status-option-card i {
      font-size: 20px;
      display: block;
      margin-bottom: 4px;
      color: var(--text-muted);
      transition: color 0.15s ease;
    }

    .status-option-card span {
      font-size: 12.5px;
      font-weight: 600;
      display: block;
    }

    .status-option-card:hover {
      border-color: var(--brand-blue);
      background-color: #ffffff;
      color: var(--brand-navy);
    }

    .status-option-card:hover i {
      color: var(--brand-blue);
    }

    .status-option-card.selected {
      border-color: var(--brand-blue);
      background-color: #eff6ff;
      color: var(--brand-navy);
      box-shadow: 0 0 0 2px rgba(30, 58, 138, 0.15);
    }

    .status-option-card.selected i {
      color: var(--brand-navy);
    }

    /* ── Status Detail Panels ── */
    .status-detail-panel {
      background-color: #f8fafc;
      border: 1px solid var(--surface-border);
      border-left: 3px solid var(--brand-navy);
      border-radius: 8px;
      padding: 0 16px;
      margin-top: 0;
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .status-detail-panel.show-smooth {
      padding: 14px 16px;
      margin-top: 12px;
      opacity: 1;
      max-height: 500px;
    }

    .status-detail-header {
      font-size: 11px;
      font-weight: 700;
      color: var(--brand-navy);
      margin-bottom: 12px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    /* ── Avatar Dropzone ── */
    .avatar-dropzone {
      border: 2px dashed #cbd5e1;
      border-radius: 8px;
      background-color: var(--surface-subtle);
      padding: 24px 18px;
      text-align: center;
      cursor: pointer;
      transition: all 0.15s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
    }

    .avatar-dropzone:hover,
    .avatar-dropzone.dragover {
      border-color: var(--brand-blue);
      background-color: #eff6ff;
    }

    .avatar-preview-box {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      border: 3px solid #ffffff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      object-fit: cover;
      margin-bottom: 12px;
      background-color: #e2e8f0;
    }

    /* ── Confirmation Summary Card ── */
    .summary-card {
      background-color: var(--surface-subtle);
      border: 1px solid var(--surface-border);
      border-radius: 8px;
      padding: 18px;
      margin-bottom: 16px;
      text-align: left;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      padding: 6px 0;
      font-size: 13px;
      border-bottom: 1px solid #eef2f6;
    }

    .summary-item:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .summary-item .label {
      color: var(--text-muted);
    }

    .summary-item .val {
      font-weight: 600;
      color: var(--text-main);
    }

    /* ── Navigation Bottom Bar ── */
    .nav-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid var(--surface-border);
    }

    .btn-stepper-back {
      background: transparent;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 8px 18px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      color: var(--text-muted);
      cursor: pointer;
      transition: all 0.15s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-stepper-back:hover {
      border-color: var(--brand-navy);
      color: var(--brand-navy);
      background-color: var(--surface-subtle);
    }

    .btn-stepper-back.invisible-btn {
      visibility: hidden;
      pointer-events: none;
    }

    .btn-stepper-next {
      background-color: var(--brand-navy);
      border: 1px solid var(--brand-navy);
      border-radius: 8px;
      padding: 9px 24px;
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 700;
      color: #ffffff;
      cursor: pointer;
      transition: background-color 0.15s ease;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }

    .btn-stepper-next:hover {
      background-color: var(--brand-hover);
      border-color: var(--brand-hover);
    }

    .btn-stepper-next:disabled {
      background-color: #94a3b8;
      border-color: #94a3b8;
      cursor: not-allowed;
    }

    .btn-stepper-next.success-btn {
      background-color: var(--accent-green);
      border-color: var(--accent-green);
    }

    .btn-stepper-next.success-btn:hover {
      background-color: #047857;
      border-color: #047857;
    }

    .step-counter {
      font-size: 12px;
      color: var(--text-muted);
      font-weight: 500;
    }

    /* ── Overlay Transisi Penyelesaian Akun ── */
    #getting-ready-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(15, 23, 42, 0.95);
      z-index: 9999;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      text-align: center;
      padding: 20px;
    }

    @media (max-width: 576px) {
      body {
        padding: 20px 12px;
      }
      .setup-card {
        padding: 22px 16px 20px;
        min-height: auto;
      }
      .two-col {
        grid-template-columns: 1fr;
        gap: 12px;
      }
      .stepper-nav {
        padding: 0 4px;
        margin-bottom: 34px;
      }
      .step-circle {
        width: 30px;
        height: 30px;
        font-size: 11.5px;
      }
      .stepper-track {
        top: 14px;
        left: 20px;
        right: 20px;
      }
    }

    @media (max-width: 480px) {
      body {
        padding: 16px 8px;
      }
      .setup-card {
        padding: 18px 12px 18px;
        border-radius: 12px;
      }
      .brand-top-bar {
        margin-bottom: 14px;
      }
      /* Prevent stepper label collisions on narrow screens */
      .step-node:not(.active) .step-label {
        display: none;
      }
      .step-node.active .step-label {
        position: absolute;
        top: 34px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
        text-align: center;
      }
      /* Prevent iOS zoom */
      .form-control, .form-select {
        font-size: 16px !important;
      }
      .btn-stepper-next, .btn-stepper-back {
        min-height: 44px;
      }
      .status-option-card {
        padding: 10px 6px;
      }
      .status-option-card span {
        font-size: 11.5px;
      }
    }
  </style>
</head>
<body>

  <div class="register-wrapper">
    
    <!-- Top Brand Header -->
    <div class="brand-top-bar">
      <div class="d-flex align-items-center gap-2.5">
        <div class="brand-logo-frame">
          <img src="<?= htmlspecialchars($campusLogo) ?>" alt="<?= htmlspecialchars($campusShort) ?>">
        </div>
        <div>
          <div class="fw-bold" style="font-size:13.5px; color:var(--brand-navy); line-height:1.2;">
            <?= htmlspecialchars($campusName) ?>
          </div>
          <div class="text-muted" style="font-size:11.5px; line-height:1.2;">
            Pendaftaran Akun Alumni Baru
          </div>
        </div>
      </div>
      <a href="login.php" class="login-return-link">
        <span class="d-none d-sm-inline">Sudah punya akun?</span> <strong>Masuk</strong> <i class="bi bi-box-arrow-in-right"></i>
      </a>
    </div>

    <!-- Setup Card -->
    <div class="setup-card">

      <!-- Stepper Navigation (5 Concrete Nodes) -->
      <div class="stepper-nav">
        <div class="stepper-track">
          <div class="stepper-track-fill" id="stepper-progress"></div>
        </div>

        <div class="step-node active" id="node-1">
          <div class="step-circle" id="circle-1">1</div>
          <div class="step-label">Akun</div>
        </div>
        <div class="step-node" id="node-2">
          <div class="step-circle" id="circle-2">2</div>
          <div class="step-label">Biodata</div>
        </div>
        <div class="step-node" id="node-3">
          <div class="step-circle" id="circle-3">3</div>
          <div class="step-label">Akademik</div>
        </div>
        <div class="step-node" id="node-4">
          <div class="step-circle" id="circle-4">4</div>
          <div class="step-label">Foto</div>
        </div>
        <div class="step-node" id="node-5">
          <div class="step-circle" id="circle-5">5</div>
          <div class="step-label">Selesai</div>
        </div>
      </div>

      <!-- ══════════════════════════════════════
           STEP 1 — KREDENSIAL AKUN
      ══════════════════════════════════════ -->
      <div class="step-section active" id="step-1">
        <div class="step-header">
          <div class="step-badge"><i class="bi bi-shield-lock-fill"></i> Langkah 1</div>
          <h2 class="step-title">Kredensial Akun Alumni</h2>
          <p class="step-subtext">Tentukan username, email aktif, dan kata sandi yang akan digunakan untuk masuk ke portal.</p>
        </div>

        <div class="field-group">
          <label for="reg-username">Username Alumni</label>
          <div class="inp-wrap">
            <i class="bi bi-person inp-icon"></i>
            <input type="text" id="reg-username" name="username" placeholder="Masukkan username unik" autocomplete="username" style="padding-right: 38px;">
            <span class="validation-indicator" id="username-val-indicator"></span>
          </div>
        </div>

        <div class="field-group">
          <label for="reg-email">Alamat Email Aktif</label>
          <div class="inp-wrap">
            <i class="bi bi-envelope inp-icon"></i>
            <input type="email" id="reg-email" name="email" placeholder="contoh@alumni.ac.id" autocomplete="email" style="padding-right: 38px;">
            <span class="validation-indicator" id="email-val-indicator"></span>
          </div>
        </div>

        <div class="field-group">
          <label for="reg-password">Kata Sandi</label>
          <div class="inp-wrap">
            <i class="bi bi-lock inp-icon"></i>
            <input type="password" id="reg-password" name="password" placeholder="Min. 8 karakter (huruf besar, angka, simbol)" autocomplete="new-password" style="padding-right: 38px;">
            <button type="button" class="password-toggle-btn" id="toggle-reg-pass" title="Tampilkan sandi" aria-label="Tampilkan sandi">
              <i class="bi bi-eye-slash" id="reg-pass-icon"></i>
            </button>
          </div>
          <div class="text-muted mt-1" style="font-size: 11px;">
            Kombinasi huruf besar, angka, dan karakter khusus (contoh: <code>Alumni2026!</code>).
          </div>
        </div>
      </div>

      <!-- ══════════════════════════════════════
           STEP 2 — DATA DIRI & BIODATA
      ══════════════════════════════════════ -->
      <div class="step-section" id="step-2">
        <div class="step-header">
          <div class="step-badge"><i class="bi bi-person-vcard-fill"></i> Langkah 2</div>
          <h2 class="step-title">Informasi Data Diri</h2>
          <p class="step-subtext">Lengkapi biodata pribadi Anda agar data alumni dan rekam jejak karir tercatat akurat.</p>
        </div>

        <div class="field-group">
          <label for="reg-name">Nama Lengkap (Beserta Gelar jika ada)</label>
          <div class="inp-wrap">
            <i class="bi bi-tag inp-icon"></i>
            <input type="text" id="reg-name" name="name" placeholder="Tuliskan nama lengkap Anda">
          </div>
        </div>

        <div class="field-group">
          <label for="reg-phone">No. Handphone / WhatsApp</label>
          <div class="inp-wrap">
            <i class="bi bi-phone inp-icon"></i>
            <input type="tel" id="reg-phone" name="phone" placeholder="Contoh: 08123456789">
          </div>
        </div>

        <div class="two-col mb-3">
          <div class="field-group mb-0">
            <label for="reg-tempat-lahir">Tempat Lahir</label>
            <div class="inp-wrap">
              <i class="bi bi-geo-fill inp-icon"></i>
              <input type="text" id="reg-tempat-lahir" name="tempat_lahir" placeholder="Contoh: Pekanbaru">
            </div>
          </div>
          <div class="field-group mb-0">
            <label for="reg-tanggal-lahir">Tanggal Lahir</label>
            <div class="inp-wrap">
              <i class="bi bi-calendar-event inp-icon"></i>
              <input type="date" id="reg-tanggal-lahir" name="tanggal_lahir">
            </div>
          </div>
        </div>

        <div class="field-group">
          <label for="reg-asal-sekolah">Asal Sekolah Menengah (SMA / SMK)</label>
          <div class="inp-wrap">
            <i class="bi bi-building inp-icon"></i>
            <input type="text" id="reg-asal-sekolah" name="asal_sekolah" placeholder="Contoh: SMK Negeri 1 Pekanbaru">
          </div>
        </div>

        <div class="field-group">
          <label for="reg-address">Alamat Tempat Tinggal Saat Ini</label>
          <div class="inp-wrap">
            <i class="bi bi-geo-alt inp-icon"></i>
            <input type="text" id="reg-address" name="address" placeholder="Contoh: Jl. Sudirman No. 45, Pekanbaru">
          </div>
        </div>
      </div>

      <!-- ══════════════════════════════════════
           STEP 3 — INFO AKADEMIK & STATUS
      ══════════════════════════════════════ -->
      <div class="step-section" id="step-3">
        <div class="step-header">
          <div class="step-badge"><i class="bi bi-mortarboard-fill"></i> Langkah 3</div>
          <h2 class="step-title">Data Akademik & Aktivitas</h2>
          <p class="step-subtext">Pilih program studi, tahun kelulusan, dan status kesibukan alumni saat ini.</p>
        </div>

        <div class="field-group">
          <label for="reg-program">Program Studi / Jurusan</label>
          <div class="inp-wrap">
            <i class="bi bi-mortarboard inp-icon"></i>
            <select id="reg-program" name="program">
              <option value="">-- Pilih Program Studi --</option>
              <option value="Administrasi Bisnis">Administrasi Bisnis</option>
              <option value="Komputerisasi Akuntansi">Komputerisasi Akuntansi</option>
              <option value="Manajemen Informatika">Manajemen Informatika</option>
              <option value="Hubungan Masyarakat">Hubungan Masyarakat</option>
            </select>
          </div>
        </div>

        <div class="two-col mb-3">
          <div class="field-group mb-0">
            <label for="reg-angkatan">Tahun Angkatan Masuk</label>
            <div class="inp-wrap">
              <i class="bi bi-calendar inp-icon"></i>
              <select id="reg-angkatan" name="angkatan">
                <option value="">Pilih Angkatan</option>
                <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                <option value="<?= $y ?>"><?= $y ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
          <div class="field-group mb-0">
            <label for="reg-tahun-lulus">Tahun Kelulusan</label>
            <div class="inp-wrap">
              <i class="bi bi-patch-check inp-icon"></i>
              <select id="reg-tahun-lulus" name="tahun_lulus">
                <option value="">Pilih Tahun Lulus</option>
                <?php for ($y = date('Y') + 1; $y >= 2000; $y--): ?>
                <option value="<?= $y ?>"><?= $y ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="field-group">
          <label class="mb-2">Status Aktivitas Saat Ini (Opsional)</label>
          <div class="row g-2 mb-1">
            <div class="col-6">
              <div class="status-option-card" id="status-card-bekerja" onclick="selectStatus('Bekerja')">
                <i class="bi bi-briefcase"></i>
                <span>Bekerja</span>
              </div>
            </div>
            <div class="col-6">
              <div class="status-option-card" id="status-card-kuliah" onclick="selectStatus('Kuliah Lanjut')">
                <i class="bi bi-mortarboard"></i>
                <span>Kuliah Lanjut</span>
              </div>
            </div>
            <div class="col-6">
              <div class="status-option-card" id="status-card-wirausaha" onclick="selectStatus('Wirausaha')">
                <i class="bi bi-shop"></i>
                <span>Wirausaha</span>
              </div>
            </div>
            <div class="col-6">
              <div class="status-option-card" id="status-card-belum" onclick="selectStatus('Belum Bekerja')">
                <i class="bi bi-clock-history"></i>
                <span>Mencari Kerja</span>
              </div>
            </div>
          </div>
          <input type="hidden" id="reg-status-alumni" name="status_alumni" value="">
        </div>

        <!-- Panel Detail: Bekerja -->
        <div id="panel-bekerja" class="status-detail-panel">
          <div class="status-detail-header"><i class="bi bi-building-check me-1.5"></i>Informasi Pekerjaan</div>
          <div class="field-group">
            <label for="reg-nama-perusahaan">Nama Instansi / Perusahaan</label>
            <div class="inp-wrap">
              <i class="bi bi-building inp-icon"></i>
              <input type="text" id="reg-nama-perusahaan" name="nama_perusahaan" placeholder="Contoh: PT Telkom Indonesia">
            </div>
          </div>
          <div class="field-group">
            <label for="reg-posisi-pekerjaan">Posisi / Jabatan</label>
            <div class="inp-wrap">
              <i class="bi bi-person-badge inp-icon"></i>
              <input type="text" id="reg-posisi-pekerjaan" name="posisi_pekerjaan" placeholder="Contoh: IT Support, Staf Administrasi">
            </div>
          </div>
          <div class="field-group mb-0">
            <label for="reg-alamat-pekerjaan">Kota / Alamat Kantor</label>
            <div class="inp-wrap">
              <i class="bi bi-geo-alt inp-icon"></i>
              <input type="text" id="reg-alamat-pekerjaan" name="alamat_pekerjaan" placeholder="Contoh: Pekanbaru">
            </div>
          </div>
        </div>

        <!-- Panel Detail: Kuliah Lanjut -->
        <div id="panel-kuliah" class="status-detail-panel">
          <div class="status-detail-header"><i class="bi bi-mortarboard-fill me-1.5"></i>Informasi Studi Lanjut</div>
          <div class="field-group">
            <label for="reg-nama-universitas">Nama Perguruan Tinggi</label>
            <div class="inp-wrap">
              <i class="bi bi-building inp-icon"></i>
              <input type="text" id="reg-nama-universitas" name="nama_universitas" placeholder="Contoh: Universitas Riau">
            </div>
          </div>
          <div class="two-col">
            <div class="field-group mb-0">
              <label for="reg-prodi-kuliah">Program Studi</label>
              <div class="inp-wrap">
                <i class="bi bi-book inp-icon"></i>
                <input type="text" id="reg-prodi-kuliah" name="prodi_kuliah" placeholder="Contoh: Sistem Informasi">
              </div>
            </div>
            <div class="field-group mb-0">
              <label for="reg-jenjang-kuliah">Jenjang</label>
              <div class="inp-wrap">
                <i class="bi bi-award inp-icon"></i>
                <select id="reg-jenjang-kuliah" name="jenjang_kuliah">
                  <option value="">Pilih</option>
                  <option value="D4">D4 / Sarjana Terapan</option>
                  <option value="S1">S1 / Sarjana</option>
                  <option value="S2">S2 / Magister</option>
                  <option value="S3">S3 / Doktoral</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Panel Detail: Wirausaha -->
        <div id="panel-wirausaha" class="status-detail-panel">
          <div class="status-detail-header"><i class="bi bi-shop me-1.5"></i>Informasi Usaha</div>
          <div class="field-group">
            <label for="reg-nama-usaha">Nama Usaha / Usaha Mandiri</label>
            <div class="inp-wrap">
              <i class="bi bi-shop inp-icon"></i>
              <input type="text" id="reg-nama-usaha" name="nama_usaha" placeholder="Contoh: Kedai Kopi Berkah">
            </div>
          </div>
          <div class="field-group">
            <label for="reg-bidang-usaha">Bidang Usaha</label>
            <div class="inp-wrap">
              <i class="bi bi-tags inp-icon"></i>
              <input type="text" id="reg-bidang-usaha" name="bidang_usaha" placeholder="Contoh: FnB, Jasa Desain, Retail">
            </div>
          </div>
          <div class="field-group mb-0">
            <label for="reg-alamat-usaha">Alamat Lokasi Usaha</label>
            <div class="inp-wrap">
              <i class="bi bi-geo-alt inp-icon"></i>
              <input type="text" id="reg-alamat-usaha" name="alamat_usaha" placeholder="Contoh: Jl. Riau No. 12, Pekanbaru">
            </div>
          </div>
        </div>
      </div>

      <!-- ══════════════════════════════════════
           STEP 4 — FOTO PROFIL
      ══════════════════════════════════════ -->
      <div class="step-section" id="step-4">
        <div class="step-header">
          <div class="step-badge"><i class="bi bi-camera-fill"></i> Langkah 4</div>
          <h2 class="step-title">Pasfoto Profil Alumni</h2>
          <p class="step-subtext">Foto ini akan dicantumkan pada profil dan berkas dokumen alumni Anda. Bersifat opsional dan dapat diunggah nanti.</p>
        </div>

        <div class="avatar-dropzone" id="avatar-dropzone" onclick="document.getElementById('reg-avatar').click()">
          <img id="avatar-preview" src="assets/default_avatar.svg" alt="Preview Foto" class="avatar-preview-box">
          <div class="dropzone-text" id="dropzone-text">
            <div class="fw-bold" style="font-size:13.5px; color:var(--brand-navy);">
              <i class="bi bi-cloud-arrow-up me-1"></i> Tarik & Letakkan Foto Di Sini
            </div>
            <div class="text-muted" style="font-size:12px; margin-top:3px;">
              atau <span class="text-decoration-underline" style="color:var(--brand-blue); font-weight:600;">Pilih dari Komputer</span>
            </div>
            <div class="text-muted" style="font-size:11px; margin-top:6px;">
              Format didukung: JPG, PNG, WEBP (Maksimal 5MB)
            </div>
          </div>
        </div>
        <input type="file" id="reg-avatar" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="d-none" onchange="previewAvatar(this)">
        
        <div class="text-center mt-2 mb-2 d-none" id="btn-remove-avatar-wrap">
          <button type="button" class="btn btn-sm btn-outline-danger px-3 py-1" style="font-size:12px; border-radius:6px;" onclick="removeAvatar(); event.stopPropagation();">
            <i class="bi bi-trash me-1"></i> Batalkan / Hapus Foto
          </button>
        </div>

        <div class="text-center text-muted" style="font-size: 11.5px; margin-top: 8px;">
          Bisa dilewati sekarang dengan langsung menekan tombol <strong>Selanjutnya</strong>.
        </div>
      </div>

      <!-- ══════════════════════════════════════
           STEP 5 — KONFIRMASI DATA & SELESAI
      ══════════════════════════════════════ -->
      <div class="step-section" id="step-5">
        <div class="step-header">
          <div class="step-badge" style="background:#ecfdf5; border-color:#a7f3d0; color:var(--accent-green);">
            <i class="bi bi-check-circle-fill"></i> Langkah 5
          </div>
          <h2 class="step-title">Konfirmasi & Pendaftaran</h2>
          <p class="step-subtext">Pastikan ringkasan data akun Anda sudah sesuai sebelum menyelesaikan proses registrasi.</p>
        </div>

        <div class="summary-card">
          <div class="summary-item">
            <span class="label">Username</span>
            <span class="val" id="sum-username">-</span>
          </div>
          <div class="summary-item">
            <span class="label">Alamat Email</span>
            <span class="val" id="sum-email">-</span>
          </div>
          <div class="summary-item">
            <span class="label">Nama Lengkap</span>
            <span class="val" id="sum-name">-</span>
          </div>
          <div class="summary-item">
            <span class="label">Program Studi</span>
            <span class="val" id="sum-prodi">-</span>
          </div>
          <div class="summary-item">
            <span class="label">Angkatan / Lulus</span>
            <span class="val" id="sum-tahun">-</span>
          </div>
          <div class="summary-item">
            <span class="label">Status Aktivitas</span>
            <span class="val" id="sum-status">-</span>
          </div>
        </div>

        <div class="text-muted text-center" style="font-size:12px; line-height:1.5;">
          Dengan mendaftar, Anda menyetujui penyimpanan data alumni untuk keperluan evaluasi mutu pendidikan kampus.
        </div>
      </div>

      <!-- Alert Box -->
      <div id="alert-box" class="alert py-2 px-3 mt-3 mb-0" role="alert" style="display:none; font-size:13px; border-radius:6px;"></div>

      <!-- ── Navigasi Bawah ── -->
      <div class="nav-row">
        <button type="button" class="btn-stepper-back invisible-btn" id="btn-back" onclick="changeStep(-1)">
          <i class="bi bi-arrow-left"></i> Kembali
        </button>

        <span class="step-counter" id="step-counter">Langkah 1 dari 5</span>

        <button type="button" class="btn-stepper-next" id="btn-next" onclick="handleNext()">
          <span>Selanjutnya</span> <i class="bi bi-arrow-right"></i>
        </button>
      </div>

    </div><!-- /.setup-card -->

  </div>

  <!-- Layar Transisi Pembuatan Akun Selesai (Institutional) -->
  <div id="getting-ready-overlay">
    <div class="spinner-border text-light mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
    <div id="getting-ready-text" style="font-size: 20px; font-weight: 700; max-width: 480px; line-height: 1.4;">
      Menyiapkan Akun Alumni Anda...
    </div>
    <div class="text-white-50 mt-2" style="font-size: 13px;">
      Mohon tunggu sebentar, Anda akan segera dialihkan ke dashboard.
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let currentStep = 1;
    const totalSteps = 5;

    // Password visibility toggle
    const togglePassBtn = document.getElementById('toggle-reg-pass');
    const regPassInput = document.getElementById('reg-password');
    const regPassIcon = document.getElementById('reg-pass-icon');

    if (togglePassBtn && regPassInput && regPassIcon) {
      togglePassBtn.addEventListener('click', () => {
        const isPass = regPassInput.getAttribute('type') === 'password';
        regPassInput.setAttribute('type', isPass ? 'text' : 'password');
        regPassIcon.className = isPass ? 'bi bi-eye' : 'bi bi-eye-slash';
      });
    }

    // ── Ganti Step ──────────────────────────────────────────
    function changeStep(direction) {
      document.getElementById(`step-${currentStep}`).classList.remove('active');

      const prevNode = document.getElementById(`node-${currentStep}`);
      const prevCircle = document.getElementById(`circle-${currentStep}`);

      if (direction > 0) {
        prevNode.classList.remove('active');
        prevNode.classList.add('done');
        prevCircle.innerHTML = '<i class="bi bi-check"></i>';
      } else {
        prevNode.classList.remove('active', 'done');
        prevCircle.innerText = currentStep;
      }

      currentStep += direction;

      // Update current step
      document.getElementById(`step-${currentStep}`).classList.add('active');
      const currNode = document.getElementById(`node-${currentStep}`);
      const currCircle = document.getElementById(`circle-${currentStep}`);
      currNode.classList.remove('done');
      currNode.classList.add('active');
      currCircle.innerText = currentStep;

      // Progress bar fill percentage
      const progressPct = ((currentStep - 1) / (totalSteps - 1)) * 100;
      document.getElementById('stepper-progress').style.width = progressPct + '%';

      // Step counter
      document.getElementById('step-counter').innerText = `Langkah ${currentStep} dari ${totalSteps}`;

      // Back button visibility
      const btnBack = document.getElementById('btn-back');
      if (currentStep === 1) {
        btnBack.classList.add('invisible-btn');
      } else {
        btnBack.classList.remove('invisible-btn');
      }

      // Next button style & label
      const btnNext = document.getElementById('btn-next');
      btnNext.disabled = false;
      if (currentStep === totalSteps) {
        populateSummary();
        btnNext.innerHTML = '<span>Buat Akun Sekarang</span> <i class="bi bi-check2-circle"></i>';
        btnNext.classList.add('success-btn');
      } else {
        btnNext.innerHTML = '<span>Selanjutnya</span> <i class="bi bi-arrow-right"></i>';
        btnNext.classList.remove('success-btn');
      }

      hideAlert();
    }

    // ── Populate Confirmation Summary on Step 5 ─────────────
    function populateSummary() {
      document.getElementById('sum-username').innerText = document.getElementById('reg-username').value.trim() || '-';
      document.getElementById('sum-email').innerText    = document.getElementById('reg-email').value.trim() || '-';
      document.getElementById('sum-name').innerText     = document.getElementById('reg-name').value.trim() || '-';
      document.getElementById('sum-prodi').innerText    = document.getElementById('reg-program').value || '-';
      
      const angkatan   = document.getElementById('reg-angkatan').value || '-';
      const tahunLulus = document.getElementById('reg-tahun-lulus').value || '-';
      document.getElementById('sum-tahun').innerText    = `${angkatan} / ${tahunLulus}`;
      
      const statusAlumni = document.getElementById('reg-status-alumni').value;
      document.getElementById('sum-status').innerText   = statusAlumni ? statusAlumni : 'Belum diisi';
    }

    // ── Validasi per Step ──────────────────────────────────
    function validateStep(step) {
      if (step === 1) {
        const username = document.getElementById('reg-username').value.trim();
        const email    = document.getElementById('reg-email').value.trim();
        const password = document.getElementById('reg-password').value;

        if (!username) return 'Username wajib diisi.';
        if (username.length < 3) return 'Username minimal 3 karakter.';
        if (!email) return 'Email wajib diisi.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return 'Format email tidak valid.';
        if (!password) return 'Kata sandi wajib diisi.';
        if (password.length < 8) return 'Kata sandi minimal 8 karakter.';
        if (!/[A-Z]/.test(password) || !/[0-9]/.test(password) || !/[^a-zA-Z0-9]/.test(password)) {
          return 'Kata sandi harus mengandung huruf besar, angka, dan simbol (contoh: Alumni2026!).';
        }
      }
      if (step === 2) {
        const name = document.getElementById('reg-name').value.trim();
        if (!name) return 'Nama lengkap wajib diisi.';
      }
      if (step === 3) {
        const program    = document.getElementById('reg-program').value;
        const angkatan   = document.getElementById('reg-angkatan').value;
        const tahunLulus = document.getElementById('reg-tahun-lulus').value;
        if (!program)    return 'Program studi wajib dipilih.';
        if (!angkatan)   return 'Tahun angkatan masuk wajib dipilih.';
        if (!tahunLulus) return 'Tahun kelulusan wajib dipilih.';
      }
      return null;
    }

    // ── Handle Tombol Next ─────────────────────────────────
    function handleNext() {
      if (currentStep === totalSteps) {
        submitForm();
        return;
      }

      const error = validateStep(currentStep);
      if (error) {
        showAlert(error, 'danger');
        return;
      }

      changeStep(1);
    }

    // ── Submit Form via Fetch API ──────────────────────────
    function submitForm() {
      const btnNext = document.getElementById('btn-next');
      btnNext.disabled = true;
      btnNext.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Menyimpan Data...';
      hideAlert();

      const fd = new FormData();
      fd.append('username',      document.getElementById('reg-username').value.trim());
      fd.append('email',         document.getElementById('reg-email').value.trim());
      fd.append('password',      document.getElementById('reg-password').value);
      fd.append('name',          document.getElementById('reg-name').value.trim());
      fd.append('phone',         document.getElementById('reg-phone').value.trim());
      fd.append('tempat_lahir',  document.getElementById('reg-tempat-lahir').value.trim());
      fd.append('tanggal_lahir', document.getElementById('reg-tanggal-lahir').value);
      fd.append('asal_sekolah',  document.getElementById('reg-asal-sekolah').value.trim());
      fd.append('address',       document.getElementById('reg-address').value.trim());
      fd.append('program',       document.getElementById('reg-program').value);
      fd.append('angkatan',      document.getElementById('reg-angkatan').value);
      fd.append('tahun_lulus',   document.getElementById('reg-tahun-lulus').value);
      fd.append('status_alumni', document.getElementById('reg-status-alumni').value);

      // Detail status alumni kondisional
      fd.append('nama_perusahaan',  (document.getElementById('reg-nama-perusahaan')?.value  || '').trim());
      fd.append('posisi_pekerjaan', (document.getElementById('reg-posisi-pekerjaan')?.value || '').trim());
      fd.append('alamat_pekerjaan', (document.getElementById('reg-alamat-pekerjaan')?.value || '').trim());
      fd.append('nama_universitas', (document.getElementById('reg-nama-universitas')?.value  || '').trim());
      fd.append('prodi_kuliah',     (document.getElementById('reg-prodi-kuliah')?.value      || '').trim());
      fd.append('jenjang_kuliah',   (document.getElementById('reg-jenjang-kuliah')?.value    || ''));
      fd.append('nama_usaha',       (document.getElementById('reg-nama-usaha')?.value        || '').trim());
      fd.append('bidang_usaha',     (document.getElementById('reg-bidang-usaha')?.value      || '').trim());
      fd.append('alamat_usaha',     (document.getElementById('reg-alamat-usaha')?.value      || '').trim());

      const avatarInput = document.getElementById('reg-avatar');
      if (avatarInput.files && avatarInput.files[0]) {
        fd.append('avatar', avatarInput.files[0]);
      }

      fetch('api/register.php', { method: 'POST', body: fd })
        .then(async r => {
          const httpStatus = r.status;
          const text = await r.text();
          let data = null;
          try {
            data = JSON.parse(text);
          } catch (e) {
            if (httpStatus === 200) {
              showSuccessRedirect();
              return;
            }
            throw new Error('Respon server tidak valid.');
          }
          return data;
        })
        .then(data => {
          if (!data) return;
          if (data && data.success) {
            showSuccessRedirect();
          } else {
            showAlert((data && data.message) ? data.message : 'Terjadi kesalahan. Silakan coba lagi.', 'danger');
            btnNext.disabled = false;
            btnNext.innerHTML = '<span>Buat Akun Sekarang</span> <i class="bi bi-check2-circle"></i>';
          }
        })
        .catch(err => {
          console.error("Register Error:", err);
          showAlert('Terjadi kendala jaringan. Silakan periksa koneksi Anda atau coba login.', 'warning');
          btnNext.disabled = false;
          btnNext.innerHTML = '<span>Buat Akun Sekarang</span> <i class="bi bi-check2-circle"></i>';
        });
    }

    // ── Screen Transisi Sukses ──────────────────────────────
    function showSuccessRedirect() {
      const overlay = document.getElementById('getting-ready-overlay');
      overlay.style.display = 'flex';
      setTimeout(() => {
        window.location.href = 'index.php';
      }, 1200);
    }

    // ── Status Option Card Selection ────────────────────────
    function selectStatus(val) {
      document.getElementById('reg-status-alumni').value = val;
      
      const cardsMap = {
        'Bekerja': 'status-card-bekerja',
        'Kuliah Lanjut': 'status-card-kuliah',
        'Wirausaha': 'status-card-wirausaha',
        'Belum Bekerja': 'status-card-belum'
      };
      
      Object.keys(cardsMap).forEach(key => {
        const el = document.getElementById(cardsMap[key]);
        if (el) {
          if (key === val) {
            el.classList.add('selected');
          } else {
            el.classList.remove('selected');
          }
        }
      });
      
      const panelBekerja = document.getElementById('panel-bekerja');
      const panelKuliah = document.getElementById('panel-kuliah');
      const panelWirausaha = document.getElementById('panel-wirausaha');
      
      if (panelBekerja) panelBekerja.classList.toggle('show-smooth', val === 'Bekerja');
      if (panelKuliah) panelKuliah.classList.toggle('show-smooth', val === 'Kuliah Lanjut');
      if (panelWirausaha) panelWirausaha.classList.toggle('show-smooth', val === 'Wirausaha');
    }

    // ── Real-time Input Check dengan Debounce ───────────────
    function debounce(func, wait) {
      let timeout;
      return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
      };
    }

    function checkFieldAvailability(type, value, indicatorEl) {
      if (!value) {
        indicatorEl.innerHTML = '';
        return;
      }
      
      if (type === 'username' && value.length < 3) {
        indicatorEl.innerHTML = '<span class="text-danger" title="Minimal 3 karakter"><i class="bi bi-x-circle-fill"></i></span>';
        return;
      }
      if (type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        indicatorEl.innerHTML = '<span class="text-danger" title="Format email tidak valid"><i class="bi bi-x-circle-fill"></i></span>';
        return;
      }

      indicatorEl.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div>';
      
      fetch(`api/validate_registration.php?type=${type}&value=${encodeURIComponent(value)}`)
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            if (data.available) {
              indicatorEl.innerHTML = '<span class="text-success" title="Tersedia"><i class="bi bi-check-circle-fill"></i></span>';
            } else {
              indicatorEl.innerHTML = '<span class="text-danger" title="Sudah terdaftar"><i class="bi bi-x-circle-fill"></i></span>';
            }
          } else {
            indicatorEl.innerHTML = '';
          }
        })
        .catch(() => {
          indicatorEl.innerHTML = '';
        });
    }

    const checkUsernameDebounced = debounce((val) => {
      const ind = document.getElementById('username-val-indicator');
      checkFieldAvailability('username', val, ind);
    }, 500);

    const checkEmailDebounced = debounce((val) => {
      const ind = document.getElementById('email-val-indicator');
      checkFieldAvailability('email', val, ind);
    }, 500);

    document.getElementById('reg-username').addEventListener('input', (e) => {
      checkUsernameDebounced(e.target.value.trim());
    });

    document.getElementById('reg-email').addEventListener('input', (e) => {
      checkEmailDebounced(e.target.value.trim());
    });

    // ── Drag and Drop Avatar ───────────────────────────────
    const dropzone = document.getElementById('avatar-dropzone');
    const avatarInput = document.getElementById('reg-avatar');
    
    if (dropzone && avatarInput) {
      ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          dropzone.classList.add('dragover');
        }, false);
      });
      
      ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          dropzone.classList.remove('dragover');
        }, false);
      });
      
      dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files && files[0]) {
          avatarInput.files = files;
          previewAvatar(avatarInput);
        }
      }, false);
    }

    function previewAvatar(input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 5 * 1024 * 1024) {
          showAlert('Ukuran foto terlalu besar (Maksimal 5MB).', 'danger');
          input.value = '';
          return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('avatar-preview').src = e.target.result;
          document.getElementById('btn-remove-avatar-wrap').classList.remove('d-none');
          document.getElementById('dropzone-text').classList.add('d-none');
        };
        reader.readAsDataURL(file);
      }
    }

    function removeAvatar() {
      document.getElementById('reg-avatar').value = '';
      document.getElementById('avatar-preview').src = 'assets/default_avatar.svg';
      document.getElementById('btn-remove-avatar-wrap').classList.add('d-none');
      document.getElementById('dropzone-text').classList.remove('d-none');
    }

    // ── Alert Helpers ──────────────────────────────────────
    function showAlert(msg, type) {
      const box = document.getElementById('alert-box');
      box.className = `alert alert-${type} py-2 px-3 mt-3 mb-0`;
      box.style.display = 'block';
      box.innerHTML = `<i class="bi bi-${type === 'danger' ? 'exclamation-circle-fill' : 'check-circle-fill'} me-1.5"></i>${msg}`;
    }

    function hideAlert() {
      const box = document.getElementById('alert-box');
      box.style.display = 'none';
    }
  </script>
</body>
</html>
