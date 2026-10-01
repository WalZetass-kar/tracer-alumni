<?php
/**
 * Admin Portal - Main Dashboard
 */

require_once 'check_auth.php';
require_once '../config/Database.php';
require_once '../models/UserModel.php';
require_once '../models/TracerModel.php';

use Models\UserModel;
use Models\TracerModel;

$userModel = new UserModel();
$tracerModel = new TracerModel();

$alumniCount   = $userModel->getAlumniCount();
$tracerProgress = $tracerModel->getCompletionPercentage();

$db = \Config\Database::getConnection();

// Recent registrations
$stmtRecent   = $db->query("SELECT `name`, `email`, `created_at` FROM `users` ORDER BY `created_at` DESC LIMIT 5");
$recentAlumni = $stmtRecent->fetchAll();

// Jobs & Applicants Count
$jobsCount = (int) $db->query("SELECT COUNT(*) FROM `jobs`")->fetchColumn();
$pelamarCount = 0;
try {
    $pelamarCount = (int) $db->query("SELECT COUNT(*) FROM `job_applications`")->fetchColumn();
} catch (\Throwable $e) {}

// Tracer breakdown
$stmtTracer     = $db->query("SELECT `status`, COUNT(*) as count FROM `tracer_study` GROUP BY `status`");
$tracerBreakdown = $stmtTracer->fetchAll();
$tracerStats = ['bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0];
foreach ($tracerBreakdown as $item) {
    $tracerStats[$item['status']] = (int) $item['count'];
}

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<!-- ══ Dashboard Content ══ -->

<!-- Welcome Banner -->
<div class="rounded-4 p-4 mb-4 text-white d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #0f2460, #1e3a8a);">
  <div>
    <h4 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?> <i class="bi bi-person-check ms-1"></i></h4>
    <p class="mb-0 opacity-75">Panel Administrasi Alumni <?= htmlspecialchars(getSetting('campus_name', 'LP3I Pekanbaru')) ?></p>
  </div>
  <i class="bi bi-shield-lock-fill opacity-25 d-none d-sm-block" style="font-size: 48px;"></i>
</div>

<!-- ══ Stat Cards (2x2 on mobile, 4 in a row on desktop) ══ -->
<div class="row g-2 g-md-3 mb-4">
  <!-- Alumni -->
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="rounded-3 p-2" style="background:#eff6ff;">
          <i class="bi bi-people-fill fs-5 fs-md-4" style="color:#1e3a8a;"></i>
        </div>
        <span class="badge text-uppercase" style="background:#eff6ff;color:#1e3a8a;font-size:10px;">Total</span>
      </div>
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#1e3a8a;"><?= number_format($alumniCount) ?></div>
      <div class="text-muted small" style="font-size:11px;">Total Alumni</div>
      <div style="font-size:10px;color:#16a34a;" class="mt-1">Terdaftar di sistem</div>
    </div>
  </div>

  <!-- Tracer -->
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="rounded-3 p-2" style="background:#fef3c7;">
          <i class="bi bi-file-earmark-bar-graph-fill fs-5 fs-md-4" style="color:#d97706;"></i>
        </div>
        <span class="badge text-uppercase" style="background:#fef3c7;color:#d97706;font-size:10px;">Progress</span>
      </div>
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#1e3a8a;"><?= $tracerProgress ?>%</div>
      <div class="text-muted small" style="font-size:11px;">Tracer Study</div>
      <div class="mt-2">
        <div class="progress" style="height:5px;">
          <div class="progress-bar" style="width:<?= $tracerProgress ?>%;background:#d97706;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Lowongan -->
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="rounded-3 p-2" style="background:#eff6ff;">
          <i class="bi bi-briefcase-fill fs-5 fs-md-4" style="color:#2563eb;"></i>
        </div>
        <span class="badge text-uppercase" style="background:#eff6ff;color:#2563eb;font-size:10px;">Loker</span>
      </div>
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#1e3a8a;"><?= number_format($jobsCount) ?></div>
      <div class="text-muted small" style="font-size:11px;">Lowongan Aktif</div>
      <div style="font-size:10px;color:#2563eb;" class="mt-1">Peluang karir</div>
    </div>
  </div>

  <!-- Pelamar -->
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="rounded-3 p-2" style="background:#f0fdf4;">
          <i class="bi bi-file-earmark-person-fill fs-5 fs-md-4" style="color:#16a34a;"></i>
        </div>
        <span class="badge text-uppercase" style="background:#f0fdf4;color:#16a34a;font-size:10px;">Berkas</span>
      </div>
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#1e3a8a;"><?= number_format($pelamarCount) ?></div>
      <div class="text-muted small" style="font-size:11px;">Lamaran Masuk</div>
      <div style="font-size:10px;color:#16a34a;" class="mt-1">Pelamar alumni</div>
    </div>
  </div>
</div>

<!-- ══ Middle Row: Recent Alumni + Tracer Breakdown ══ -->
<div class="row g-3 mb-4">
  <!-- Recent Registrations -->
  <div class="col-lg-7">
    <div class="admin-content-card p-3 p-md-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0" style="color:#1e3a8a;"><i class="bi bi-person-plus-fill me-2"></i>Pendaftaran Terbaru</h6>
        <a href="alumni.php" class="btn btn-sm btn-outline-primary" style="font-size:12px;">Lihat Semua</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="font-size:12px;">Nama</th>
              <th style="font-size:12px;">Email</th>
              <th style="font-size:12px;">Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentAlumni as $alumni): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width:32px;height:32px;background:#1e3a8a;font-size:13px;">
                    <?= strtoupper(substr($alumni['name'], 0, 1)) ?>
                  </div>
                  <span class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($alumni['name']) ?></span>
                </div>
              </td>
              <td class="text-muted" style="font-size:12px;"><?= htmlspecialchars($alumni['email']) ?></td>
              <td><span class="badge bg-light text-dark" style="font-size:11px;"><?= date('d/m/Y', strtotime($alumni['created_at'])) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Tracer Status Breakdown -->
  <div class="col-lg-5">
    <div class="admin-content-card p-3 p-md-4 h-100">
      <h6 class="fw-bold mb-4" style="color:#1e3a8a;"><i class="bi bi-pie-chart-fill me-2"></i>Status Alumni (Tracer)</h6>
      <?php
      $tracerItems = [
        ['label' => 'Bekerja',       'key' => 'bekerja',   'color' => '#1e3a8a', 'bg' => '#eff6ff'],
        ['label' => 'Kuliah Lanjut', 'key' => 'kuliah',    'color' => '#059669', 'bg' => '#d1fae5'],
        ['label' => 'Wirausaha',     'key' => 'wirausaha', 'color' => '#7c3aed', 'bg' => '#ede9fe'],
      ];
      foreach ($tracerItems as $item):
        $pct = $alumniCount > 0 ? round(($tracerStats[$item['key']] / $alumniCount) * 100) : 0;
      ?>
      <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="fw-medium" style="font-size:13px;"><?= $item['label'] ?></span>
          <div class="d-flex align-items-center gap-2">
            <span class="fw-bold" style="color:<?= $item['color'] ?>;font-size:13px;"><?= $tracerStats[$item['key']] ?></span>
            <span class="text-muted" style="font-size:11px;">(<?= $pct ?>%)</span>
          </div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $item['color'] ?>;"></div>
        </div>
      </div>
      <?php endforeach; ?>

      <hr class="my-3">
      <div class="d-flex align-items-center justify-content-between">
        <span class="text-muted small">Total Tracer Diisi</span>
        <span class="fw-bold" style="color:#1e3a8a;"><?= array_sum($tracerStats) ?> / <?= $alumniCount ?></span>
      </div>
    </div>
  </div>
</div>



<?php include 'includes/footer.php'; ?>
