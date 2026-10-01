<?php
/**
 * Admin Portal - Tracer Study Analytics
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Get total users and tracer completions
$stmtUsers = $db->query("SELECT COUNT(*) FROM `users`");
$totalUsers = (int) $stmtUsers->fetchColumn();

$stmtTracer = $db->query("SELECT COUNT(*) FROM `tracer_study`");
$totalTracer = (int) $stmtTracer->fetchColumn();

$completionPercentage = $totalUsers > 0 ? round(($totalTracer / $totalUsers) * 100) : 0;

// Get tracer breakdown by status
$stmtBreakdown = $db->query("SELECT `status`, COUNT(*) as count FROM `tracer_study` GROUP BY `status`");
$breakdown = $stmtBreakdown->fetchAll();

$tracerStats = ['bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0];
foreach ($breakdown as $item) {
    $tracerStats[$item['status']] = (int) $item['count'];
}

// Get all tracer study data with user info
$stmtAll = $db->query("SELECT t.*, u.name, u.email, u.program, u.angkatan FROM `tracer_study` t 
                       JOIN `users` u ON t.user_id = u.id 
                       ORDER BY t.updated_at DESC");
$allTracer = $stmtAll->fetchAll();

$pageTitle = 'Tracer Study';
include 'includes/header.php';
?>

<div class="p-4">
  <h3 class="fw-bold mb-4 text-admin-primary">Tracer Study Analytics</h3>

  <!-- Statistics Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Total Alumni</span>
          <i class="bi bi-people text-primary fs-5"></i>
        </div>
        <p class="fs-2 fw-bold text-admin-primary mb-0"><?= number_format($totalUsers) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Tracer Completed</span>
          <i class="bi bi-check-circle text-success fs-5"></i>
        </div>
        <p class="fs-2 fw-bold text-success mb-0"><?= number_format($totalTracer) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Belum Mengisi</span>
          <i class="bi bi-exclamation-circle text-warning fs-5"></i>
        </div>
        <p class="fs-2 fw-bold text-warning mb-0"><?= number_format($totalUsers - $totalTracer) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Completion Rate</span>
          <i class="bi bi-percent text-purple fs-5"></i>
        </div>
        <p class="fs-2 fw-bold text-purple mb-0"><?= $completionPercentage ?>%</p>
      </div>
    </div>
  </div>

  <!-- Breakdown Stats (full width, no chart) -->
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card border border-light-subtle shadow-sm p-4" style="border-radius:16px;">
        <h5 class="fw-bold mb-4 text-admin-primary">Distribusi Status Alumni</h5>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-semibold text-secondary small d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill text-primary" style="font-size: 8px;"></i> Bekerja
              </span>
              <span class="fw-bold small text-primary"><?= $tracerStats['bekerja'] ?> alumni</span>
            </div>
            <div class="progress" style="height: 10px;">
              <div class="progress-bar" role="progressbar" style="width: <?= $totalTracer > 0 ? round(($tracerStats['bekerja'] / $totalTracer) * 100) : 0 ?>%"></div>
            </div>
            <div class="text-muted small mt-1"><?= $totalTracer > 0 ? round(($tracerStats['bekerja'] / $totalTracer) * 100) : 0 ?>%</div>
          </div>
          <div class="col-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-semibold text-secondary small d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill text-success" style="font-size: 8px;"></i> Kuliah Lanjut
              </span>
              <span class="fw-bold small text-success"><?= $tracerStats['kuliah'] ?> alumni</span>
            </div>
            <div class="progress" style="height: 10px;">
              <div class="progress-bar bg-success" role="progressbar" style="width: <?= $totalTracer > 0 ? round(($tracerStats['kuliah'] / $totalTracer) * 100) : 0 ?>%"></div>
            </div>
            <div class="text-muted small mt-1"><?= $totalTracer > 0 ? round(($tracerStats['kuliah'] / $totalTracer) * 100) : 0 ?>%</div>
          </div>
          <div class="col-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-semibold text-secondary small d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill" style="font-size: 8px; color:#7c3aed;"></i> Wirausaha
              </span>
              <span class="fw-bold small" style="color:#7c3aed;"><?= $tracerStats['wirausaha'] ?> alumni</span>
            </div>
            <div class="progress" style="height: 10px;">
              <div class="progress-bar" role="progressbar" style="background:#7c3aed; width: <?= $totalTracer > 0 ? round(($tracerStats['wirausaha'] / $totalTracer) * 100) : 0 ?>%"></div>
            </div>
            <div class="text-muted small mt-1"><?= $totalTracer > 0 ? round(($tracerStats['wirausaha'] / $totalTracer) * 100) : 0 ?>%</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tracer Data Table -->
  <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
    <div class="card-header border-0 bg-transparent py-3">
      <h5 class="fw-bold mb-0 text-admin-primary">Data Tracer Study</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-4">Nama</th>
            <th>Program</th>
            <th>Status</th>
            <th>Detail</th>
            <th class="pe-4">Updated</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allTracer)): ?>
          <tr>
            <td colspan="5" class="text-center py-5 text-muted">Belum ada alumni yang mengisi tracer study.</td>
          </tr>
          <?php else: ?>
            <?php foreach ($allTracer as $tracer): ?>
            <tr>
              <td class="ps-4">
                <div class="fw-semibold" style="color:#1e3a8a; font-size:14px;"><?= htmlspecialchars($tracer['name']) ?></div>
                <div class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['email']) ?></div>
              </td>
              <td style="font-size:13px; color:#4b5563;">
                <?= htmlspecialchars($tracer['program']) ?><br>
                <span class="text-muted small" style="font-size:11px;">Angkatan <?= htmlspecialchars($tracer['angkatan']) ?></span>
              </td>
              <td>
                <?php
                $statusColor = 'bg-blue-100 text-blue-800';
                $statusLabel = ucfirst($tracer['status']);
                if ($tracer['status'] === 'kuliah') {
                    $statusColor = 'bg-success-subtle text-success-emphasis';
                    $statusLabel = 'Kuliah Lanjut';
                } elseif ($tracer['status'] === 'wirausaha') {
                    $statusColor = 'bg-purple-subtle text-purple-emphasis';
                }
                ?>
                <span class="badge <?= $statusColor ?> rounded-pill px-3">
                  <?= $statusLabel ?>
                </span>
              </td>
              <td style="font-size:13px; color:#4b5563;">
                <?php if ($tracer['status'] === 'bekerja'): ?>
                  <strong><?= htmlspecialchars($tracer['perusahaan']) ?></strong><br>
                  <span class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['posisi']) ?></span>
                <?php elseif ($tracer['status'] === 'kuliah'): ?>
                  <strong><?= htmlspecialchars($tracer['universitas']) ?></strong><br>
                  <span class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['program_studi']) ?></span>
                <?php elseif ($tracer['status'] === 'wirausaha'): ?>
                  <strong><?= htmlspecialchars($tracer['nama_usaha']) ?></strong><br>
                  <span class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['bidang_usaha']) ?></span>
                <?php endif; ?>
              </td>
              <td class="pe-4 text-muted small" style="font-size:12px;">
                <?= date('d M Y', strtotime($tracer['updated_at'])) ?>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
