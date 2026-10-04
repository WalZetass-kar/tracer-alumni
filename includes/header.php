<?php
require_once dirname(__DIR__) . '/config/Settings.php';
$name = htmlspecialchars($currentUser['name'] ?? 'Alumni');
$rawAvatar = $currentUser['avatar'] ?? '';
$avatarUrl = (!empty($rawAvatar) && !str_contains($rawAvatar, 'pexels.com')) ? htmlspecialchars($rawAvatar) : 'assets/default_avatar.svg';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0f2460">
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="assets/logo_univ.png">
  <title><?= htmlspecialchars(getSetting('system_title', 'Alumni Dashboard')) ?> - <?= htmlspecialchars(getSetting('campus_name', 'LP3I Pekanbaru')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Nunito:wght@700;900&family=Press+Start+2P&display=swap" rel="stylesheet">
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.getRegistrations().then(function(registrations) {
          for (var reg of registrations) {
            reg.unregister();
          }
        }).catch(function(err) {});
      });
    }
    (function() {
      const savedTheme = localStorage.getItem('app-theme') || 'default';
      document.documentElement.setAttribute('data-theme', savedTheme);
    })();
    function setAppTheme(theme) {
      document.documentElement.setAttribute('data-theme', theme);
      localStorage.setItem('app-theme', theme);
      document.querySelectorAll('.theme-dot').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-theme-val') === theme);
      });
    }
    document.addEventListener('DOMContentLoaded', function() {
      const currentTheme = localStorage.getItem('app-theme') || 'default';
      document.querySelectorAll('.theme-dot').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-theme-val') === currentTheme);
      });
    });
  </script>
  <style>
    /* ── Layout Variables ── */
    :root {
      --sidebar-width: 260px;
      --sidebar-collapsed-width: 78px;
      --topbar-height: 66px;
      --primary-gradient: linear-gradient(135deg, var(--theme-primary, #1e3a8a) 0%, var(--theme-accent, #2563eb) 100%);
    }

    /* ── Pixel-Perfect Icon & Element Precision (Global Antislop Design) ── */
    .bi, i.bi, [class*=" bi-"] {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      vertical-align: middle !important;
      line-height: 1 !important;
      text-align: center;
      flex-shrink: 0;
      width: 1em;
      height: 1em;
    }
    .bi::before, [class*=" bi-"]::before {
      display: inline-block;
      vertical-align: 0 !important;
      line-height: 1 !important;
      margin: 0 !important;
    }

    /* Standardized Interactive Buttons with Icons */
    .btn {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 0.5rem;
      vertical-align: middle;
      font-weight: 600;
      line-height: 1.4;
      text-decoration: none;
      transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .btn-sm {
      gap: 0.375rem;
      padding: 0.35rem 0.75rem;
      font-size: 0.8125rem;
      line-height: 1.35;
    }
    .btn-lg {
      gap: 0.625rem;
      padding: 0.65rem 1.25rem;
      font-size: 0.95rem;
    }
    .btn-icon-only, .btn.rounded-circle {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 0 !important;
      flex-shrink: 0;
    }

    /* Standardized Badges with Icons */
    .badge {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 0.375rem;
      vertical-align: middle;
      line-height: 1.25;
      font-weight: 600;
      letter-spacing: 0.01em;
    }
    .badge .bi {
      font-size: 0.95em;
    }

    /* Standardized Input Groups with Icons */
    .input-group-text {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding-top: 0 !important;
      padding-bottom: 0 !important;
      line-height: 1;
    }
    .input-group-text .bi {
      font-size: 1.05em;
      margin: 0 !important;
    }

    /* ── Desktop Fixed Sidebar ── */
    #sidebar {
      width: var(--sidebar-width);
      height: 100vh;
      background: var(--sidebar-bg, #ffffff);
      border-right: 1px solid var(--sidebar-border, #e2e8f0);
      box-shadow: 2px 0 16px rgba(15, 23, 42, 0.03);
      position: fixed;
      top: 0; left: 0;
      z-index: 1040;
      display: flex;
      flex-direction: column;
      transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, border-color 0.3s ease;
      overflow-x: hidden;
    }

    /* Collapsed Sidebar State */
    body.sidebar-collapsed #sidebar {
      width: var(--sidebar-collapsed-width);
    }
    body.sidebar-collapsed #topbar {
      left: var(--sidebar-collapsed-width);
    }
    body.sidebar-collapsed #main-content {
      margin-left: var(--sidebar-collapsed-width);
    }

    /* Sidebar Brand Section */
    .sidebar-brand-box {
      height: var(--topbar-height);
      min-height: var(--topbar-height);
      padding: 0 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid var(--sidebar-border, #f1f5f9);
      background: var(--sidebar-bg, #ffffff);
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .sidebar-brand-emblem {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: var(--card-bg, #ffffff);
      border: 1.5px solid var(--sidebar-border, #e2e8f0);
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 5px;
      flex-shrink: 0;
    }

    .sidebar-brand-emblem img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .sidebar-brand-info {
      line-height: 1.25;
      min-width: 0;
    }

    .sidebar-brand-title {
      font-size: 13.5px;
      font-weight: 800;
      color: var(--title-color, #1e3a8a);
      letter-spacing: -0.2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sidebar-brand-sub {
      font-size: 11px;
      color: var(--text-muted, #64748b);
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* Navigation Container */
    .sidebar-nav-wrap {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 12px 8px;
    }
    .sidebar-nav-wrap::-webkit-scrollbar {
      width: 4px;
    }
    .sidebar-nav-wrap::-webkit-scrollbar-thumb {
      background: var(--sidebar-border, #e2e8f0);
      border-radius: 4px;
    }

    /* Category Section Headers */
    .nav-section-title {
      font-size: 10px;
      font-weight: 800;
      color: var(--text-muted, #94a3b8);
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 12px 14px 4px;
      margin-top: 4px;
      white-space: nowrap;
    }

    /* Nav Item Base */
    .nav-item {
      display: flex !important;
      align-items: center;
      gap: 12px;
      width: calc(100% - 8px);
      margin: 3px 4px;
      padding: 8px 12px !important;
      border-radius: 12px !important;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--sidebar-color, #475569) !important;
      background: transparent !important;
      border: none !important;
      outline: none !important;
      box-shadow: none !important;
      cursor: pointer;
      text-align: left;
      text-decoration: none !important;
      white-space: nowrap;
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Nav Icon Container */
    .nav-icon-box {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: var(--card-bg, #f1f5f9);
      color: var(--sidebar-color, #64748b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
      transition: all 0.2s ease;
      border: 1px solid var(--sidebar-border, transparent);
    }

    .nav-item:hover {
      background: var(--sidebar-active-bg, #f8fafc) !important;
      color: var(--sidebar-active-color, #1e3a8a) !important;
      transform: translateX(3px);
    }

    .nav-item:hover .nav-icon-box {
      background: var(--sidebar-active-bg, #eff6ff);
      color: var(--sidebar-active-color, #1e3a8a);
    }

    /* Active Nav Item */
    .nav-item.active {
      background: var(--primary-gradient) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25) !important;
    }

    .nav-item.active .nav-icon-box {
      background: rgba(255, 255, 255, 0.22);
      color: #ffffff;
    }

    /* Sidebar User Footer */
    .sidebar-footer-box {
      padding: 12px 14px;
      border-top: 1px solid var(--sidebar-border, #f1f5f9);
      background: var(--sidebar-bg, #ffffff);
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .sidebar-user-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 8px 10px;
      background: var(--card-bg, #f8fafc);
      border: 1px solid var(--sidebar-border, #edf2f7);
      border-radius: 12px;
      color: var(--text-color, #1e293b);
      transition: all 0.2s ease;
    }

    .sidebar-user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ffffff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.06);
      flex-shrink: 0;
    }

    .sidebar-btn-logout {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      border: 1px solid #fee2e2;
      background: #ffffff;
      color: #dc2626;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.2s ease;
      flex-shrink: 0;
    }

    .sidebar-btn-logout:hover {
      background: #dc2626;
      color: #ffffff;
      border-color: #dc2626;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25);
    }

    /* Collapsed View Styles */
    body.sidebar-collapsed .sidebar-brand-info,
    body.sidebar-collapsed .nav-section-title,
    body.sidebar-collapsed .sidebar-label,
    body.sidebar-collapsed .sidebar-user-details {
      display: none !important;
    }

    body.sidebar-collapsed .nav-item {
      justify-content: center;
      padding: 8px 0 !important;
      margin: 4px auto;
      width: 48px;
    }
    body.sidebar-collapsed .nav-item:hover {
      transform: none;
    }
    body.sidebar-collapsed .sidebar-user-card {
      justify-content: center;
      padding: 4px;
      background: transparent;
      border: none;
    }
    body.sidebar-collapsed .sidebar-btn-logout {
      display: none;
    }

    /* Top Navbar */
    #topbar {
      position: fixed;
      top: 0;
      left: var(--sidebar-width);
      right: 0;
      height: var(--topbar-height);
      background: var(--header-bg, #ffffff);
      border-bottom: 1px solid var(--header-border, #e2e8f0);
      z-index: 1030;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      transition: left 0.25s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, border-color 0.3s ease;
    }

    /* Main Content */
    #main-content {
      margin-left: var(--sidebar-width);
      padding-top: var(--topbar-height);
      min-height: 100vh;
      transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    /* Page sections (SPA) */
    .page-section { display: none; }
    .page-section.active { display: block; }
    /* Progress bars */
    .progress { height: 8px; border-radius: 8px; }
    /* Cards */
    .stat-card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(30,58,138,0.10);
    }
    .content-card {
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      background: #fff;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    /* Offcanvas sidebar & mobile topbar */
    @media (max-width: 991px) {
      #sidebar { display: none !important; }
      #topbar { left: 0 !important; padding: 0 14px; height: 60px; }
      #main-content { margin-left: 0 !important; padding-top: 60px; }
      .navbar-user-name { display: none; }
    }
    @media (max-width: 576px) {
      #topbar h2 { font-size: 14.5px !important; }
      #topbar-greeting { display: none !important; }
      #main-content > div { padding: 12px 10px !important; }
      #mobileSidebar .nav-item { min-height: 44px !important; font-size: 13.5px; }
    }
    /* Notification dropdown */
    #notif-dropdown {
      position: absolute;
      top: calc(100% + 8px);
      right: 0;
      width: 320px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.12);
      z-index: 2000;
      overflow: hidden;
      animation: notifFadeIn 0.2s ease;
    }
    @keyframes notifFadeIn {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    #notif-list-container {
      max-height: 320px;
      overflow-y: auto;
    }
    .notif-item {
      padding: 12px 16px;
      border-bottom: 1px solid #f1f5f9;
      cursor: pointer;
      transition: background 0.15s;
    }
    .notif-item:hover  { background: #f8fafc; }
    .notif-item.unread { background: #eff6ff; border-left: 3px solid #1e3a8a; }

    /* Mobile notifikasi: full-width fixed panel */
    #notif-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      z-index: 1998;
      pointer-events: none;
    }
    #notif-backdrop.active {
      display: block !important;
      pointer-events: auto !important;
    }
    @media (max-width: 767px) {
      #notif-dropdown {
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        width: 100% !important;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.18);
        z-index: 1999;
        max-height: calc(100vh - 64px);
        animation: notifSlideDown 0.25s ease;
      }
      @keyframes notifSlideDown {
        from { opacity: 0; transform: translateY(-16px); }
        to   { opacity: 1; transform: translateY(0); }
      }
      #notif-list-container {
        max-height: calc(100vh - 180px);
      }
    }
    /* Avatar ring */
    .avatar-ring {
      width: 36px; height: 36px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #dbeafe;
    }
    /* Form controls */
    .form-control:focus, .form-select:focus {
      border-color: #93c5fd;
      box-shadow: 0 0 0 0.2rem rgba(30,58,138,0.10);
    }
    /* Buttons override */
    .btn-primary {
      background-color: #1e3a8a !important;
      border-color: #1e3a8a !important;
    }
    .btn-primary:hover {
      background-color: #1e40af !important;
      border-color: #1e40af !important;
    }
    .btn-outline-primary {
      color: #1e3a8a !important;
      border-color: #1e3a8a !important;
    }
    .btn-outline-primary:hover {
      background-color: #1e3a8a !important;
      color: #fff !important;
    }
    .text-primary-dark { color: #1e3a8a; }
    .text-admin-primary { color: #0f2460 !important; }
    .bg-primary-dark { background-color: #1e3a8a; }
    .badge-primary { background-color: #1e3a8a; color: #fff; }
    /* Sidebar logo text */
    .brand-logo-text { line-height: 1.2; }
    /* Job item hover */
    .job-item:hover { background: #eff6ff; cursor: pointer; }
    .job-item { border-radius: 8px; transition: background 0.15s; }
  </style>
  <link rel="stylesheet" href="assets/css/theme.css?v=<?= time(); ?>">
</head>
<body>
  <!-- Desktop Sidebar -->
  <aside id="sidebar">
    <!-- Brand Header -->
    <div class="sidebar-brand-box">
      <div class="sidebar-brand-emblem">
        <img src="<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="<?= htmlspecialchars(getSetting('campus_short_name', 'Kampus')) ?>">
      </div>
      <div class="sidebar-brand-info">
        <div class="sidebar-brand-title"><?= htmlspecialchars(getSetting('system_title', 'Alumni Portal')) ?></div>
        <div class="sidebar-brand-sub"><?= htmlspecialchars(getSetting('campus_short_name', 'LP3I Pekanbaru')) ?></div>
      </div>
    </div>

    <!-- Navigation List -->
    <nav class="sidebar-nav-wrap">
      <div class="nav-section-title">Menu Utama</div>
      <button class="nav-item active" data-page="dashboard" title="Dashboard">
        <div class="nav-icon-box"><i class="bi bi-grid-1x2-fill"></i></div>
        <span class="sidebar-label">Dashboard</span>
      </button>
      <button class="nav-item" data-page="profil" title="Profil Alumni">
        <div class="nav-icon-box"><i class="bi bi-person-vcard-fill"></i></div>
        <span class="sidebar-label">Profil Alumni</span>
      </button>

      <div class="nav-section-title">Layanan &amp; Karir</div>
      <button class="nav-item" data-page="lowongan" title="Lowongan Kerja">
        <div class="nav-icon-box"><i class="bi bi-briefcase-fill"></i></div>
        <span class="sidebar-label">Lowongan Kerja</span>
      </button>
      <button class="nav-item" data-page="kuesioner" title="Kuesioner Alumni">
        <div class="nav-icon-box"><i class="bi bi-clipboard2-check-fill"></i></div>
        <span class="sidebar-label">Kuesioner</span>
      </button>
      <button class="nav-item" data-page="forum" title="Forum Diskusi">
        <div class="nav-icon-box"><i class="bi bi-chat-dots-fill"></i></div>
        <span class="sidebar-label">Forum Diskusi</span>
      </button>

      <div class="nav-section-title">Pengaturan</div>
      <button class="nav-item" data-page="akun" title="Pengaturan Akun">
        <div class="nav-icon-box"><i class="bi bi-gear-fill"></i></div>
        <span class="sidebar-label">Pengaturan Akun</span>
      </button>
    </nav>

    <!-- User Profile & Quick Logout Footer -->
    <div class="sidebar-footer-box">
      <div class="sidebar-user-card">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <img src="<?= $avatarUrl ?>" alt="Avatar" class="sidebar-user-avatar">
          <div class="sidebar-user-details min-w-0">
            <div class="fw-bold text-truncate" style="font-size:12.5px; color:#1e293b;"><?= $name ?></div>
            <div class="text-muted" style="font-size:10.5px;">Alumni</div>
          </div>
        </div>
        <button type="button" class="sidebar-btn-logout" onclick="showLogoutModal()" title="Keluar / Logout">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </div>
    </div>
  </aside>

  <!-- Top Navbar -->
  <header id="topbar">
    <div class="d-flex align-items-center gap-2">
      <!-- Toggle Sidebar / Menu -->
      <button type="button" class="btn btn-light btn-sm rounded-3 d-inline-flex align-items-center justify-content-center p-0" id="sidebar-toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" style="width:38px;height:38px;border:1px solid #e2e8f0;" title="Sembunyikan / Tampilkan Menu" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5 text-secondary"></i>
      </button>

      <div>
        <h2 class="mb-0 fw-bold" style="font-size:17px;color:#1e3a8a;" id="navbar-page-title">Dashboard Alumni</h2>
        <p class="mb-0 text-muted d-none d-sm-inline-flex align-items-center gap-1" style="font-size:11.5px;" id="topbar-greeting">
          <span>Selamat pagi</span>
          <i class="bi bi-sun-fill text-warning"></i>
        </p>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 gap-sm-3">
      <button id="search-btn" class="btn btn-light btn-sm rounded-circle d-inline-flex align-items-center justify-content-center p-0" style="width:36px;height:36px;border:1px solid #e2e8f0;" title="Pencarian">
        <i class="bi bi-search text-secondary" style="font-size: 13.5px;"></i>
      </button>
      <div class="position-relative">
        <button id="notif-btn" class="btn btn-light btn-sm rounded-circle position-relative d-inline-flex align-items-center justify-content-center p-0" style="width:36px;height:36px;border:1px solid #e2e8f0;" title="Notifikasi">
          <i class="bi bi-bell-fill text-secondary" style="font-size: 14.5px;"></i>
          <span id="notif-count" class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-danger d-none" style="font-size:8px;">0</span>
        </button>
        <!-- Backdrop (mobile only) -->
        <div id="notif-backdrop"></div>
        <div id="notif-dropdown" class="d-none">
          <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Notifikasi</span>
            <button class="btn btn-sm btn-light rounded-circle p-0 d-inline-flex align-items-center justify-content-center" id="notif-close" style="width:28px;height:28px;"><i class="bi bi-x-lg" style="font-size:11px;"></i></button>
          </div>
          <div id="notif-list-container">
            <!-- Dynamic notifications -->
            <div class="text-center py-4 text-muted small">Memuat notifikasi...</div>
          </div>
          <div class="p-2 text-center border-top">
            <button class="btn btn-sm text-primary" onclick="markAllNotificationsRead()" style="font-size:12px;">Tandai Semua Terbaca</button>
          </div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 ps-1">
        <div class="text-end">
          <div class="fw-semibold navbar-user-name" style="font-size:13.5px;color:#1e3a8a;"><?= $name ?></div>
          <div class="text-muted navbar-user-name" style="font-size:11px;">Alumni</div>
        </div>
        <img class="avatar-ring navbar-user-avatar" src="<?= $avatarUrl ?>" alt="Avatar">
      </div>
    </div>
  </header>

  <!-- Mobile Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-start border-0 shadow-lg" id="mobileSidebar" tabindex="-1" aria-labelledby="mobileSidebarLabel" style="max-width:280px; border-radius:0 20px 20px 0; z-index:1060;">
    <div class="sidebar-brand-box justify-content-between">
      <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
        <div class="sidebar-brand-emblem">
          <img src="<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="<?= htmlspecialchars(getSetting('campus_short_name', 'Kampus')) ?>">
        </div>
        <div>
          <div class="sidebar-brand-title"><?= htmlspecialchars(getSetting('system_title', 'Alumni Portal')) ?></div>
          <div class="sidebar-brand-sub"><?= htmlspecialchars(getSetting('campus_short_name', 'LP3I Pekanbaru')) ?></div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="sidebar-nav-wrap">
      <div class="nav-section-title">Menu Utama</div>
      <button class="nav-item active w-100" data-page="dashboard" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-grid-1x2-fill"></i></div>
        <span>Dashboard</span>
      </button>
      <button class="nav-item w-100" data-page="profil" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-person-vcard-fill"></i></div>
        <span>Profil Alumni</span>
      </button>

      <div class="nav-section-title">Layanan &amp; Karir</div>
      <button class="nav-item w-100" data-page="lowongan" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-briefcase-fill"></i></div>
        <span>Lowongan Kerja</span>
      </button>
      <button class="nav-item w-100" data-page="kuesioner" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-clipboard2-check-fill"></i></div>
        <span>Kuesioner</span>
      </button>
      <button class="nav-item w-100" data-page="forum" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-chat-dots-fill"></i></div>
        <span>Forum Diskusi</span>
      </button>

      <div class="nav-section-title">Pengaturan</div>
      <button class="nav-item w-100" data-page="akun" data-bs-dismiss="offcanvas">
        <div class="nav-icon-box"><i class="bi bi-gear-fill"></i></div>
        <span>Pengaturan Akun</span>
      </button>
    </div>

    <div class="sidebar-footer-box">
      <div class="sidebar-user-card">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <img src="<?= $avatarUrl ?>" alt="Avatar" class="sidebar-user-avatar">
          <div class="sidebar-user-details min-w-0">
            <div class="fw-bold text-truncate" style="font-size:12.5px; color:#1e293b;"><?= $name ?></div>
            <div class="text-muted" style="font-size:10.5px;">Alumni</div>
          </div>
        </div>
        <button type="button" class="sidebar-btn-logout" data-bs-dismiss="offcanvas" onclick="showLogoutModal()" title="Keluar / Logout">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Main Content Area -->
  <div id="main-content">
    <div class="p-3 p-md-4">
