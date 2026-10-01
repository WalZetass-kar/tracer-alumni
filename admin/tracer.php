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
$stmtAll = $db->query("SELECT t.*, u.name, u.email, u.phone, u.program, u.angkatan FROM `tracer_study` t 
                       JOIN `users` u ON t.user_id = u.id 
                       ORDER BY t.updated_at DESC");
$allTracer = $stmtAll->fetchAll();

$pageTitle = 'Tracer Study';
include 'includes/header.php';
?>

<div class="p-3 p-md-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">Tracer Study Analytics</h3>
      <p class="text-muted small mb-0">Pemantauan data survei IKU-1 Kemendikbudristek dan penelusuran lulusan.</p>
    </div>
    <a href="api/export_tracer_iku1.php" class="btn btn-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 shadow-sm" style="background:#0f2460; border-color:#0f2460;">
      <i class="bi bi-file-earmark-spreadsheet-fill text-warning"></i>
      <span>Ekspor Format IKU-1 Dikti</span>
    </a>
  </div>

  <!-- Statistics Cards -->
  <div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Total Alumni</span>
          <i class="bi bi-people text-primary fs-5"></i>
        </div>
        <p class="fs-3 fs-md-2 fw-bold text-admin-primary mb-0"><?= number_format($totalUsers) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Tracer Selesai</span>
          <i class="bi bi-check-circle text-success fs-5"></i>
        </div>
        <p class="fs-3 fs-md-2 fw-bold text-success mb-0"><?= number_format($totalTracer) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Belum Mengisi</span>
          <i class="bi bi-exclamation-circle text-warning fs-5"></i>
        </div>
        <p class="fs-3 fs-md-2 fw-bold text-warning mb-0"><?= number_format($totalUsers - $totalTracer) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card admin-stat-card p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-muted small">Completion Rate</span>
          <i class="bi bi-percent text-purple fs-5"></i>
        </div>
        <p class="fs-3 fs-md-2 fw-bold text-purple mb-0"><?= $completionPercentage ?>%</p>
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
            <th>Updated</th>
            <th class="pe-4 text-end">Aksi / Follow Up</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allTracer)): ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">Belum ada alumni yang mengisi tracer study.</td>
          </tr>
          <?php else: ?>
            <?php foreach ($allTracer as $tracer): 
              $cleanPhone = preg_replace('/[^0-9]/', '', $tracer['phone'] ?? '');
              if (str_starts_with($cleanPhone, '0')) {
                  $cleanPhone = '62' . substr($cleanPhone, 1);
              } elseif (!str_starts_with($cleanPhone, '62') && !empty($cleanPhone)) {
                  $cleanPhone = '62' . $cleanPhone;
              }
              $pesanWa = "Halo " . $tracer['name'] . ", salam dari Tim Alumni Tracer Study Institut Pariwisata & Bisnis Internasional. Terima kasih telah mengisi tracer study status (" . ucfirst($tracer['status']) . "). Kami ingin konfirmasi validasi data IKU Dikti Anda.";
              $waUrl = !empty($cleanPhone) ? "https://api.whatsapp.com/send?phone={$cleanPhone}&text=" . urlencode($pesanWa) : '';
            ?>
            <tr>
              <td class="ps-4">
                <div class="fw-semibold" style="color:#1e3a8a; font-size:14px;"><?= htmlspecialchars($tracer['name']) ?></div>
                <div class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['email']) ?></div>
                <?php if (!empty($tracer['phone'])): ?>
                  <div class="text-muted small" style="font-size:11px;"><i class="bi bi-telephone"></i> <?= htmlspecialchars($tracer['phone']) ?></div>
                <?php endif; ?>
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
                  <?php if(!empty($tracer['alamat_pekerjaan'])): ?>
                  <div class="text-muted small mt-1" style="font-size:11px; line-height:1.2;">
                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($tracer['alamat_pekerjaan']) ?>
                  </div>
                  <?php endif; ?>
                <?php elseif ($tracer['status'] === 'kuliah'): ?>
                  <strong><?= htmlspecialchars($tracer['universitas']) ?></strong><br>
                  <span class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['program_studi']) ?></span>
                <?php elseif ($tracer['status'] === 'wirausaha'): ?>
                  <strong><?= htmlspecialchars($tracer['nama_usaha']) ?></strong><br>
                  <span class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tracer['bidang_usaha']) ?></span>
                  <?php if(!empty($tracer['alamat_usaha'])): ?>
                  <div class="text-muted small mt-1" style="font-size:11px; line-height:1.2;">
                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($tracer['alamat_usaha']) ?>
                  </div>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
              <td class="text-muted small" style="font-size:12px;">
                <?= date('d M Y', strtotime($tracer['updated_at'])) ?>
              </td>
              <td class="pe-4 text-end">
                <?php if (!empty($waUrl)): ?>
                  <a href="<?= $waUrl ?>" target="_blank" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 py-1 px-2 shadow-sm" style="font-size:12px; border-radius:8px;" title="Follow up via WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                    <span>WA Follow Up</span>
                  </a>
                <?php else: ?>
                  <span class="text-muted small" style="font-size:11px;">-</span>
                <?php endif; ?>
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
