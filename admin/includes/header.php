<?php
require_once dirname(dirname(__DIR__)) . '/config/Settings.php';
require_once dirname(dirname(__DIR__)) . '/config/Database.php';

$pageTitle = $pageTitle ?? 'Admin Panel';
$pendingApplicants = 0;
$pendingResets = 0;
try {
  $__db = \Config\Database::getConnection();
  $pendingApplicants = (int)$__db->query("SELECT COUNT(*) FROM job_applications WHERE status='Pending'")->fetchColumn();
  $pendingResets = (int)$__db->query("SELECT COUNT(*) FROM password_reset_requests WHERE status='pending'")->fetchColumn();
} catch (\Throwable $e) {}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0f2460">
  <link rel="manifest" href="../manifest.json">
  <link rel="apple-touch-icon" href="../assets/logo_univ.png">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?> - <?= htmlspecialchars(getSetting('campus_short_name', 'UHTP')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css?v=<?= time() ?>">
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
      try {
        if (localStorage.getItem('admin-sidebar-collapsed') === 'true' && window.innerWidth >= 992) {
          document.documentElement.classList.add('admin-sidebar-collapsed');
          document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('admin-sidebar-collapsed');
          });
        }
      } catch (e) {}
    })();
  </script>
  <style>
    :root {
      --admin-primary: #1e3a8a;
      --admin-primary-light: #eff6ff;
      --admin-sidebar-w: 260px;
      --admin-sidebar-collapsed-w: 78px;
      --admin-topbar-h: 66px;
      --admin-gradient: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    }

    /* ── Ultra-Sharp Modern Modal & Popup Overrides for Admin Panel ── */
    .modal-backdrop {
      --bs-backdrop-bg: #090d16;
      --bs-backdrop-opacity: 0.65;
      background-color: #090d16 !important;
    }
    .modal-backdrop.show {
      opacity: 0.65 !important;
      backdrop-filter: blur(8px) saturate(180%) !important;
      -webkit-backdrop-filter: blur(8px) saturate(180%) !important;
    }
    .modal.fade .modal-dialog {
      transform: scale(0.95) translateY(12px) !important;
      transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.24s ease !important;
      opacity: 0;
    }
    .modal.show .modal-dialog {
      transform: scale(1) translateY(0) !important;
      opacity: 1 !important;
    }
    .modal-content {
      border-radius: 20px !important;
      border: 1px solid rgba(226, 232, 240, 0.9) !important;
      box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(15, 23, 42, 0.04) !important;
      background-color: #ffffff !important;
      overflow: hidden !important;
    }
    .modal-header {
      padding: 18px 24px !important;
      background-color: #ffffff !important;
      border-bottom: 1px solid #f1f5f9 !important;
    }
    .modal-body {
      padding: 24px !important;
      font-size: 0.925rem;
      color: #334155;
      line-height: 1.6;
    }
    .modal-footer {
      padding: 16px 24px !important;
      background-color: #f8fafc !important;
      border-top: 1px solid #f1f5f9 !important;
    }
    .modal .btn-close {
      width: 32px !important;
      height: 32px !important;
      padding: 0 !important;
      background-size: 10px !important;
      background-color: #f1f5f9 !important;
      border-radius: 50% !important;
      opacity: 0.65 !important;
      transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
      border: 1px solid #e2e8f0 !important;
    }
    .modal .btn-close:hover {
      opacity: 1 !important;
      background-color: #e2e8f0 !important;
      transform: scale(1.06) !important;
    }
    .modal .form-control,
    .modal .form-select {
      border-radius: 10px !important;
      border: 1.5px solid #cbd5e1 !important;
      font-size: 13.5px !important;
      padding: 9px 13px !important;
    }
    .modal .form-control:focus,
    .modal .form-select:focus {
      border-color: #1e3a8a !important;
      box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12) !important;
    }

    /* ── Refined Confirmation Dialog (App Confirm) ── */
    .app-confirm-dialog .modal-content {
      border-radius: 22px !important;
      padding: 28px 24px 22px !important;
      text-align: center !important;
      border: 1px solid rgba(226, 232, 240, 0.9) !important;
      box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25) !important;
      background: #ffffff !important;
    }
    .app-confirm-dialog .modal-body {
      padding: 0 !important;
    }
    .app-confirm-icon-wrap {
      width: 58px;
      height: 58px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      margin-bottom: 16px;
    }
    .app-confirm-icon-wrap.danger {
      background-color: #fee2e2;
      color: #ef4444;
      border: 1px solid #fecaca;
    }
    .app-confirm-icon-wrap.warning {
      background-color: #fef3c7;
      color: #d97706;
      border: 1px solid #fde68a;
    }
    .app-confirm-icon-wrap.info {
      background-color: #e0f2fe;
      color: #0284c7;
      border: 1px solid #bfdbfe;
    }
    .app-confirm-icon-wrap.success {
      background-color: #dcfce7;
      color: #059669;
      border: 1px solid #a7f3d0;
    }
    .app-confirm-title {
      font-size: 17px !important;
      font-weight: 700 !important;
      color: #0f172a !important;
      margin-bottom: 8px !important;
      line-height: 1.35;
    }
    .app-confirm-text {
      font-size: 13.5px !important;
      color: #64748b !important;
      line-height: 1.55;
      margin-bottom: 22px !important;
    }
    .app-confirm-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
    }
    .app-confirm-actions .btn {
      flex: 1;
      border-radius: 10px !important;
      padding: 10px 16px !important;
      font-weight: 600 !important;
      font-size: 13.5px !important;
    }
    body { font-family: 'DM Sans', sans-serif; background: #f0f4ff; }

    /* ── Desktop Fixed Sidebar ── */
    #admin-sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--admin-sidebar-w);
      height: 100vh;
      background: #ffffff;
      border-right: 1px solid #e2e8f0;
      box-shadow: 2px 0 16px rgba(15, 23, 42, 0.03);
      z-index: 1040;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
      transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Collapsed Sidebar State */
    body.admin-sidebar-collapsed #admin-sidebar {
      width: var(--admin-sidebar-collapsed-w);
    }
    body.admin-sidebar-collapsed #admin-topbar {
      left: var(--admin-sidebar-collapsed-w);
    }
    body.admin-sidebar-collapsed #admin-main {
      margin-left: var(--admin-sidebar-collapsed-w);
    }

    /* Brand Header Box */
    .admin-brand-box {
      height: var(--admin-topbar-h);
      min-height: var(--admin-topbar-h);
      padding: 0 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid #f1f5f9;
      background: #ffffff;
    }

    .admin-brand-emblem {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: #ffffff;
      border: 1.5px solid #e2e8f0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 5px;
      flex-shrink: 0;
    }

    .admin-brand-emblem img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .admin-brand-info {
      line-height: 1.25;
      min-width: 0;
    }

    .admin-brand-title {
      font-size: 13.5px;
      font-weight: 800;
      color: #1e3a8a;
      letter-spacing: -0.2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .admin-brand-sub {
      font-size: 11px;
      color: #64748b;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* Nav Container */
    .admin-nav-wrap {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 12px 8px;
    }
    .admin-nav-wrap::-webkit-scrollbar {
      width: 4px;
    }
    .admin-nav-wrap::-webkit-scrollbar-thumb {
      background: #e2e8f0;
      border-radius: 4px;
    }

    /* Section Title */
    .admin-section-title {
      font-size: 10px;
      font-weight: 800;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 12px 14px 4px;
      margin-top: 4px;
      white-space: nowrap;
    }

    /* Nav Item */
    .admin-nav-item {
      display: flex !important;
      align-items: center;
      gap: 12px;
      width: calc(100% - 8px);
      margin: 3px 4px;
      padding: 8px 12px !important;
      border-radius: 12px !important;
      font-size: 13.5px;
      font-weight: 500;
      color: #475569 !important;
      background: transparent !important;
      border: none !important;
      outline: none !important;
      box-shadow: none !important;
      cursor: pointer;
      text-align: left;
      text-decoration: none !important;
      white-space: nowrap;
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
    }

    .admin-icon-box {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: #f1f5f9;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
      transition: all 0.2s ease;
      position: relative;
    }

    .admin-nav-item:hover {
      background: #f8fafc !important;
      color: #1e3a8a !important;
      transform: translateX(3px);
    }

    .admin-nav-item:hover .admin-icon-box {
      background: #eff6ff;
      color: #1e3a8a;
    }

    .admin-nav-item.active {
      background: var(--admin-gradient) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25) !important;
    }

    .admin-nav-item.active .admin-icon-box {
      background: rgba(255, 255, 255, 0.22);
      color: #ffffff;
    }

    /* Badge */
    .admin-nav-badge {
      margin-left: auto;
      font-size: 10px;
      font-weight: 700;
      padding: 3px 7px;
      border-radius: 20px;
    }

    .collapsed-badge-dot {
      display: none !important;
    }

    /* Sidebar Footer */
    .admin-sidebar-footer {
      padding: 12px 14px;
      border-top: 1px solid #f1f5f9;
      background: #ffffff;
    }

    .admin-user-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 8px 10px;
      background: #f8fafc;
      border: 1px solid #edf2f7;
      border-radius: 12px;
    }

    .admin-user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: var(--admin-gradient);
      color: #ffffff;
      font-weight: 700;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .admin-btn-logout {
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

    .admin-btn-logout:hover {
      background: #dc2626;
      color: #ffffff;
      border-color: #dc2626;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25);
    }

    /* Collapsed Rules */
    body.admin-sidebar-collapsed .admin-brand-info,
    body.admin-sidebar-collapsed .admin-section-title,
    body.admin-sidebar-collapsed .sidebar-label,
    body.admin-sidebar-collapsed .admin-user-details,
    body.admin-sidebar-collapsed .admin-nav-badge {
      display: none !important;
    }

    body.admin-sidebar-collapsed .collapsed-badge-dot {
      display: block !important;
    }

    body.admin-sidebar-collapsed .admin-nav-item {
      justify-content: center;
      padding: 8px 0 !important;
      margin: 4px auto;
      width: 48px;
    }
    body.admin-sidebar-collapsed .admin-nav-item:hover {
      transform: none;
    }
    body.admin-sidebar-collapsed .admin-user-card {
      justify-content: center;
      padding: 4px;
      background: transparent;
      border: none;
    }
    body.admin-sidebar-collapsed .admin-btn-logout {
      display: none;
    }

    /* ── Topbar ── */
    #admin-topbar {
      position: fixed;
      top: 0;
      left: var(--admin-sidebar-w);
      right: 0;
      height: var(--admin-topbar-h);
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
      z-index: 1030;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      transition: left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ── Main content ── */
    #admin-main {
      margin-left: var(--admin-sidebar-w);
      padding-top: var(--admin-topbar-h);
      min-height: 100vh;
      transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      overflow-x: hidden;
    }

    /* ── Cards ── */
    .admin-stat-card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .admin-stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(30,58,138,0.10);
    }
    .admin-content-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
    }

    /* Avatar initials */
    .admin-avatar {
      width: 40px; height: 40px;
      border-radius: 50%;
      background: var(--admin-primary);
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* Button overrides */
    .btn-primary { background-color: #1e3a8a !important; border-color: #1e3a8a !important; }
    .btn-primary:hover { background-color: #1e40af !important; border-color: #1e40af !important; }
    .btn-outline-primary { color: #1e3a8a !important; border-color: #1e3a8a !important; }
    .btn-outline-primary:hover { background-color: #1e3a8a !important; color: #fff !important; }
    .text-admin-primary { color: #1e3a8a !important; }

    /* Progress bar */
    .progress { height: 8px; border-radius: 8px; }

    /* Table */
    .table thead th { background: #f8faff; color: #1e3a8a; font-weight: 600; font-size: 13px; }

    /* Responsive */
    @media (max-width: 991px) {
      #admin-sidebar { display: none !important; }
      #admin-topbar { left: 0 !important; padding: 0 14px; height: 60px; }
      #admin-main { margin-left: 0 !important; padding-top: 60px; }
      #admin-main .p-3, #admin-main .p-md-4 { padding: 14px !important; }
    }
    @media (max-width: 576px) {
      #admin-topbar h5 { font-size: 14px !important; }
      #admin-topbar p { display: none !important; }
      #admin-main .p-3, #admin-main .p-md-4 { padding: 10px !important; }
      .admin-nav-item { min-height: 44px; font-size: 13.5px; }
    }
    * { box-sizing: border-box; }
  </style>
</head>
<body>

  <!-- ══ Desktop Fixed Sidebar ══ -->
  <aside id="admin-sidebar">
    <!-- Brand Header -->
    <div class="admin-brand-box">
      <div class="admin-brand-emblem">
        <img src="../<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="Logo">
      </div>
      <div class="admin-brand-info">
        <div class="admin-brand-title">Admin Portal</div>
        <div class="admin-brand-sub"><?= htmlspecialchars(getSetting('campus_short_name', 'UHTP')) ?></div>
      </div>
    </div>

    <!-- Navigation List -->
    <nav class="admin-nav-wrap">
      <!-- Section: Menu Utama -->
      <div class="admin-section-title">Menu Utama</div>
      <a href="index.php" class="admin-nav-item <?= ($pageTitle === 'Dashboard') ? 'active' : '' ?>" title="Dashboard">
        <div class="admin-icon-box"><i class="bi bi-grid-1x2-fill"></i></div>
        <span class="sidebar-label">Dashboard</span>
      </a>
      <a href="alumni.php" class="admin-nav-item <?= ($pageTitle === 'Data Alumni') ? 'active' : '' ?>" title="Data Alumni">
        <div class="admin-icon-box"><i class="bi bi-people-fill"></i></div>
        <span class="sidebar-label">Data Alumni</span>
      </a>

      <!-- Section: Layanan & Tracer -->
      <div class="admin-section-title">Layanan &amp; Tracer</div>
      <a href="lowongan.php" class="admin-nav-item <?= ($pageTitle === 'Lowongan') ? 'active' : '' ?>" title="Lowongan Kerja">
        <div class="admin-icon-box"><i class="bi bi-briefcase-fill"></i></div>
        <span class="sidebar-label">Lowongan Kerja</span>
      </a>
      <a href="pelamar.php" class="admin-nav-item <?= ($pageTitle === 'Data Pelamar') ? 'active' : '' ?>" title="Data Pelamar">
        <div class="admin-icon-box">
          <i class="bi bi-file-earmark-person-fill"></i>
          <?php if ($pendingApplicants > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle collapsed-badge-dot"></span>
          <?php endif; ?>
        </div>
        <span class="sidebar-label">Data Pelamar</span>
        <?php if ($pendingApplicants > 0): ?>
          <span class="badge bg-danger admin-nav-badge"><?= $pendingApplicants ?></span>
        <?php endif; ?>
      </a>
      <a href="berita.php" class="admin-nav-item <?= ($pageTitle === 'Berita Kampus') ? 'active' : '' ?>" title="Berita Kampus">
        <div class="admin-icon-box"><i class="bi bi-newspaper"></i></div>
        <span class="sidebar-label">Berita Kampus</span>
      </a>
      <a href="tracer.php" class="admin-nav-item <?= ($pageTitle === 'Tracer Study') ? 'active' : '' ?>" title="Tracer Study">
        <div class="admin-icon-box"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
        <span class="sidebar-label">Tracer Study</span>
      </a>
      <a href="kuesioner.php" class="admin-nav-item <?= ($pageTitle === 'Kuesioner') ? 'active' : '' ?>" title="Kuesioner">
        <div class="admin-icon-box"><i class="bi bi-clipboard2-check-fill"></i></div>
        <span class="sidebar-label">Kuesioner</span>
      </a>
      <a href="forum.php" class="admin-nav-item <?= ($pageTitle === 'Forum') ? 'active' : '' ?>" title="Forum Diskusi">
        <div class="admin-icon-box"><i class="bi bi-chat-dots-fill"></i></div>
        <span class="sidebar-label">Forum Diskusi</span>
      </a>

      <!-- Section: Sistem & Pengaturan -->
      <div class="admin-section-title">Sistem &amp; Pengaturan</div>
      <a href="reset_requests.php" class="admin-nav-item <?= ($pageTitle === 'Reset Password') ? 'active' : '' ?>" title="Lupa Password">
        <div class="admin-icon-box">
          <i class="bi bi-key-fill"></i>
          <?php if ($pendingResets > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle collapsed-badge-dot"></span>
          <?php endif; ?>
        </div>
        <span class="sidebar-label">Lupa Password</span>
        <?php if ($pendingResets > 0): ?>
          <span class="badge bg-danger admin-nav-badge"><?= $pendingResets ?></span>
        <?php endif; ?>
      </a>
      <a href="laporan.php" class="admin-nav-item <?= ($pageTitle === 'Laporan') ? 'active' : '' ?>" title="Laporan">
        <div class="admin-icon-box"><i class="bi bi-bar-chart-fill"></i></div>
        <span class="sidebar-label">Laporan</span>
      </a>
      <a href="pengaturan.php" class="admin-nav-item <?= ($pageTitle === 'Pengaturan Kampus') ? 'active' : '' ?>" title="Pengaturan Kampus">
        <div class="admin-icon-box"><i class="bi bi-gear-fill"></i></div>
        <span class="sidebar-label">Pengaturan Kampus</span>
      </a>
      <a href="#" onclick="openDatabaseBackupModal(); return false;" class="admin-nav-item <?= ($pageTitle === 'Backup') ? 'active' : '' ?>" title="Backup Database">
        <div class="admin-icon-box"><i class="bi bi-database-fill-down text-warning"></i></div>
        <span class="sidebar-label">Backup Database</span>
      </a>
    </nav>

    <!-- Admin User Card & Quick Logout Footer -->
    <div class="admin-sidebar-footer">
      <div class="admin-user-card">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <div class="admin-user-avatar">
            <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
          </div>
          <div class="admin-user-details min-w-0">
            <div class="fw-bold text-truncate" style="font-size:12.5px; color:#1e293b;"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
            <div class="text-muted" style="font-size:10.5px;">Administrator</div>
          </div>
        </div>
        <button type="button" class="admin-btn-logout" onclick="showAdminLogoutModal()" title="Keluar / Logout">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </div>
    </div>
  </aside>

  <!-- ══ Topbar ══ -->
  <header id="admin-topbar">
    <div class="d-flex align-items-center gap-2 gap-sm-3">
      <!-- Mobile Offcanvas Toggle -->
      <button type="button" class="btn btn-light btn-sm d-lg-none rounded-3 d-inline-flex align-items-center justify-content-center p-0" id="admin-mobile-toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar" aria-label="Buka Menu" style="width:38px;height:38px;border:1px solid #e2e8f0;">
        <i class="bi bi-list fs-5"></i>
      </button>

      <!-- Desktop Sidebar Toggle -->
      <button type="button" class="btn btn-light btn-sm d-none d-lg-inline-flex align-items-center justify-content-center rounded-3" id="admin-sidebar-toggle-btn" style="width:38px;height:38px;border:1px solid #e2e8f0;" title="Sembunyikan / Tampilkan Sidebar">
        <i class="bi bi-layout-sidebar-inset fs-6 text-secondary"></i>
      </button>

      <div>
        <h5 class="mb-0 fw-bold" style="color:#1e3a8a;"><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?></h5>
        <p class="mb-0 text-muted" style="font-size:11.5px;">Kelola data alumni dan konten portal</p>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-sm-3">
      <!-- Quick Links -->
      <a href="alumni.php" class="btn btn-light btn-sm d-none d-md-flex align-items-center gap-1.5 rounded-3" style="font-size:12.5px; border:1px solid #e2e8f0;">
        <i class="bi bi-people-fill text-primary"></i> Data Alumni
      </a>
      <a href="lowongan.php" class="btn btn-light btn-sm d-none d-md-flex align-items-center gap-1.5 rounded-3" style="font-size:12.5px; border:1px solid #e2e8f0;">
        <i class="bi bi-briefcase-fill text-primary"></i> Lowongan
      </a>
      <a href="berita.php" class="btn btn-light btn-sm d-none d-md-flex align-items-center gap-1.5 rounded-3" style="font-size:12.5px; border:1px solid #e2e8f0;">
        <i class="bi bi-newspaper text-primary"></i> Berita
      </a>

      <!-- Admin Identity -->
      <div class="d-flex align-items-center gap-2 ps-2 border-start">
        <div class="text-end d-none d-sm-block">
          <div class="fw-semibold" style="font-size:13.5px; color:#1e3a8a;"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
          <div class="text-muted" style="font-size:10.5px;">Administrator</div>
        </div>
        <div class="admin-avatar" style="width:36px; height:36px; font-size:14px; border-radius:10px;">
          <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
        </div>
      </div>
    </div>
  </header>

  <!-- ══ Mobile Offcanvas Sidebar ══ -->
  <div class="offcanvas offcanvas-start" id="adminMobileSidebar" tabindex="-1" aria-labelledby="adminMobileSidebarLabel" style="max-width:280px; border-right:1px solid #e2e8f0; z-index:1060;">
    <div class="offcanvas-header" style="background:#ffffff; border-bottom:1px solid #f1f5f9; padding: 14px 16px;">
      <div class="d-flex align-items-center gap-2" id="adminMobileSidebarLabel">
        <div class="admin-brand-emblem" style="width:38px;height:38px;">
          <img src="../<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="Logo">
        </div>
        <div>
          <div class="fw-bold" style="font-size:13.5px; color:#1e3a8a;">Admin Portal</div>
          <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars(getSetting('campus_short_name', 'UHTP')) ?></div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="admin-nav-wrap">
      <!-- Section: Menu Utama -->
      <div class="admin-section-title">Menu Utama</div>
      <a href="index.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Dashboard') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-grid-1x2-fill"></i></div>
        <span>Dashboard</span>
      </a>
      <a href="alumni.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Data Alumni') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-people-fill"></i></div>
        <span>Data Alumni</span>
      </a>

      <!-- Section: Layanan & Tracer -->
      <div class="admin-section-title">Layanan &amp; Tracer</div>
      <a href="lowongan.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Lowongan') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-briefcase-fill"></i></div>
        <span>Lowongan Kerja</span>
      </a>
      <a href="pelamar.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Data Pelamar') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-file-earmark-person-fill"></i></div>
        <span>Data Pelamar</span>
        <?php if ($pendingApplicants > 0): ?>
          <span class="badge bg-danger admin-nav-badge"><?= $pendingApplicants ?></span>
        <?php endif; ?>
      </a>
      <a href="berita.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Berita Kampus') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-newspaper"></i></div>
        <span>Berita Kampus</span>
      </a>
      <a href="tracer.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Tracer Study') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
        <span>Tracer Study</span>
      </a>
      <a href="kuesioner.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Kuesioner') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-clipboard2-check-fill"></i></div>
        <span>Kuesioner</span>
      </a>
      <a href="forum.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Forum') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-chat-dots-fill"></i></div>
        <span>Forum Diskusi</span>
      </a>

      <!-- Section: Sistem & Pengaturan -->
      <div class="admin-section-title">Sistem &amp; Pengaturan</div>
      <a href="reset_requests.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Reset Password') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-key-fill"></i></div>
        <span>Lupa Password</span>
        <?php if ($pendingResets > 0): ?>
          <span class="badge bg-danger admin-nav-badge"><?= $pendingResets ?></span>
        <?php endif; ?>
      </a>
      <a href="laporan.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Laporan') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-bar-chart-fill"></i></div>
        <span>Laporan</span>
      </a>
      <a href="pengaturan.php" class="admin-nav-item w-100 <?= ($pageTitle === 'Pengaturan Kampus') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-gear-fill"></i></div>
        <span>Pengaturan Kampus</span>
      </a>
      <a href="#" onclick="openDatabaseBackupModal(); return false;" class="admin-nav-item w-100 <?= ($pageTitle === 'Backup') ? 'active' : '' ?>">
        <div class="admin-icon-box"><i class="bi bi-database-fill-down text-warning"></i></div>
        <span>Backup Database</span>
      </a>
    </div>

    <!-- Mobile Offcanvas User Footer -->
    <div class="admin-sidebar-footer">
      <div class="admin-user-card">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <div class="admin-user-avatar">
            <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
          </div>
          <div class="admin-user-details min-w-0">
            <div class="fw-bold text-truncate" style="font-size:12.5px; color:#1e293b;"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
            <div class="text-muted" style="font-size:10.5px;">Administrator</div>
          </div>
        </div>
        <button type="button" class="admin-btn-logout" data-bs-dismiss="offcanvas" onclick="showAdminLogoutModal()" title="Keluar / Logout">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- ══ Main Content ══ -->
  <div id="admin-main">
    <div class="p-3 p-md-4">
