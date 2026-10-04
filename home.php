<?php
/**
 * Portal Tracer Study & Alumni — Politeknik LP3I Pekanbaru
 * Designed with Antislop Craftsmanship: Authentic, Grounded Institutional Experience.
 */
require_once __DIR__ . '/config/session.php';
startAppSession();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Settings.php';

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'alumni') {
    header("Location: index.php"); exit;
}
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: admin/index.php"); exit;
}

$campusName    = getSetting('campus_name',       'POLITEKNIK LP3I PEKANBARU');
$campusShort   = getSetting('campus_short_name',  'LP3I');
$systemTitle   = getSetting('system_title',       'Portal Tracer Study & Alumni');
$campusLogo    = getSetting('campus_logo',        'assets/logo_univ.png');
$campusAddress = getSetting('campus_address',     'Jl. Mustafa Sari No. 5 Tangkerang Selatan, Pekanbaru - Riau');
$campusCity    = getSetting('campus_city',        'Pekanbaru');
$campusWeb     = getSetting('campus_website',     'https://lp3i.ac.id');
$campusEmail   = getSetting('campus_email',       'info@lp3i.ac.id');
$campusPhone   = getSetting('campus_phone',       '(0761) 33815');

$alumniCount = 0; $tracerCount = 0; $jobsCount = 0; $prodiCount = 0;
$newsList = []; $recentJobs = [];
$tracerStats = ['bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0];

try {
    $db = \Config\Database::getConnection();
    $alumniCount = (int) $db->query("SELECT COUNT(*) FROM `users` WHERE `role` = 'alumni'")->fetchColumn();
    $tracerCount = (int) $db->query("SELECT COUNT(*) FROM `tracer_study`")->fetchColumn();
    $jobsCount   = (int) $db->query("SELECT COUNT(*) FROM `jobs`")->fetchColumn();
    $prodiCount  = (int) $db->query("SELECT COUNT(DISTINCT `program`) FROM `users` WHERE `role` = 'alumni' AND `program` IS NOT NULL AND `program` != ''")->fetchColumn();
    
    // Tracer breakdown statistics
    $stmtTracer = $db->query("SELECT `status`, COUNT(*) as count FROM `tracer_study` GROUP BY `status`");
    $tracerBreakdown = $stmtTracer ? $stmtTracer->fetchAll(PDO::FETCH_ASSOC) : [];
    foreach ($tracerBreakdown as $item) {
        $st = strtolower($item['status'] ?? '');
        if (isset($tracerStats[$st])) {
            $tracerStats[$st] = (int) $item['count'];
        }
    }
    
    $stmtNews = $db->query("SELECT * FROM `news` ORDER BY `created_at` DESC LIMIT 4");
    $newsList = $stmtNews ? $stmtNews->fetchAll(PDO::FETCH_ASSOC) : [];
    
    $stmtJobs = $db->query("SELECT * FROM `jobs` ORDER BY `created_at` DESC LIMIT 6");
    $recentJobs = $stmtJobs ? $stmtJobs->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (\Throwable $e) {}

$tracerTotalAnswered = array_sum($tracerStats);
$tracerPct = $alumniCount > 0 ? round(($tracerCount / $alumniCount) * 100) : 0;
?><!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0f2460">
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="assets/logo_univ.png">
  <link rel="icon" type="image/png" href="<?= htmlspecialchars($campusLogo) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/theme.css?v=<?= time() ?>">
  <style>
    /* ── Institutional Design Tokens (Antislop: No AI Gradients or Glowing Orbs) ── */
    :root {
      --brand-navy: #0f2460;
      --brand-blue: #1e3a8a;
      --surface-subtle: #f8fafc;
      --surface-border: #e2e8f0;
      --text-main: #0f172a;
      --text-body: #334155;
      --text-muted: #64748b;
      --accent-green: #059669;
      --accent-amber: #d97706;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    /* ── Ultra-Sharp Modern Modal & Popup Overrides ── */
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

    body {
      font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: #ffffff;
      color: var(--text-body);
      margin: 0;
      padding: 0;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    /* ── Widescreen Responsive Container (Mengurangi Ruang Kosong Kanan & Kiri di Desktop) ── */
    .container,
    .container-lg,
    .container-md,
    .container-sm,
    .container-xl,
    .container-xxl {
      max-width: 1540px !important;
      padding-left: clamp(16px, 3.2vw, 44px) !important;
      padding-right: clamp(16px, 3.2vw, 44px) !important;
    }

    /* ── Top Institutional Header & Navigation (Slim & Compact) ── */
    .main-navbar {
      background-color: #ffffff;
      border-bottom: 1px solid var(--surface-border);
      position: sticky;
      top: 0;
      z-index: 1030;
      padding: 0;
      height: 56px;
      display: flex;
      align-items: center;
    }
    .brand-logo-frame {
      width: 34px;
      height: 34px;
      border-radius: 6px;
      background: #ffffff;
      border: 1px solid var(--surface-border);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3px;
      flex-shrink: 0;
    }
    .brand-logo-frame img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }
    .nav-anchor {
      color: var(--text-body);
      font-size: 13px;
      font-weight: 500;
      padding: 5px 10px;
      border-radius: 6px;
      text-decoration: none;
      transition: color 0.15s ease, background-color 0.15s ease;
    }
    .nav-anchor:hover {
      color: var(--brand-blue);
      background-color: var(--surface-subtle);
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

    /* ── Buttons (Specific, Solid, Non-pill) ── */
    .btn-solid-navy {
      background-color: var(--brand-navy);
      color: #ffffff;
      border: 1px solid var(--brand-navy);
      border-radius: 8px;
      font-weight: 600;
      height: 38px;
      padding: 0 16px;
      font-size: 13px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      line-height: 1;
      white-space: nowrap;
      transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .btn-solid-navy:hover {
      background-color: #173b9e;
      color: #ffffff;
    }
    .btn-outline-navy {
      background-color: transparent;
      color: var(--brand-navy);
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-weight: 600;
      height: 38px;
      padding: 0 16px;
      font-size: 13px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      line-height: 1;
      white-space: nowrap;
      transition: all 0.15s ease;
    }
    .btn-outline-navy:hover {
      background-color: var(--surface-subtle);
      border-color: var(--brand-navy);
      color: var(--brand-navy);
    }

    /* ── Hero Section (Admin Welcome Banner Background - Full Desktop & Responsive) ── */
    .hero-section {
      background: linear-gradient(135deg, #0f2460 0%, #1e3a8a 100%);
      color: #ffffff;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      min-height: calc(100vh - 56px);
      min-height: calc(100dvh - 56px);
      padding: 64px 0;
    }
    @media (max-width: 991.98px) {
      .hero-section {
        min-height: auto;
        padding: 44px 0 52px;
      }
    }
    @media (max-width: 576px) {
      .main-navbar {
        height: 52px;
      }
      .hero-section {
        padding: 32px 0 40px;
      }
      .hero-cta-buttons {
        flex-direction: column !important;
        width: 100%;
        gap: 10px !important;
      }
      .hero-cta-buttons .btn-hero-solid,
      .hero-cta-buttons .btn-hero-outline {
        width: 100% !important;
        height: 44px;
      }
      .section-wrap {
        padding: 36px 0;
      }
      .career-trust-banner, .workflow-cta-banner {
        flex-direction: column;
        align-items: stretch !important;
        padding: 18px 16px;
      }
      .career-trust-banner .btn-solid-navy,
      .workflow-cta-banner .btn-solid-navy,
      .workflow-cta-banner .btn-outline-navy {
        width: 100%;
        justify-content: center;
      }
      .workflow-cta-banner .d-flex.align-items-center.gap-2.flex-wrap {
        flex-direction: column;
        width: 100%;
        gap: 8px !important;
      }
    }
    .hero-headline {
      font-size: clamp(1.85rem, 3.6vw, 2.75rem);
      font-weight: 800;
      color: #ffffff;
      line-height: 1.22;
      letter-spacing: -0.02em;
      margin-bottom: 16px;
    }
    .hero-summary {
      font-size: clamp(14.5px, 1.15vw, 16px);
      color: rgba(255, 255, 255, 0.88);
      line-height: 1.7;
      max-width: 760px;
      margin-bottom: 28px;
    }
    .notice-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: #ffffff;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 14px;
      border-radius: 6px;
      margin-bottom: 20px;
    }
    .btn-hero-solid {
      background-color: #ffffff;
      color: #0f2460;
      border: 1px solid #ffffff;
      border-radius: 8px;
      font-weight: 700;
      height: 48px;
      padding: 0 24px;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      line-height: 1;
      white-space: nowrap;
      transition: all 0.15s ease;
      box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }
    .btn-hero-solid:hover {
      background-color: #f1f5f9;
      color: #0b1b48;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    }
    .btn-hero-outline {
      background-color: rgba(255, 255, 255, 0.1);
      color: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.35);
      border-radius: 8px;
      font-weight: 600;
      height: 48px;
      padding: 0 24px;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      line-height: 1;
      white-space: nowrap;
      transition: all 0.15s ease;
    }
    .btn-hero-outline:hover {
      background-color: rgba(255, 255, 255, 0.2);
      color: #ffffff;
      border-color: #ffffff;
    }
    .hero-watermark {
      opacity: 0.12;
      transform: rotate(-6deg);
      user-select: none;
      pointer-events: none;
    }
    .hero-watermark i {
      font-size: clamp(200px, 20vw, 290px);
      color: #ffffff;
      line-height: 1;
      display: inline-block;
    }
    .hero-scroll-indicator {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      color: rgba(255, 255, 255, 0.65);
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      text-decoration: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      transition: color 0.15s ease;
      z-index: 10;
    }
    .hero-scroll-indicator:hover {
      color: #ffffff;
    }
    .hero-scroll-indicator i {
      font-size: 16px;
      animation: heroBounce 2s infinite;
    }
    @keyframes heroBounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(5px); }
      60% { transform: translateY(3px); }
    }

    /* ── Content Section Headers ── */
    .section-wrap {
      padding: 56px 0;
      border-bottom: 1px solid var(--surface-border);
    }
    .section-wrap:nth-child(even) {
      background-color: var(--surface-subtle);
    }
    .section-kicker {
      font-size: 11.5px;
      font-weight: 700;
      color: var(--brand-blue);
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 6px;
    }
    .section-heading {
      font-size: 22px;
      font-weight: 800;
      color: var(--text-main);
      margin-bottom: 8px;
    }
    .section-desc {
      font-size: 14px;
      color: var(--text-muted);
      max-width: 760px;
      margin-bottom: 32px;
    }

    /* ── Career & Job Openings (Institutional Design) ── */
    .career-card {
      background: #ffffff;
      border: 1px solid var(--surface-border);
      border-radius: 12px;
      padding: 22px 22px 18px;
      display: flex;
      flex-direction: column;
      height: 100%;
      transition: all 0.22s ease;
      cursor: pointer;
      position: relative;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }
    .career-card:hover {
      transform: translateY(-3px);
      border-color: #93c5fd;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .career-company-avatar {
      width: 46px;
      height: 46px;
      border-radius: 10px;
      background-color: #f1f5f9;
      border: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      overflow: hidden;
      font-weight: 800;
      font-size: 17px;
      color: var(--brand-navy);
    }
    .career-company-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .career-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--brand-navy);
      line-height: 1.35;
      margin-top: 12px;
      margin-bottom: 10px;
    }
    .career-company-name {
      font-size: 13px;
      font-weight: 600;
      color: #334155;
    }
    .badge-verified-partner {
      background-color: #ecfdf5;
      color: #047857;
      border: 1px solid #a7f3d0;
      font-size: 10.5px;
      font-weight: 600;
      padding: 2px 7px;
      border-radius: 4px;
      display: inline-flex;
      align-items: center;
      gap: 3.5px;
    }
    .badge-job-type {
      background-color: #eff6ff;
      color: var(--brand-blue);
      border: 1px solid #bfdbfe;
      font-size: 11px;
      font-weight: 600;
      padding: 3px 9px;
      border-radius: 6px;
    }
    .career-info-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-bottom: 14px;
    }
    .career-info-pill {
      font-size: 12px;
      color: #475569;
      background-color: var(--surface-subtle);
      border: 1px solid var(--surface-border);
      border-radius: 6px;
      padding: 4px 9px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .career-card-footer {
      margin-top: auto;
      padding-top: 14px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12px;
    }
    .career-action-link {
      color: var(--brand-blue);
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: color 0.15s ease;
    }
    .career-card:hover .career-action-link {
      color: #1d4ed8;
      text-decoration: underline;
    }
    .career-trust-banner {
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 12px;
      padding: 20px 24px;
      margin-top: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    /* ── News Editorial Card ── */
    .news-editorial {
      background: #ffffff;
      border: 1px solid var(--surface-border);
      border-radius: 10px;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      cursor: pointer;
      transition: border-color 0.15s ease;
    }
    .news-editorial:hover {
      border-color: #93c5fd;
    }
    .news-editorial-thumb {
      height: 160px;
      background-color: #e2e8f0;
      overflow: hidden;
    }
    .news-editorial-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* ── Workflow Stepper & Pathway (Institutional Craftsmanship) ── */
    .step-flow-card {
      background: #ffffff;
      border: 1px solid var(--surface-border);
      border-radius: 12px;
      padding: 24px 20px;
      height: 100%;
      display: flex;
      flex-direction: column;
      position: relative;
      transition: all 0.25s ease;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .step-flow-card:hover {
      transform: translateY(-4px);
      border-color: #93c5fd;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .step-flow-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }
    .step-flow-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background-color: #eff6ff;
      border: 1px solid #dbeafe;
      color: var(--brand-blue);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }
    .step-flow-badge {
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      background-color: var(--surface-subtle);
      border: 1px solid var(--surface-border);
      border-radius: 6px;
      padding: 3px 8px;
      letter-spacing: 0.05em;
    }
    .step-flow-title {
      font-size: 15px;
      font-weight: 800;
      color: var(--brand-navy);
      margin-bottom: 8px;
      line-height: 1.35;
    }
    .step-flow-desc {
      font-size: 12.5px;
      color: var(--text-muted);
      line-height: 1.6;
      margin-bottom: 16px;
      flex-grow: 1;
    }
    .step-flow-footer {
      margin-top: auto;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
      font-size: 11.5px;
      color: var(--text-muted);
    }
    .workflow-cta-banner {
      background: linear-gradient(135deg, #ffffff 0%, #f0f7ff 100%);
      border: 1px solid #bfdbfe;
      border-radius: 12px;
      padding: 22px 26px;
      margin-top: 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      box-shadow: 0 2px 12px rgba(30, 58, 138, 0.04);
    }

    /* ── Progress Bar ── */
    .progress-bar-wrap {
      background-color: #e2e8f0;
      height: 6px;
      border-radius: 3px;
      overflow: hidden;
    }
    .progress-bar-fill {
      height: 100%;
      border-radius: 3px;
    }

    /* ── Footer ── */
    .site-footer {
      background-color: var(--brand-navy);
      color: #cbd5e1;
      padding: 48px 0 24px;
      font-size: 13px;
    }
    .site-footer a {
      color: #94a3b8;
      text-decoration: none;
      transition: color 0.15s ease;
    }
    .site-footer a:hover {
      color: #ffffff;
    }

    /* ── Scroll Reveal Animations ── */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.55s cubic-bezier(0.22, 0.61, 0.36, 1),
                  transform 0.55s cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    .reveal.reveal-fade {
      transform: none;
    }
    .reveal.reveal-left {
      transform: translateX(-28px);
    }
    .reveal.reveal-right {
      transform: translateX(28px);
    }
    .reveal.visible {
      opacity: 1;
      transform: translate(0, 0);
    }
    /* Stagger delay untuk grid items */
    .reveal-stagger > .reveal:nth-child(1) { transition-delay: 0s; }
    .reveal-stagger > .reveal:nth-child(2) { transition-delay: 0.08s; }
    .reveal-stagger > .reveal:nth-child(3) { transition-delay: 0.16s; }
    .reveal-stagger > .reveal:nth-child(4) { transition-delay: 0.24s; }
    .reveal-stagger > .reveal:nth-child(5) { transition-delay: 0.32s; }
    .reveal-stagger > .reveal:nth-child(6) { transition-delay: 0.40s; }

    /* Navbar shadow saat scroll */
    .main-navbar.scrolled {
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.08);
    }
  </style>
</head>
<body>

  <!-- ══ MAIN NAVBAR (SLIM & BALANCED) ══ -->
  <header class="main-navbar">
    <div class="container d-flex align-items-center justify-content-between">
      
      <!-- Brand Logo & Name -->
      <a href="home.php" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
        <div class="brand-logo-frame">
          <img src="<?= htmlspecialchars($campusLogo) ?>" alt="<?= htmlspecialchars($campusShort) ?>">
        </div>
        <div class="d-flex flex-column justify-content-center min-w-0">
          <div class="fw-bold text-truncate" style="font-size:13.5px; color:var(--brand-navy); line-height:1.2;">
            <span class="d-none d-sm-inline"><?= htmlspecialchars($campusName) ?></span>
            <span class="d-inline d-sm-none"><?= htmlspecialchars($campusShort) ?> Pekanbaru</span>
          </div>
          <div class="text-muted text-truncate d-none d-sm-block" style="font-size:11px; line-height:1.2;">
            <?= htmlspecialchars($systemTitle) ?>
          </div>
        </div>
      </a>

      <!-- Navigation Links -->
      <nav class="d-none d-lg-flex align-items-center gap-1">
        <a href="#beranda" class="nav-anchor">Beranda</a>
        <a href="#tujuan" class="nav-anchor">Tujuan</a>
        <a href="#loker" class="nav-anchor">Lowongan</a>
        <a href="#panduan" class="nav-anchor">Panduan</a>
        <a href="#berita" class="nav-anchor">Berita</a>
        <a href="#kontak" class="nav-anchor">Kontak</a>
      </nav>

      <!-- Auth Actions -->
      <div class="d-flex align-items-center gap-1.5 gap-sm-2 flex-shrink-0">
        <a href="login.php" class="btn-outline-navy d-none d-sm-inline-flex">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Masuk</span>
        </a>
        <a href="register.php" class="btn-solid-navy px-2.5 px-sm-3">
          <i class="bi bi-person-plus-fill"></i>
          <span class="d-none d-sm-inline">Registrasi Alumni</span>
          <span class="d-inline d-sm-none">Daftar</span>
        </a>
        <!-- Mobile Toggle -->
        <button class="btn btn-outline-secondary btn-sm d-lg-none d-inline-flex align-items-center justify-content-center p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navDrawer" aria-label="Menu Navigasi" style="width:38px;height:38px;border-radius:8px;">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>

    </div>
  </header>

  <!-- ══ MOBILE DRAWER ══ -->
  <div class="offcanvas offcanvas-start" id="navDrawer" tabindex="-1">
    <div class="offcanvas-header border-bottom py-3">
      <div class="d-flex align-items-center gap-2">
        <div class="brand-logo-frame" style="width:34px;height:34px;">
          <img src="<?= htmlspecialchars($campusLogo) ?>" alt="Logo">
        </div>
        <div>
          <div class="fw-bold" style="font-size:13.5px;color:var(--brand-navy);"><?= htmlspecialchars($campusShort) ?></div>
          <div class="text-muted" style="font-size:11px;">Tracer Study &amp; Alumni</div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3 d-flex flex-column justify-content-between">
      <div class="d-flex flex-column gap-1">
        <a href="#beranda" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-house me-2"></i>Beranda</a>
        <a href="#tujuan" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-journal-text me-2"></i>Tujuan</a>
        <a href="#loker" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-briefcase me-2"></i>Lowongan</a>
        <a href="#panduan" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-list-check me-2"></i>Panduan</a>
        <a href="#berita" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-newspaper me-2"></i>Berita</a>
        <a href="#kontak" class="nav-anchor" data-bs-dismiss="offcanvas"><i class="bi bi-geo-alt me-2"></i>Kontak</a>
      </div>
      <div class="d-flex flex-column gap-2 pt-3 border-top">
        <a href="login.php" class="btn-outline-navy w-100 justify-content-center">Masuk ke Akun</a>
        <a href="register.php" class="btn-solid-navy w-100 justify-content-center">Daftar Akun Alumni</a>
      </div>
    </div>
  </div>

  <!-- ══ HERO SECTION (ADMIN DASHBOARD STYLE - FULL DESKTOP & RESPONSIVE) ══ -->
  <section class="hero-section" id="beranda">
    <div class="container position-relative w-100 py-lg-4">
      <div class="row align-items-center">
        
        <!-- Left: Context & Action -->
        <div class="col-lg-8 col-xl-7">
          <h1 class="hero-headline">
            Penelusuran Jejak Karir Lulusan &amp; Penguatan Mutu Almamater
          </h1>

          <p class="hero-summary">
            Sistem resmi <?= htmlspecialchars($campusName) ?> untuk mengumpulkan data transisi lulusan menuju dunia kerja, menilai keselarasan kurikulum vokasi, serta pendataan rekam jejak karir alumni.
          </p>

          <div class="d-flex align-items-center gap-3 flex-wrap mb-4 hero-cta-buttons">
            <a href="login.php" class="btn-hero-solid">
              <i class="bi bi-pencil-square"></i>
              <span>Isi Kuesioner Tracer Study</span>
            </a>
            <a href="register.php" class="btn-hero-outline">
              <i class="bi bi-person-plus"></i>
              <span>Registrasi Akun Alumni</span>
            </a>
          </div>
        </div>

        <!-- Right: Subtle Academic Watermark / Crest (Matching Admin Welcome Banner) -->
        <div class="col-lg-4 col-xl-5 text-end d-none d-lg-block">
          <div class="hero-watermark">
            <i class="bi bi-mortarboard-fill"></i>
          </div>
        </div>

      </div>
    </div>

    <!-- Scroll Indicator on Desktop -->
    <a href="#tujuan" class="hero-scroll-indicator d-none d-lg-flex" aria-label="Scroll ke konten">
      <span>Eksplorasi</span>
      <i class="bi bi-chevron-down"></i>
    </a>
  </section>

  <!-- ══ 4. TUJUAN & LANDASAN TRACER STUDY ══ -->
  <section class="section-wrap" id="tujuan">
    <div class="container">
      <div class="section-kicker reveal reveal-fade">Landasan &amp; Relevansi</div>
      <h2 class="section-heading reveal">Tujuan Penyelenggaraan Tracer Study</h2>
      <p class="section-desc reveal">
        Data yang Anda isikan berkontribusi langsung pada akreditasi program studi dan pemutakhiran materi ajar agar sesuai dengan kebutuhan industri masa kini.
      </p>

      <div class="row g-4 align-items-start reveal-stagger">
        
        <!-- Left: 3 Concrete Pillars -->
        <div class="col-lg-6 reveal reveal-left">
          <div class="d-flex flex-column gap-3">
            <div class="p-3 bg-white border rounded-3 d-flex gap-3">
              <div class="rounded p-2.5 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#eff6ff;color:var(--brand-blue);">
                <i class="bi bi-file-earmark-check-fill fs-5"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1" style="color:var(--brand-navy);font-size:14px;">Pemenuhan Indikator Kinerja Utama (IKU-1)</h6>
                <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.55;">
                  Melaporkan persentase lulusan yang berhasil memperoleh pekerjaan layak, melanjutkan studi, atau berwirausaha mandiri kepada Kemendikbudristek.
                </p>
              </div>
            </div>

            <div class="p-3 bg-white border rounded-3 d-flex gap-3">
              <div class="rounded p-2.5 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fef3c7;color:var(--accent-amber);">
                <i class="bi bi-tools fs-5"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1" style="color:var(--brand-navy);font-size:14px;">Evaluasi Kurikulum Berbasis Kebutuhan Industri</h6>
                <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.55;">
                  Umpan balik dari alumni di tempat kerja digunakan para dosen pengampu untuk menyelaraskan silabus vokasi dengan standar operasional dunia usaha dan industri.
                </p>
              </div>
            </div>

            <div class="p-3 bg-white border rounded-3 d-flex gap-3">
              <div class="rounded p-2.5 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#f0fdf4;color:var(--accent-green);">
                <i class="bi bi-patch-check-fill fs-5"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1" style="color:var(--brand-navy);font-size:14px;">Akreditasi BAN-PT &amp; Lembaga Akreditasi Mandiri</h6>
                <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.55;">
                  Tingkat masa tunggu lulusan dan keselarasan bidang pekerjaan merupakan kriteria kuantitatif pokok dalam penilaian status akreditasi institusi dan jurusan.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Status Penyerapan Riil -->
        <div class="col-lg-6 reveal reveal-right">
          <div class="p-4 bg-white border rounded-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
              <div>
                <h6 class="fw-bold mb-0" style="color:var(--brand-navy);font-size:14px;">Distribusi Status Karir Responden</h6>
                <span class="text-muted" style="font-size:11.5px;">Berdasarkan <?= number_format($tracerTotalAnswered) ?> responden terverifikasi</span>
              </div>
            </div>

            <?php
            $distList = [
              ['label' => 'Bekerja (Perusahaan Swasta / BUMN / Instansi)', 'key' => 'bekerja',   'color' => '#1e3a8a'],
              ['label' => 'Melanjutkan Pendidikan Tinggi / Vokasi Lanjut', 'key' => 'kuliah',    'color' => '#059669'],
              ['label' => 'Wirausaha / Membuka Lapangan Usaha Mandiri',    'key' => 'wirausaha', 'color' => '#d97706'],
            ];
            foreach ($distList as $dist):
              $c = $tracerStats[$dist['key']] ?? 0;
              $p = $tracerTotalAnswered > 0 ? round(($c / $tracerTotalAnswered) * 100) : 0;
            ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:12.5px;">
                <span class="fw-semibold text-dark"><?= $dist['label'] ?></span>
                <span class="fw-bold" style="color:<?= $dist['color'] ?>;"><?= $c ?> alumni (<?= $p ?>%)</span>
              </div>
              <div class="progress-bar-wrap">
                <div class="progress-bar-fill" style="width:<?= $p ?>%; background-color:<?= $dist['color'] ?>;"></div>
              </div>
            </div>
            <?php endforeach; ?>

            <div class="p-3 bg-light rounded mt-3 border" style="font-size:12px; color:var(--text-muted); line-height:1.5;">
              <i class="bi bi-info-circle-fill me-1 text-primary"></i>
              Seluruh data alumni dijamin kerahasiaannya dan hanya dilaporkan dalam bentuk agregat statistik akademik.
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══ 5. BURSA LOWONGAN KERJA MITRA ══ -->
  <section class="section-wrap" id="loker">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <div class="reveal">
          <div class="section-kicker">Kemitraan Industri &amp; Bursa Karir</div>
          <h2 class="section-heading mb-0">Lowongan Karir Terverifikasi</h2>
          <div class="text-muted" style="font-size:13.5px;">Peluang kerja resmi dari perusahaan rekanan bagi alumni dan lulusan baru</div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-light text-secondary border px-2.5 py-1.5 d-none d-sm-inline-flex align-items-center" style="font-size:12px;">
            <i class="bi bi-briefcase-fill text-primary me-1.5"></i><?= $jobsCount ?> Lowongan Aktif
          </span>
          <a href="login.php" class="btn-outline-navy btn-sm">
            Lihat Semua Lowongan <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

      <?php if (empty($recentJobs)): ?>
        <div class="p-5 bg-white border rounded-3 text-center text-muted">
          <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:54px; height:54px; background:#f1f5f9; color:#64748b;">
            <i class="bi bi-briefcase fs-3"></i>
          </div>
          <h6 class="fw-bold text-dark mt-2 mb-1">Belum Ada Lowongan Aktif</h6>
          <span style="font-size:13px;">Lowongan kerja dari perusahaan mitra akan dipublikasikan secara berkala di portal ini.</span>
        </div>
      <?php else: ?>
        <div class="row g-3 g-lg-4">
          <?php foreach ($recentJobs as $job): 
            $compName = trim($job['company'] ?? 'Perusahaan Mitra');
            $compInitial = strtoupper(substr($compName, 0, 1));
            $thumb = !empty($job['thumbnail']) ? htmlspecialchars($job['thumbnail']) : '';
            $hasThumb = !empty($job['thumbnail']) && file_exists(__DIR__ . '/' . $job['thumbnail']);
          ?>
            <div class="col-md-6 col-lg-6">
              <div class="career-card" onclick="openJobDetail(<?= htmlspecialchars(json_encode($job), ENT_QUOTES, 'UTF-8') ?>)">
                <!-- Top Header -->
                <div class="d-flex align-items-start justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="career-company-avatar">
                      <?php if ($hasThumb): ?>
                        <img src="<?= $thumb ?>" alt="<?= htmlspecialchars($compName) ?>">
                      <?php else: ?>
                        <span><?= $compInitial ?: '<i class="bi bi-building"></i>' ?></span>
                      <?php endif; ?>
                    </div>
                    <div class="min-w-0">
                      <div class="d-flex align-items-center gap-2 flex-wrap mb-0.5">
                        <span class="career-company-name text-truncate"><?= htmlspecialchars($compName) ?></span>
                        <span class="badge-verified-partner"><i class="bi bi-patch-check-fill"></i>Terverifikasi</span>
                      </div>
                      <div class="text-muted text-truncate" style="font-size: 11.5px;">
                        <i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($job['location'] ?? 'Indonesia') ?>
                      </div>
                    </div>
                  </div>
                  <span class="badge-job-type flex-shrink-0"><?= htmlspecialchars($job['type'] ?? 'Full Time') ?></span>
                </div>

                <!-- Job Title -->
                <h5 class="career-title"><?= htmlspecialchars($job['title']) ?></h5>

                <!-- Key Info Pills -->
                <div class="career-info-tags">
                  <div class="career-info-pill">
                    <i class="bi bi-cash-stack text-success"></i>
                    <span><?= htmlspecialchars(!empty($job['salary']) ? $job['salary'] : 'Gaji Kompetitif') ?></span>
                  </div>
                  <?php if (!empty($job['deadline'])): ?>
                  <div class="career-info-pill">
                    <i class="bi bi-calendar-event text-warning"></i>
                    <span>Batas: <?= date('d M Y', strtotime($job['deadline'])) ?></span>
                  </div>
                  <?php else: ?>
                  <div class="career-info-pill">
                    <i class="bi bi-lightning-charge-fill text-primary"></i>
                    <span>Rekrutmen Aktif</span>
                  </div>
                  <?php endif; ?>
                </div>

                <!-- Card Footer -->
                <div class="career-card-footer">
                  <span class="text-muted">
                    <i class="bi bi-shield-check text-success me-1"></i>Pusat Karir Kampus
                  </span>
                  <span class="career-action-link">
                    Detail &amp; Syarat <i class="bi bi-arrow-right"></i>
                  </span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Career Assurance Strip -->
        <div class="career-trust-banner">
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px; height:44px; background:#eff6ff; color:#1e3a8a;">
              <i class="bi bi-buildings-fill fs-5"></i>
            </div>
            <div>
              <div class="fw-bold" style="font-size:14px; color:var(--brand-navy);">Kemitraan Industri Resmi &amp; Penyaluran Kerja</div>
              <div class="text-muted" style="font-size:12px;">Seluruh peluang karir divalidasi langsung oleh Biro Karir &amp; Kerjasama Industri almamater.</div>
            </div>
          </div>
          <a href="login.php" class="btn-solid-navy btn-sm">
            <i class="bi bi-file-earmark-person"></i> Unggah CV &amp; Lamar
          </a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ══ 6. ALUR PENGISIAN TRACER STUDY ══ -->
  <section class="section-wrap" id="panduan">
    <div class="container">
      <div class="section-kicker reveal reveal-fade">Petunjuk Teknis</div>
      <h2 class="section-heading reveal">Alur Pengisian Kuesioner Tracer Study</h2>
      <p class="section-desc reveal">
        Proses pengisian instrumen survei membutuhkan estimasi waktu 5&ndash;10 menit. Ikuti empat tahapan verifikasi berikut ini:
      </p>

      <!-- 4 Connected Steps Grid -->
      <div class="row g-3 g-lg-4">
        
        <!-- Step 1 -->
        <div class="col-md-6 col-lg-3">
          <div class="step-flow-card">
            <div class="step-flow-top">
              <div class="step-flow-icon">
                <i class="bi bi-person-check-fill"></i>
              </div>
              <span class="step-flow-badge">TAHAP 01</span>
            </div>
            <h5 class="step-flow-title">Registrasi &amp; Masuk Akun</h5>
            <p class="step-flow-desc">
              Masuk menggunakan username atau NIM dan kata sandi yang telah terdaftar di portal alumni kampus.
            </p>
            <div class="step-flow-footer d-flex align-items-center justify-content-between">
              <span><i class="bi bi-clock me-1 text-primary"></i>~1 Menit</span>
              <span class="badge bg-light text-secondary border">Kredensial</span>
            </div>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="col-md-6 col-lg-3">
          <div class="step-flow-card">
            <div class="step-flow-top">
              <div class="step-flow-icon" style="background:#fef3c7; border-color:#fde68a; color:#b45309;">
                <i class="bi bi-mortarboard-fill"></i>
              </div>
              <span class="step-flow-badge">TAHAP 02</span>
            </div>
            <h5 class="step-flow-title">Validasi Data Kelulusan</h5>
            <p class="step-flow-desc">
              Periksa dan pastikan program studi, nomor pokok mahasiswa, serta tahun yudisium sesuai dengan ijazah resmi.
            </p>
            <div class="step-flow-footer d-flex align-items-center justify-content-between">
              <span><i class="bi bi-shield-check me-1 text-warning"></i>Verifikasi</span>
              <span class="badge bg-light text-secondary border">Data Ijazah</span>
            </div>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="col-md-6 col-lg-3">
          <div class="step-flow-card">
            <div class="step-flow-top">
              <div class="step-flow-icon" style="background:#eff6ff; border-color:#bfdbfe; color:#1d4ed8;">
                <i class="bi bi-clipboard2-check-fill"></i>
              </div>
              <span class="step-flow-badge">TAHAP 03</span>
            </div>
            <h5 class="step-flow-title">Pengisian Kuesioner IKU-1</h5>
            <p class="step-flow-desc">
              Jawab kuesioner seputar status karir saat ini, relevansi materi kuliah vokasi, dan masa tunggu kerja.
            </p>
            <div class="step-flow-footer d-flex align-items-center justify-content-between">
              <span><i class="bi bi-ui-checks me-1 text-primary"></i>Survei Resmi</span>
              <span class="badge bg-light text-secondary border">Kemendikbud</span>
            </div>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="col-md-6 col-lg-3">
          <div class="step-flow-card" style="border-color:#a7f3d0;">
            <div class="step-flow-top">
              <div class="step-flow-icon" style="background:#ecfdf5; border-color:#a7f3d0; color:var(--accent-green);">
                <i class="bi bi-patch-check-fill"></i>
              </div>
              <span class="step-flow-badge" style="background:#ecfdf5; border-color:#a7f3d0; color:var(--accent-green);">SELESAI</span>
            </div>
            <h5 class="step-flow-title" style="color:var(--accent-green);">Rekam Jejak Terverifikasi</h5>
            <p class="step-flow-desc">
              Data tersimpan aman di database, bukti pengisian terbit, dan lembar dokumen alumni siap diakses.
            </p>
            <div class="step-flow-footer d-flex align-items-center justify-content-between">
              <span><i class="bi bi-file-earmark-check me-1 text-success"></i>Dokumen Resmi</span>
              <span class="badge" style="background:#ecfdf5; color:var(--accent-green); border:1px solid #a7f3d0;">Otomatis</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Action Banner Underneath -->
      <div class="workflow-cta-banner">
        <div class="d-flex align-items-center gap-3">
          <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px; height:48px; background:#eff6ff; color:#1e3a8a;">
            <i class="bi bi-pencil-square fs-4"></i>
          </div>
          <div>
            <div class="fw-bold" style="font-size:15px; color:var(--brand-navy);">Siap Berpartisipasi dalam Pengisian Kuesioner?</div>
            <div class="text-muted" style="font-size:12.5px;">Partisipasi Anda berkontribusi langsung pada akreditasi institusi dan peningkatan kurikulum almamater.</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <a href="login.php" class="btn-solid-navy">
            <i class="bi bi-box-arrow-in-right"></i> Mulai Isi Kuesioner
          </a>
          <a href="register.php" class="btn-outline-navy">
            <i class="bi bi-person-plus"></i> Registrasi Alumni
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- ══ 7. BERITA & PENGUMUMAN KAMPUS ══ -->
  <section class="section-wrap" id="berita">
    <div class="container">
      <div class="section-kicker reveal reveal-fade">Warta Almamater</div>
      <h2 class="section-heading reveal">Berita &amp; Informasi Terkini</h2>
      <p class="section-desc reveal">Publikasi resmi seputar agenda akademik, rekrutmen mitra, dan kegiatan ikatan alumni.</p>

      <?php if (empty($newsList)): ?>
        <div class="p-4 bg-white border rounded text-center text-muted">
          <i class="bi bi-newspaper fs-2 d-block mb-1 opacity-50"></i>
          <span style="font-size:13px;">Belum ada berita yang dipublikasikan saat ini.</span>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($newsList as $news): ?>
            <div class="col-md-6 col-lg-3">
              <div class="news-editorial" onclick="openNewsDetail(<?= htmlspecialchars(json_encode($news), ENT_QUOTES, 'UTF-8') ?>)">
                <div class="news-editorial-thumb">
                  <?php if (!empty($news['image'])): ?>
                    <img src="<?= htmlspecialchars($news['image']) ?>" alt="Thumbnail" onerror="this.src='assets/logo_univ.png'; this.style.objectFit='contain'; this.style.padding='24px';">
                  <?php else: ?>
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                      <i class="bi bi-image fs-1 opacity-25"></i>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                  <div class="text-muted mb-1" style="font-size:11px;">
                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($news['created_at'])) ?>
                  </div>
                  <h6 class="fw-bold mb-2" style="font-size:13.5px;color:var(--brand-navy);line-height:1.4;">
                    <?= htmlspecialchars($news['title']) ?>
                  </h6>
                  <p class="text-muted mb-3 flex-grow-1" style="font-size:12px;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    <?= htmlspecialchars($news['description'] ?? '') ?>
                  </p>
                  <span class="text-primary fw-semibold mt-auto" style="font-size:12px;">
                    Baca Berita <i class="bi bi-arrow-right-short"></i>
                  </span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ══ 8. SEKRETARIAT & LAYANAN BANTUAN ══ -->
  <section class="section-wrap" id="kontak">
    <div class="container">
      <div class="row g-4 align-items-center">
        
        <div class="col-lg-6 reveal reveal-left">
          <div class="section-kicker">Layanan Kampus</div>
          <h2 class="section-heading mb-2">Sekretariat Tracer Study &amp; Karir Alumni</h2>
          <p class="text-muted mb-4" style="font-size:13.5px;">
            Memerlukan bantuan teknis terkait data NIM, reset kata sandi akun alumni, atau informasi kerjasama rekrutmen mitra industri? Silakan hubungi unit layanan resmi kami.
          </p>

          <div class="d-flex flex-column gap-2 text-dark" style="font-size:13px;">
            <div class="d-flex align-items-start gap-2.5">
              <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
              <span><?= htmlspecialchars($campusAddress) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2.5">
              <i class="bi bi-telephone-fill text-primary"></i>
              <a href="tel:<?= htmlspecialchars($campusPhone) ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($campusPhone) ?></a>
            </div>
            <div class="d-flex align-items-center gap-2.5">
              <i class="bi bi-envelope-fill text-primary"></i>
              <a href="mailto:<?= htmlspecialchars($campusEmail) ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($campusEmail) ?></a>
            </div>
            <div class="d-flex align-items-center gap-2.5">
              <i class="bi bi-globe text-primary"></i>
              <a href="<?= htmlspecialchars($campusWeb) ?>" target="_blank" rel="noopener" class="text-decoration-none text-dark"><?= htmlspecialchars(str_replace(['https://','http://'],'',$campusWeb)) ?></a>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="p-4 bg-white border rounded-3">
            <h6 class="fw-bold mb-2" style="color:var(--brand-navy);font-size:14px;">Akses Cepat Layanan Alumni</h6>
            <p class="text-muted mb-3" style="font-size:12.5px;">Pilih tautan langsung berikut untuk mengakses fungsi portal:</p>
            
            <div class="d-grid gap-2">
              <a href="login.php" class="btn-solid-navy justify-content-between">
                <span><i class="bi bi-pencil-square me-2"></i>Masuk &amp; Isi Kuesioner Tracer</span>
                <i class="bi bi-arrow-right"></i>
              </a>
              <a href="register.php" class="btn-outline-navy justify-content-between">
                <span><i class="bi bi-person-plus-fill me-2"></i>Registrasi Alumni Angkatan Baru</span>
                <i class="bi bi-arrow-right"></i>
              </a>
              <a href="forgot_password.php" class="btn-outline-navy justify-content-between">
                <span><i class="bi bi-key-fill me-2"></i>Bantuan Lupa Kata Sandi Akun</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══ 9. SITE FOOTER ══ -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
        <div class="col-md-6">
          <div class="fw-bold text-white mb-1" style="font-size:14.5px;"><?= htmlspecialchars($campusName) ?></div>
          <div style="color:#94a3b8; font-size:12.5px;" class="mb-2"><?= htmlspecialchars($systemTitle) ?></div>
          <p class="mb-0" style="color:#64748b; font-size:12px; max-width:440px;">
            Platform resmi evaluasi mutu dan penelusuran lulusan perguruan tinggi vokasi berstandar IKU-1 Kemendikbudristek Republik Indonesia.
          </p>
        </div>
        <div class="col-md-6 text-md-end">
          <div class="d-flex justify-content-md-end gap-3 mb-2" style="font-size:13px;">
            <a href="login.php">Masuk Portal</a>
            <a href="register.php">Registrasi Alumni</a>
          </div>
          <div style="color:#64748b; font-size:11.5px;">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($campusName) ?>. Hak Cipta Dilindungi Undang-Undang.
          </div>
          <div class="mt-2" style="font-size:11.5px; color:#64748b;">
            Developed by <a href="https://github.com/WalZetass-Kar" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none" style="color:#94a3b8; transition:color 0.2s;" onmouseover="this.style.color='#38bdf8'" onmouseout="this.style.color='#94a3b8'"><i class="bi bi-github me-1"></i>WalZetass-Kar</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- ══ MODAL DETAIL LOKER ══ -->
  <div class="modal fade" id="modalLoker" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
      <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
        <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <div id="mLokerAvatar" class="career-company-avatar rounded-3 border d-flex align-items-center justify-content-center bg-light flex-shrink-0" style="width:48px; height:48px; font-size:17px; overflow:hidden;">
              <span id="mLokerInitial"></span>
              <img id="mLokerThumb" src="" alt="Logo" style="display:none; width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="min-w-0">
              <h5 class="modal-title fw-bold mb-0 text-truncate text-dark" id="mLokerTitle" style="font-size:16px;"></h5>
              <div class="d-flex align-items-center gap-2 mt-0.5 flex-wrap">
                <span class="text-secondary small fw-semibold" id="mLokerCompany"></span>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size:11px;">
                  <i class="bi bi-patch-check-fill me-1"></i>Mitra Terverifikasi
                </span>
              </div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-3 p-md-4">
          <div class="d-flex flex-wrap gap-2 mb-3 pb-3 border-bottom">
            <span class="badge bg-light text-dark border px-2.5 py-1.5" style="border-radius:8px;" id="mLokerType"></span>
            <span class="badge bg-light text-dark border px-2.5 py-1.5" style="border-radius:8px;" id="mLokerLocation"></span>
            <span class="badge bg-light text-dark border px-2.5 py-1.5" style="border-radius:8px;" id="mLokerSalary"></span>
            <span class="badge bg-light text-dark border px-2.5 py-1.5" style="border-radius:8px; display:none;" id="mLokerDeadline"></span>
          </div>

          <div class="mb-3">
            <h6 class="fw-bold mb-2 d-flex align-items-center gap-1.5 text-dark" style="font-size:13.5px;">
              <i class="bi bi-card-text text-primary"></i> Deskripsi Pekerjaan:
            </h6>
            <div class="p-3 bg-light rounded-3 border text-secondary small" style="line-height:1.65;white-space:pre-wrap;" id="mLokerDesc"></div>
          </div>

          <div class="mb-3" id="mLokerReqWrap">
            <h6 class="fw-bold mb-2 d-flex align-items-center gap-1.5 text-dark" style="font-size:13.5px;">
              <i class="bi bi-check2-square text-success"></i> Kualifikasi &amp; Persyaratan:
            </h6>
            <div class="p-3 bg-light rounded-3 border text-secondary small" style="line-height:1.65;white-space:pre-wrap;" id="mLokerReq"></div>
          </div>

          <div class="p-3 rounded-3 border text-muted small" style="background:#eff6ff; border-color:#bfdbfe !important;">
            <i class="bi bi-info-circle-fill me-1 text-primary"></i>
            Silakan <strong>masuk ke akun alumni</strong> Anda untuk mengunggah CV dan mengirimkan berkas lamaran secara langsung ke mitra almamater ini.
          </div>
        </div>
        <div class="modal-footer border-top bg-light py-2.5 px-3 px-md-4 justify-content-between">
          <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
          <a href="login.php" class="btn-solid-navy btn-sm px-3 shadow-sm">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Melamar
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ MODAL DETAIL BERITA ══ -->
  <div class="modal fade" id="modalBerita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
      <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
        <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
          <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2 text-dark" id="mBeritaTitle" style="font-size:16px;">
            <i class="bi bi-newspaper text-primary"></i> Berita Kampus
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-3 p-md-4">
          <div class="text-muted small mb-3 d-flex align-items-center gap-1.5" id="mBeritaDate"></div>
          <img id="mBeritaImg" src="" alt="Thumbnail" class="w-100 rounded-3 mb-3 shadow-sm" style="max-height:300px;object-fit:cover;display:none;">
          <div id="mBeritaBody" class="text-secondary" style="font-size:13.5px;line-height:1.7;white-space:pre-wrap;"></div>
        </div>
        <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end">
          <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Job detail modal handler
    const _modalLoker = new bootstrap.Modal(document.getElementById('modalLoker'));
    function openJobDetail(job) {
      document.getElementById('mLokerTitle').textContent = job.title || '';
      document.getElementById('mLokerCompany').textContent = job.company || '';
      document.getElementById('mLokerType').innerHTML = '<i class="bi bi-briefcase me-1 text-primary"></i>' + (job.type || 'Full Time');
      document.getElementById('mLokerLocation').innerHTML = '<i class="bi bi-geo-alt me-1 text-danger"></i>' + (job.location || 'Indonesia');
      document.getElementById('mLokerSalary').innerHTML = '<i class="bi bi-cash-stack me-1 text-success"></i>' + (job.salary || 'Kompetitif');
      document.getElementById('mLokerDesc').textContent = job.description || '-';

      // Company initial & logo
      const comp = (job.company || '').trim();
      const initial = comp.charAt(0).toUpperCase() || 'M';
      const initialEl = document.getElementById('mLokerInitial');
      const thumbEl = document.getElementById('mLokerThumb');
      if (job.thumbnail && job.thumbnail.trim()) {
        thumbEl.src = job.thumbnail;
        thumbEl.style.display = 'block';
        initialEl.style.display = 'none';
      } else {
        thumbEl.style.display = 'none';
        initialEl.textContent = initial;
        initialEl.style.display = 'inline';
      }

      // Deadline badge
      const dlBadge = document.getElementById('mLokerDeadline');
      if (job.deadline && job.deadline.trim()) {
        dlBadge.innerHTML = '<i class="bi bi-calendar-event me-1 text-warning"></i>Batas: ' + job.deadline;
        dlBadge.style.display = 'inline-block';
      } else {
        dlBadge.style.display = 'none';
      }

      const wrap = document.getElementById('mLokerReqWrap');
      const req = document.getElementById('mLokerReq');
      if (job.requirements && job.requirements.trim()) {
        req.textContent = job.requirements;
        wrap.style.display = 'block';
      } else {
        wrap.style.display = 'none';
      }
      _modalLoker.show();
    }

    // News detail modal handler
    const _modalBerita = new bootstrap.Modal(document.getElementById('modalBerita'));
    function openNewsDetail(news) {
      document.getElementById('mBeritaTitle').textContent = news.title || '';
      document.getElementById('mBeritaDate').textContent = news.created_at ? 'Dipublikasikan: ' + news.created_at : '';
      document.getElementById('mBeritaBody').textContent = news.content || news.description || '';
      
      const img = document.getElementById('mBeritaImg');
      if (news.image) {
        img.src = news.image;
        img.style.display = 'block';
      } else {
        img.style.display = 'none';
      }
      _modalBerita.show();
    }

    // Unregister legacy Service Worker to prevent caching errors
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.getRegistrations().then(function(registrations) {
          for (var reg of registrations) {
            reg.unregister();
          }
        }).catch(function(err) {});
      });
    }

    // ── Scroll Reveal (IntersectionObserver) ──────────────────
    (function () {
      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

      document.querySelectorAll('.reveal').forEach(function (el) {
        observer.observe(el);
      });
    })();

    // ── Navbar shadow on scroll ───────────────────────────────
    (function () {
      const navbar = document.querySelector('.main-navbar');
      if (!navbar) return;
      window.addEventListener('scroll', function () {
        if (window.scrollY > 8) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      }, { passive: true });
    })();

    // ── Smooth scroll for anchor links ────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const offset = 64; // tinggi navbar
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      });
    });
  </script>
</body>
</html>
