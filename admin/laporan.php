<?php
/**
 * Admin Portal - Reports & Analytics
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Get statistics
$totalAlumni = $db->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
$totalNews = $db->query("SELECT COUNT(*) FROM `news`")->fetchColumn();
$totalJobs = $db->query("SELECT COUNT(*) FROM `jobs`")->fetchColumn();
$totalTracer = $db->query("SELECT COUNT(*) FROM `tracer_study`")->fetchColumn();

// Fetch filter options
$angkatanList = $db->query("SELECT DISTINCT `angkatan` FROM `users` WHERE `angkatan` IS NOT NULL ORDER BY `angkatan` DESC")->fetchAll(\PDO::FETCH_COLUMN);
$programList = $db->query("SELECT DISTINCT `program` FROM `users` WHERE `program` IS NOT NULL ORDER BY `program` ASC")->fetchAll(\PDO::FETCH_COLUMN);
$statusList = ['bekerja', 'kuliah', 'wirausaha'];

// Handle filters
$filterAngkatan = $_GET['angkatan'] ?? '';
$filterProgram = $_GET['program'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Build query for summary table
$query = "SELECT u.id, u.name, u.program, u.angkatan, t.status 
          FROM `users` u 
          LEFT JOIN `tracer_study` t ON u.id = t.user_id 
          WHERE 1=1";
$params = [];

if ($filterAngkatan) {
    $query .= " AND u.angkatan = ?";
    $params[] = $filterAngkatan;
}
if ($filterProgram) {
    $query .= " AND u.program = ?";
    $params[] = $filterProgram;
}
if ($filterStatus) {
    if ($filterStatus === 'belum_isi') {
        $query .= " AND t.status IS NULL";
    } else {
        $query .= " AND t.status = ?";
        $params[] = $filterStatus;
    }
}

$query .= " ORDER BY u.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$filteredAlumni = $stmt->fetchAll();

$pageTitle = 'Laporan';
include 'includes/header.php';
?>

<div class="p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">Laporan &amp; Analytics</h3>
      <p class="text-muted small mb-0">Statistik penyerapan lulusan, demografi alumni, dan pelaporan IKU-1 Kemendikbudristek.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <a href="api/export_tracer_iku1.php?angkatan=<?= urlencode($filterAngkatan) ?>&program=<?= urlencode($filterProgram) ?>&status=<?= urlencode($filterStatus) ?>" class="btn btn-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 shadow-sm" style="background:#0f2460; border-color:#0f2460;">
        <i class="bi bi-file-earmark-spreadsheet-fill text-warning"></i>
        <span>Ekspor Format IKU-1 Dikti</span>
      </a>
      <a href="api/export_alumni.php?angkatan=<?= urlencode($filterAngkatan) ?>&program=<?= urlencode($filterProgram) ?>&status=<?= urlencode($filterStatus) ?>" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1.5 px-3 py-2">
        <i class="bi bi-download"></i> Ekspor CSV Alumni
      </a>
    </div>
  </div>

  <!-- Summary Cards (2x2 on mobile, 4 columns on desktop) -->
  <div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card text-white p-3 p-md-4 h-100 border-0 shadow-sm" style="border-radius:16px; background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
        <i class="bi bi-people-fill fs-4 fs-md-3 mb-1 opacity-75"></i>
        <p class="mb-1 small opacity-90" style="font-size:11px;">Total Alumni</p>
        <p class="fs-4 fs-md-2 fw-bold mb-0"><?= number_format($totalAlumni) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card text-white p-3 p-md-4 h-100 border-0 shadow-sm" style="border-radius:16px; background: linear-gradient(135deg, #10b981, #047857);">
        <i class="bi bi-newspaper fs-4 fs-md-3 mb-1 opacity-75"></i>
        <p class="mb-1 small opacity-90" style="font-size:11px;">Total Berita</p>
        <p class="fs-4 fs-md-2 fw-bold mb-0"><?= number_format($totalNews) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card text-white p-3 p-md-4 h-100 border-0 shadow-sm" style="border-radius:16px; background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
        <i class="bi bi-briefcase-fill fs-4 fs-md-3 mb-1 opacity-75"></i>
        <p class="mb-1 small opacity-90" style="font-size:11px;">Total Lowongan</p>
        <p class="fs-4 fs-md-2 fw-bold mb-0"><?= number_format($totalJobs) ?></p>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card text-white p-3 p-md-4 h-100 border-0 shadow-sm" style="border-radius:16px; background: linear-gradient(135deg, #f59e0b, #b45309);">
        <i class="bi bi-file-earmark-check-fill fs-4 fs-md-3 mb-1 opacity-75"></i>
        <p class="mb-1 small opacity-90" style="font-size:11px;">Tracer Selesai</p>
        <p class="fs-4 fs-md-2 fw-bold mb-0"><?= number_format($totalTracer) ?></p>
      </div>
    </div>
  </div>

  <!-- Filter Panel (Mobile Collapsible & Desktop Row) -->
  <div class="card border border-light-subtle shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-3 p-md-4">
      <!-- Mobile Bar: Toggle Filter + Direct Export -->
      <div class="d-flex d-md-none justify-content-between align-items-center gap-2 mb-2">
        <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1 d-flex align-items-center justify-content-center gap-1" data-bs-toggle="collapse" data-bs-target="#laporanFilterCollapse" aria-expanded="<?= ($filterAngkatan || $filterProgram || $filterStatus) ? 'true' : 'false' ?>">
          <i class="bi bi-funnel"></i> Filter Laporan
          <?php if ($filterAngkatan || $filterProgram || $filterStatus): ?>
            <span class="badge bg-primary text-white rounded-pill ms-1" style="font-size:10px;">
              <?= (!empty($filterAngkatan) ? 1 : 0) + (!empty($filterProgram) ? 1 : 0) + (!empty($filterStatus) ? 1 : 0) ?>
            </span>
          <?php endif; ?>
        </button>
        <a href="api/export_alumni.php?angkatan=<?= urlencode($filterAngkatan) ?>&program=<?= urlencode($filterProgram) ?>&status=<?= urlencode($filterStatus) ?>" class="btn btn-success btn-sm d-flex align-items-center gap-1">
          <i class="bi bi-file-earmark-spreadsheet"></i> Export
        </a>
      </div>

      <form method="GET" action="laporan.php">
        <div class="collapse d-md-block <?= ($filterAngkatan || $filterProgram || $filterStatus) ? 'show' : '' ?>" id="laporanFilterCollapse">
          <div class="row g-3 align-items-end pt-2 pt-md-0">
            <div class="col-12 col-md-3">
              <label for="angkatan" class="form-label small fw-semibold text-muted">Angkatan</label>
              <select name="angkatan" id="angkatan" class="form-select">
                <option value="">Semua Angkatan</option>
                <?php foreach ($angkatanList as $angkatan): ?>
                  <option value="<?= htmlspecialchars($angkatan) ?>" <?= $filterAngkatan === (string)$angkatan ? 'selected' : '' ?>><?= htmlspecialchars($angkatan) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label for="program" class="form-label small fw-semibold text-muted">Program Studi</label>
              <select name="program" id="program" class="form-select">
                <option value="">Semua Program</option>
                <?php foreach ($programList as $program): ?>
                  <option value="<?= htmlspecialchars($program) ?>" <?= $filterProgram === $program ? 'selected' : '' ?>><?= htmlspecialchars($program) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label for="status" class="form-label small fw-semibold text-muted">Status Tracer</label>
              <select name="status" id="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach ($statusList as $status): ?>
                  <option value="<?= $status ?>" <?= $filterStatus === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Terapkan</button>
              <a href="api/export_alumni.php?angkatan=<?= urlencode($filterAngkatan) ?>&program=<?= urlencode($filterProgram) ?>&status=<?= urlencode($filterStatus) ?>" class="btn btn-success w-100 d-none d-md-flex align-items-center justify-content-center gap-1"><i class="bi bi-file-earmark-spreadsheet"></i> Export</a>
            </div>
          </div>
        </div>
      </form>

      <!-- Active Filter Chips -->
      <?php if ($filterAngkatan || $filterProgram || $filterStatus): ?>
      <div class="d-flex align-items-center flex-wrap gap-2 mt-3 pt-2 border-top">
        <span class="text-muted small me-1" style="font-size:12px;"><i class="bi bi-funnel-fill text-primary"></i> Filter Aktif:</span>
        <?php if (!empty($filterAngkatan)): ?>
          <span class="filter-chip">
            Angkatan: <?= htmlspecialchars($filterAngkatan) ?>
            <a href="laporan.php?<?= http_build_query(array_filter(['program' => $filterProgram, 'status' => $filterStatus])) ?>">&times;</a>
          </span>
        <?php endif; ?>
        <?php if (!empty($filterProgram)): ?>
          <span class="filter-chip">
            Program: <?= htmlspecialchars($filterProgram) ?>
            <a href="laporan.php?<?= http_build_query(array_filter(['angkatan' => $filterAngkatan, 'status' => $filterStatus])) ?>">&times;</a>
          </span>
        <?php endif; ?>
        <?php if (!empty($filterStatus)): ?>
          <span class="filter-chip">
            Status: <?= ucfirst(htmlspecialchars($filterStatus)) ?>
            <a href="laporan.php?<?= http_build_query(array_filter(['angkatan' => $filterAngkatan, 'program' => $filterProgram])) ?>">&times;</a>
          </span>
        <?php endif; ?>
        <a href="laporan.php" class="btn btn-sm btn-link text-danger text-decoration-none py-0 px-1" style="font-size:12px;">Reset Filter</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Data Table -->
  <div class="card border border-light-subtle shadow-sm" style="border-radius:16px;">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Nama</th>
              <th>Program</th>
              <th>Angkatan</th>
              <th>Status Tracer</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($filteredAlumni) > 0): ?>
              <?php foreach ($filteredAlumni as $alum): ?>
                <tr>
                  <td class="ps-4 fw-medium"><?= htmlspecialchars($alum['name']) ?></td>
                  <td><?= htmlspecialchars($alum['program'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($alum['angkatan'] ?? '-') ?></td>
                  <td>
                    <?php if ($alum['status']): ?>
                      <span class="badge bg-info text-dark"><?= ucfirst(htmlspecialchars($alum['status'])) ?></span>
                    <?php else: ?>
                      <span class="badge bg-secondary">Belum Mengisi</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center py-4 text-muted">Tidak ada data alumni yang sesuai filter.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
