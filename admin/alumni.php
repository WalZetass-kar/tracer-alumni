<?php
/**
 * Admin Portal - Data Alumni Management
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Handle Delete via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    verifyCsrfOrDie();
    $id = (int) ($_POST['id'] ?? 0);
    
    // Retrieve name for logging
    $stmtUser = $db->prepare("SELECT `name` FROM `users` WHERE `id` = :id LIMIT 1");
    $stmtUser->execute(['id' => $id]);
    $name = $stmtUser->fetchColumn() ?: 'Unknown';
    
    $stmt = $db->prepare("DELETE FROM `users` WHERE `id` = :id");
    $stmt->execute(['id' => $id]);
    
    // Audit Logging
    writeSystemLog("Delete Alumni", "Admin deleted alumni account: $name", $id);
    
    header("Location: alumni.php?msg=deleted");
    exit;
}

// Pagination and filtering
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$filterProgram = $_GET['program'] ?? '';
$filterAngkatan = $_GET['angkatan'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($filterProgram) {
    $where[] = "`program` = :program";
    $params['program'] = $filterProgram;
}

if ($filterAngkatan) {
    $where[] = "`angkatan` = :angkatan";
    $params['angkatan'] = $filterAngkatan;
}

if ($search) {
    $where[] = "(`name` LIKE :search OR `email` LIKE :search OR `username` LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

// Always exclude admin accounts
$where[] = "`role` = 'alumni'";

$whereClause = 'WHERE ' . implode(' AND ', $where);

// Count total
$stmtCount = $db->prepare("SELECT COUNT(*) FROM `users` $whereClause");
$stmtCount->execute($params);
$totalRecords = (int) $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $perPage);

// Fetch data
$params['limit'] = $perPage;
$params['offset'] = $offset;
$stmt = $db->prepare("SELECT * FROM `users` $whereClause ORDER BY `created_at` DESC LIMIT :limit OFFSET :offset");
foreach ($params as $key => $val) {
    $type = is_int($val) ? \PDO::PARAM_INT : \PDO::PARAM_STR;
    $stmt->bindValue(':' . $key, $val, $type);
}
$stmt->execute();
$alumni = $stmt->fetchAll();

// Get unique programs and angkatan for filters
$programs  = $db->query("SELECT DISTINCT `program` FROM `users` WHERE `role` = 'alumni' AND `program` IS NOT NULL ORDER BY `program`")->fetchAll(\PDO::FETCH_COLUMN);
$angkatans = $db->query("SELECT DISTINCT `angkatan` FROM `users` WHERE `role` = 'alumni' AND `angkatan` IS NOT NULL ORDER BY `angkatan` DESC")->fetchAll(\PDO::FETCH_COLUMN);

$pageTitle = 'Data Alumni';
include 'includes/header.php';
?>

<div class="p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <h3 class="fw-bold mb-0 text-admin-primary">Data Alumni</h3>
    <div class="d-flex gap-2">
      <button onclick="window.print()" class="btn btn-light d-flex align-items-center gap-2 border">
        <i class="bi bi-printer"></i> Print
      </button>
      <button onclick="exportExcel()" class="btn btn-success d-flex align-items-center gap-2">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
      </button>
    </div>
  </div>

  <?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <?php if ($_GET['msg'] === 'deleted'): ?>
      Data alumni berhasil dihapus.
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php endif; ?>

  <!-- Filters (Mobile Compact & Desktop Grid) -->
  <form method="GET" class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4" style="border-radius:16px;">
    <!-- Top Row: Always Visible (Search + Mobile Toggle + Submit) -->
    <div class="row g-2 align-items-center">
      <div class="col-12 col-md-4">
        <label class="form-label small fw-semibold text-muted d-none d-md-block">Cari Alumni</label>
        <div class="input-group">
          <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
          <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nama, email, username..." class="form-control border-start-0 ps-0">
          <?php if (!empty($search)): ?>
            <a href="alumni.php?<?= http_build_query(array_filter(['program' => $filterProgram, 'angkatan' => $filterAngkatan])) ?>" class="btn btn-outline-secondary" title="Hapus pencarian"><i class="bi bi-x"></i></a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Mobile Filter Toggle Button (Shown only on mobile) -->
      <div class="col-6 d-md-none">
        <button type="button" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-1" data-bs-toggle="collapse" data-bs-target="#adminAlumniFilterCollapse" aria-expanded="<?= ($filterProgram || $filterAngkatan) ? 'true' : 'false' ?>">
          <i class="bi bi-funnel"></i> Filter
          <?php if ($filterProgram || $filterAngkatan): ?>
            <span class="badge bg-primary text-white rounded-pill ms-1" style="font-size:10px;">
              <?= (!empty($filterProgram) ? 1 : 0) + (!empty($filterAngkatan) ? 1 : 0) ?>
            </span>
          <?php endif; ?>
        </button>
      </div>

      <div class="col-6 d-md-none">
        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-1">
          <i class="bi bi-search"></i> Cari
        </button>
      </div>

      <!-- Collapsible Container on Mobile, Normal Grid Columns on Desktop -->
      <div class="col-12 col-md-8">
        <div class="collapse d-md-block <?= ($filterProgram || $filterAngkatan) ? 'show' : '' ?>" id="adminAlumniFilterCollapse">
          <div class="row g-2 align-items-end pt-2 pt-md-0">
            <div class="col-12 col-md-5">
              <label class="form-label small fw-semibold text-muted">Program Studi</label>
              <select name="program" class="form-select">
                <option value="">Semua Program</option>
                <?php foreach ($programs as $prog): ?>
                <option value="<?= htmlspecialchars($prog) ?>" <?= $filterProgram === $prog ? 'selected' : '' ?>>
                  <?= htmlspecialchars($prog) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label small fw-semibold text-muted">Angkatan</label>
              <select name="angkatan" class="form-select">
                <option value="">Semua Angkatan</option>
                <?php foreach ($angkatans as $ang): ?>
                <option value="<?= $ang ?>" <?= $filterAngkatan == $ang ? 'selected' : '' ?>>
                  <?= $ang ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3 d-none d-md-block">
              <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-funnel"></i> Terapkan
              </button>
            </div>
            <!-- Mobile Action inside collapse -->
            <div class="col-12 d-md-none mt-2 d-flex gap-2">
              <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                <i class="bi bi-check-lg me-1"></i> Terapkan Filter
              </button>
              <?php if ($filterProgram || $filterAngkatan): ?>
                <a href="alumni.php?search=<?= urlencode($search) ?>" class="btn btn-outline-danger btn-sm">
                  Reset
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Filter Chips Indicator -->
    <?php if ($search || $filterProgram || $filterAngkatan): ?>
    <div class="d-flex align-items-center flex-wrap gap-2 mt-3 pt-2 border-top">
      <span class="text-muted small me-1" style="font-size:12px;"><i class="bi bi-funnel-fill text-primary"></i> Filter Aktif:</span>
      <?php if (!empty($search)): ?>
        <span class="filter-chip">
          Pencarian: "<?= htmlspecialchars($search) ?>"
          <a href="alumni.php?<?= http_build_query(array_filter(['program' => $filterProgram, 'angkatan' => $filterAngkatan])) ?>">&times;</a>
        </span>
      <?php endif; ?>
      <?php if (!empty($filterProgram)): ?>
        <span class="filter-chip">
          Program: <?= htmlspecialchars($filterProgram) ?>
          <a href="alumni.php?<?= http_build_query(array_filter(['search' => $search, 'angkatan' => $filterAngkatan])) ?>">&times;</a>
        </span>
      <?php endif; ?>
      <?php if (!empty($filterAngkatan)): ?>
        <span class="filter-chip">
          Angkatan: <?= htmlspecialchars($filterAngkatan) ?>
          <a href="alumni.php?<?= http_build_query(array_filter(['search' => $search, 'program' => $filterProgram])) ?>">&times;</a>
        </span>
      <?php endif; ?>
      <a href="alumni.php" class="btn btn-sm btn-link text-danger text-decoration-none py-0 px-1" style="font-size:12px;">Reset Semua</a>
    </div>
    <?php endif; ?>
  </form>

  <!-- Data Table -->
  <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-4">Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Program</th>
            <th>Angkatan</th>
            <th>Status</th>
            <th class="pe-4 text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($alumni)): ?>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              Tidak ada data alumni ditemukan.
            </td>
          </tr>
          <?php else: ?>
            <?php foreach ($alumni as $alum): ?>
            <tr>
              <td class="ps-4">
                <div class="d-flex align-items-center gap-3">
                  <?php if ($alum['avatar']): ?>
                  <img src="../<?= htmlspecialchars($alum['avatar']) ?>" alt="Avatar" class="rounded-circle object-fit-cover" style="width:40px;height:40px;">
                  <?php else: ?>
                  <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width:40px;height:40px;font-size:14px;">
                    <?= strtoupper(substr($alum['name'], 0, 1)) ?>
                  </div>
                  <?php endif; ?>
                  <div>
                    <p class="mb-0 fw-semibold" style="font-size:14px;color:#1e3a8a;"><?= htmlspecialchars($alum['name']) ?></p>
                  </div>
                </div>
              </td>
              <td style="font-size:13px;color:#4b5563;"><?= htmlspecialchars($alum['username']) ?></td>
              <td style="font-size:13px;color:#4b5563;"><?= htmlspecialchars($alum['email']) ?></td>
              <td style="font-size:13px;color:#4b5563;"><?= htmlspecialchars($alum['program'] ?? '-') ?></td>
              <td style="font-size:13px;color:#4b5563;"><?= htmlspecialchars($alum['angkatan'] ?? '-') ?></td>
              <td>
                <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3">
                  <?= htmlspecialchars($alum['status_alumni'] ?? 'N/A') ?>
                </span>
              </td>
              <td class="pe-4 text-end">
                <div class="d-inline-flex gap-2">
                  <?php 
                  $cleanPhone = preg_replace('/[^0-9]/', '', $alum['phone'] ?? '');
                  if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
                  if (!empty($cleanPhone)):
                    $waText = "Halo {$alum['name']}, almamater mengundang Anda untuk melengkapi kuesioner resmi Tracer Study di portal alumni. Terima kasih atas partisipasi Anda.";
                    $waLink = "https://api.whatsapp.com/send?phone={$cleanPhone}&text=" . urlencode($waText);
                  ?>
                  <a href="<?= $waLink ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Kirim Pengingat WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                  </a>
                  <?php endif; ?>
                  <button onclick="viewAlumni(<?= $alum['id'] ?>)" class="btn btn-outline-primary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Lihat Profil">
                    <i class="bi bi-eye"></i>
                  </button>
                  <button onclick="deleteAlumni(<?= $alum['id'] ?>, '<?= addslashes($alum['name']) ?>')" class="btn btn-outline-danger btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="px-4 py-3 border-t border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-2 bg-light">
      <p class="mb-0 text-muted small">
        Menampilkan <?= min($offset + 1, $totalRecords) ?> - <?= min($offset + $perPage, $totalRecords) ?> dari <?= $totalRecords ?> alumni
      </p>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&program=<?= urlencode($filterProgram) ?>&angkatan=<?= urlencode($filterAngkatan) ?>">Prev</a>
          </li>
          <?php endif; ?>
          
          <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&program=<?= urlencode($filterProgram) ?>&angkatan=<?= urlencode($filterAngkatan) ?>"><?= $i ?></a>
          </li>
          <?php endfor; ?>
          
          <?php if ($page < $totalPages): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&program=<?= urlencode($filterProgram) ?>&angkatan=<?= urlencode($filterAngkatan) ?>">Next</a>
          </li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- View Modal (Bootstrap Premium Alumni Detail Popup) -->
<div class="modal fade" id="view-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px; overflow:hidden;">
      <!-- Header Profile Banner -->
      <div id="view-modal-header" class="position-relative p-3 p-sm-4 border-bottom bg-white">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <div id="view-modal-profile-header">
          <div class="d-flex align-items-center gap-2 text-muted">
            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
            <span class="small">Memuat data alumni...</span>
          </div>
        </div>
      </div>

      <!-- Modal Body Content -->
      <div class="modal-body p-3 p-md-4 bg-light-subtle" id="view-content">
        <div class="text-center py-5 text-muted">
          <div class="spinner-border text-primary me-2" role="status"></div>
          <p class="mt-2 small">Memuat detail profil alumni...</p>
        </div>
      </div>

      <!-- Modal Footer Action -->
      <div class="modal-footer bg-white border-top py-3 px-3 px-md-4 d-flex justify-content-between flex-wrap gap-2">
        <div id="view-modal-quick-links" class="d-flex flex-wrap gap-2"></div>
        <div class="d-flex gap-2 ms-auto">
          <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">
            Tutup
          </button>
          <button type="button" class="btn btn-primary btn-sm px-3 d-flex align-items-center gap-1" onclick="openSetPassword()" style="border-radius:10px;">
            <i class="bi bi-key-fill"></i> Set Password
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Set Password Modal -->
<div class="modal fade" id="set-password-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <h5 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
          <i class="bi bi-key-fill text-primary"></i>
          <span>Set Password Alumni</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <p class="text-muted small mb-3">Masukkan password baru untuk akun alumni ini atau buat secara acak.</p>
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label small fw-semibold text-muted mb-0">Password Baru</label>
            <button type="button" onclick="generateRandomSetPassword()" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="font-size:11.5px;">
              <i class="bi bi-magic me-1"></i>Buat Password Acak
            </button>
          </div>
          <div class="input-group">
            <input type="text" id="set-pass-input" class="form-control font-monospace" placeholder="Masukkan password baru" minlength="6" style="border-radius:10px 0 0 10px;">
            <button type="button" class="btn btn-outline-secondary" onclick="copySetPassword()" title="Salin password" style="border-radius:0 10px 10px 0;">
              <i class="bi bi-clipboard" id="set-copy-icon"></i>
            </button>
          </div>
        </div>
        <div id="set-pass-error" class="alert alert-danger py-2 px-3 small d-none mb-0" style="border-radius:10px;"></div>
        <div id="set-pass-success" class="alert alert-success py-2 px-3 small d-none mb-0" style="border-radius:10px;"></div>
      </div>
      <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
        <button type="button" class="btn btn-primary btn-sm px-3 shadow-sm" id="set-pass-btn" onclick="submitSetPassword()" style="border-radius:10px; background:#0f2460; border-color:#0f2460;">
          <i class="bi bi-check2-circle me-1"></i>Simpan Password
        </button>
      </div>
    </div>
  </div>
</div>

<script>
let bsViewModal, bsSetPasswordModal;
let currentAlumId = null;
document.addEventListener('DOMContentLoaded', () => {
  bsViewModal = new bootstrap.Modal(document.getElementById('view-modal'));
  bsSetPasswordModal = new bootstrap.Modal(document.getElementById('set-password-modal'));
});

function viewAlumni(id) {
  currentAlumId = id;
  bsViewModal.show();
  
  const headerEl = document.getElementById('view-modal-profile-header');
  const contentEl = document.getElementById('view-content');
  const quickLinksEl = document.getElementById('view-modal-quick-links');

  headerEl.innerHTML = `
    <div class="d-flex align-items-center gap-2">
      <div class="spinner-border spinner-border-sm text-light" role="status"></div>
      <span class="small">Memuat data alumni...</span>
    </div>
  `;
  contentEl.innerHTML = `
    <div class="text-center py-5 text-muted">
      <div class="spinner-border text-primary me-2" role="status"></div>
      <p class="mt-2 small">Memuat detail profil alumni...</p>
    </div>
  `;
  if (quickLinksEl) quickLinksEl.innerHTML = '';

  fetch(`api/get_alumni.php?id=${id}`)
    .then(res => res.json())
    .then(data => {
      if (!data.success || !data.data) {
        headerEl.innerHTML = '<h5 class="fw-bold mb-0">Detail Alumni</h5>';
        contentEl.innerHTML = '<div class="alert alert-danger m-3">Gagal memuat data alumni. Silakan coba lagi.</div>';
        return;
      }

      const alum = data.data;
      const avatar = (alum.avatar && !alum.avatar.includes('pexels.com')) ? (alum.avatar.startsWith('http') ? alum.avatar : '../' + alum.avatar) : '../assets/default_avatar.svg';

      // Status pill styling
      const status = (alum.status_alumni || 'Belum Mengisi').toLowerCase();
      let statusBadge = '<span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1 rounded-pill"><i class="bi bi-question-circle me-1"></i> Belum Mengisi</span>';
      if (status.includes('kerja') || status === 'bekerja') {
        statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill"><i class="bi bi-briefcase-fill me-1"></i> Bekerja</span>';
      } else if (status.includes('kuliah')) {
        statusBadge = '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1 rounded-pill"><i class="bi bi-mortarboard-fill me-1"></i> Kuliah</span>';
      } else if (status.includes('wirausaha')) {
        statusBadge = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill"><i class="bi bi-shop me-1"></i> Wirausaha</span>';
      } else if (status.includes('mencari') || status.includes('belum')) {
        statusBadge = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill"><i class="bi bi-clock-history me-1"></i> Mencari Kerja</span>';
      }

      // Format clean dates
      const registeredDate = alum.created_at ? new Date(alum.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
      const birthDate = alum.tanggal_lahir ? new Date(alum.tanggal_lahir).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '';
      const birthInfo = (alum.tempat_lahir ? alum.tempat_lahir : '') + (alum.tempat_lahir && birthDate ? ', ' : '') + (birthDate || (alum.tempat_lahir ? '' : '-'));

      // Header Profile Content (Clean Institutional Design)
      headerEl.innerHTML = `
        <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 pe-0 pe-sm-4">
          <div class="position-relative flex-shrink-0">
            <img src="${avatar}" alt="Avatar" class="rounded-circle object-fit-cover shadow-sm" style="width:72px;height:72px;border:2px solid #e2e8f0;background:#fff;" onerror="this.src='../assets/default_avatar.svg'">
          </div>
          <div class="text-center text-sm-start flex-grow-1 min-w-0">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-1">
              <h5 class="fw-bold mb-0 text-dark text-break" style="color:#0f2460;">${alum.name}</h5>
              ${statusBadge}
            </div>
            <p class="mb-2 text-muted small text-break"><i class="bi bi-envelope me-1"></i>${alum.email}</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-1.5 gap-sm-2" style="font-size:12px;">
              <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 fw-normal"><i class="bi bi-mortarboard me-1 text-primary"></i>${alum.program || 'Alumni'}</span>
              <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 fw-normal"><i class="bi bi-calendar3 me-1 text-secondary"></i>Angkatan ${alum.angkatan || '-'}</span>
              <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 fw-normal"><i class="bi bi-award me-1 text-success"></i>Lulus ${alum.tahun_lulus || '-'}</span>
            </div>
          </div>
        </div>
      `;

      // Quick links in footer
      if (quickLinksEl) {
        let linksHtml = '';
        if (alum.phone) {
          const cleanPhone = alum.phone.replace(/[^0-9]/g, '');
          const waPhone = cleanPhone.startsWith('0') ? '62' + cleanPhone.slice(1) : cleanPhone;
          linksHtml += `
            <a href="https://wa.me/${waPhone}" target="_blank" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1.5" style="border-radius:10px;">
              <i class="bi bi-whatsapp"></i> <span>Chat WA</span>
            </a>
          `;
        }
        if (alum.email) {
          linksHtml += `
            <a href="mailto:${alum.email}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1.5" style="border-radius:10px;">
              <i class="bi bi-envelope"></i> <span>Kirim Email</span>
            </a>
          `;
        }
        quickLinksEl.innerHTML = linksHtml;
      }

      // Check Tracer study details
      let tracerSectionHtml = '';
      if (alum.tracer_status) {
        const tracerType = (alum.tracer_status || '').toLowerCase();
        let tracerDetailItems = '';
        if (tracerType === 'bekerja') {
          tracerDetailItems = `
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">PERUSAHAAN / INSTANSI</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-building me-1 text-primary"></i>${alum.perusahaan || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">POSISI / JABATAN</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-person-workspace me-1 text-primary"></i>${alum.posisi || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">RENTANG GAJI</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-cash-stack me-1 text-success"></i>${alum.gaji || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">MULAI BEKERJA</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-calendar-event me-1 text-primary"></i>${alum.mulai_kerja || '-'}</div>
              </div>
            </div>
          `;
        } else if (tracerType === 'kuliah') {
          tracerDetailItems = `
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">UNIVERSITAS / KAMPUS</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-mortarboard me-1 text-primary"></i>${alum.universitas || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">PROGRAM STUDI LANJUTAN</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-journal-text me-1 text-primary"></i>${alum.tracer_prodi || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">JENJANG</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-award me-1 text-primary"></i>${alum.jenjang || '-'}</div>
              </div>
            </div>
          `;
        } else if (tracerType === 'wirausaha') {
          tracerDetailItems = `
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">NAMA USAHA / BISNIS</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-shop me-1 text-primary"></i>${alum.nama_usaha || '-'}</div>
              </div>
            </div>
            <div class="col-12 col-sm-6">
              <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">BIDANG USAHA</div>
                <div class="fw-bold text-dark text-break"><i class="bi bi-tag me-1 text-primary"></i>${alum.bidang_usaha || '-'}</div>
              </div>
            </div>
          `;
        } else {
          tracerDetailItems = `
            <div class="col-12">
              <div class="p-3 rounded-3 bg-white border border-light-subtle text-muted small">
                <i class="bi bi-info-circle me-1 text-primary"></i> Alumni tercatat dengan status: <strong>${alum.tracer_status}</strong>.
              </div>
            </div>
          `;
        }

        tracerSectionHtml = `
          <div class="card border border-light-subtle shadow-sm mb-3" style="border-radius:14px; background:#fff;">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <h6 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
                  <i class="bi bi-briefcase-fill text-primary"></i> Karir &amp; Tracer Study
                </h6>
                <span class="badge bg-light text-primary border" style="font-size:11px;">Status: ${alum.tracer_status}</span>
              </div>
              <div class="row g-2 g-md-3">
                ${tracerDetailItems}
              </div>
            </div>
          </div>
        `;
      } else {
        tracerSectionHtml = `
          <div class="card border border-light-subtle shadow-sm mb-3" style="border-radius:14px; background:#fff;">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <h6 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
                  <i class="bi bi-briefcase-fill text-primary"></i> Karir &amp; Tracer Study
                </h6>
                <span class="badge bg-light text-muted border" style="font-size:11px;">Belum Mengisi</span>
              </div>
              <div class="p-3 text-muted text-center rounded-3 bg-light border border-light-subtle small">
                <i class="bi bi-info-circle me-1 text-primary"></i> Alumni belum melengkapi data kuesioner tracer study terbaru.
              </div>
            </div>
          </div>
        `;
      }

      // Check Social Media & Online Profile
      const hasSocial = alum.linkedin || alum.website || alum.instagram || alum.facebook;
      let socialSectionHtml = '';
      if (hasSocial) {
        let socialItems = '';
        if (alum.linkedin) {
          const lUrl = alum.linkedin.startsWith('http') ? alum.linkedin : 'https://' + alum.linkedin;
          socialItems += `
            <div class="col-12 col-sm-6">
              <a href="${lUrl}" target="_blank" class="p-3 rounded-3 bg-white border border-light-subtle d-flex align-items-center gap-3 text-decoration-none h-100 social-card-hover">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#eef2ff;">
                  <i class="bi bi-linkedin text-primary fs-5"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="text-muted small fw-semibold" style="font-size:11px;">LINKEDIN</div>
                  <div class="fw-semibold text-primary text-truncate">${alum.linkedin}</div>
                </div>
                <i class="bi bi-box-arrow-up-right text-muted small ms-auto"></i>
              </a>
            </div>
          `;
        }
        if (alum.instagram) {
          const igUser = alum.instagram.replace('@', '');
          const igUrl = alum.instagram.startsWith('http') ? alum.instagram : `https://instagram.com/${igUser}`;
          socialItems += `
            <div class="col-12 col-sm-6">
              <a href="${igUrl}" target="_blank" class="p-3 rounded-3 bg-white border border-light-subtle d-flex align-items-center gap-3 text-decoration-none h-100 social-card-hover">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fdf2f8;">
                  <i class="bi bi-instagram text-danger fs-5"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="text-muted small fw-semibold" style="font-size:11px;">INSTAGRAM</div>
                  <div class="fw-semibold text-danger text-truncate">${alum.instagram}</div>
                </div>
                <i class="bi bi-box-arrow-up-right text-muted small ms-auto"></i>
              </a>
            </div>
          `;
        }
        if (alum.facebook) {
          const fbUrl = alum.facebook.startsWith('http') ? alum.facebook : `https://facebook.com/${alum.facebook}`;
          socialItems += `
            <div class="col-12 col-sm-6">
              <a href="${fbUrl}" target="_blank" class="p-3 rounded-3 bg-white border border-light-subtle d-flex align-items-center gap-3 text-decoration-none h-100 social-card-hover">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#eff6ff;">
                  <i class="bi bi-facebook text-primary fs-5"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="text-muted small fw-semibold" style="font-size:11px;">FACEBOOK</div>
                  <div class="fw-semibold text-primary text-truncate">${alum.facebook}</div>
                </div>
                <i class="bi bi-box-arrow-up-right text-muted small ms-auto"></i>
              </a>
            </div>
          `;
        }
        if (alum.website) {
          const wUrl = alum.website.startsWith('http') ? alum.website : 'https://' + alum.website;
          socialItems += `
            <div class="col-12 col-sm-6">
              <a href="${wUrl}" target="_blank" class="p-3 rounded-3 bg-white border border-light-subtle d-flex align-items-center gap-3 text-decoration-none h-100 social-card-hover">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#f0fdf4;">
                  <i class="bi bi-globe2 text-success fs-5"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="text-muted small fw-semibold" style="font-size:11px;">WEBSITE / PORTOFOLIO</div>
                  <div class="fw-semibold text-success text-truncate">${alum.website}</div>
                </div>
                <i class="bi bi-box-arrow-up-right text-muted small ms-auto"></i>
              </a>
            </div>
          `;
        }

        socialSectionHtml = `
          <div class="card border border-light-subtle shadow-sm mb-3" style="border-radius:14px; background:#fff;">
            <div class="card-body p-3 p-md-4">
              <h6 class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2 border-bottom pb-2">
                <i class="bi bi-globe text-primary"></i> Profil Online &amp; Media Sosial
              </h6>
              <div class="row g-2 g-md-3">
                ${socialItems}
              </div>
            </div>
          </div>
        `;
      }

      // Main Content HTML with Clean Structured Cards
      contentEl.innerHTML = `
        <div class="d-flex flex-column gap-3">
          <!-- Card 1: Data Akademik -->
          <div class="card border border-light-subtle shadow-sm" style="border-radius:14px; background:#fff;">
            <div class="card-body p-3 p-md-4">
              <h6 class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2 border-bottom pb-2">
                <i class="bi bi-mortarboard-fill text-primary"></i> Data Akademik &amp; Pendidikan
              </h6>
              <div class="row g-2 g-md-3">
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">PROGRAM STUDI</div>
                    <div class="fw-bold text-dark text-break">${alum.program || '-'}</div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">ANGKATAN / TAHUN LULUS</div>
                    <div class="fw-bold text-dark text-break">${alum.angkatan ? 'Angkatan ' + alum.angkatan : '-'} &bull; Lulus ${alum.tahun_lulus || '-'}</div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">ASAL SEKOLAH</div>
                    <div class="fw-bold text-dark text-break">${alum.asal_sekolah || '-'}</div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">TEMPAT, TANGGAL LAHIR</div>
                    <div class="fw-bold text-dark text-break">${birthInfo}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 2: Tracer Study -->
          ${tracerSectionHtml}

          <!-- Card 3: Akun & Kontak -->
          <div class="card border border-light-subtle shadow-sm" style="border-radius:14px; background:#fff;">
            <div class="card-body p-3 p-md-4">
              <h6 class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2 border-bottom pb-2">
                <i class="bi bi-person-lines-fill text-primary"></i> Akun &amp; Informasi Kontak
              </h6>
              <div class="row g-2 g-md-3">
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">USERNAME</div>
                    <div class="fw-bold text-dark text-break"><i class="bi bi-person-badge me-1 text-primary"></i>${alum.username}</div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">EMAIL RESMI</div>
                    <div class="fw-bold text-dark text-break">
                      <a href="mailto:${alum.email}" class="text-decoration-none text-primary"><i class="bi bi-envelope me-1"></i>${alum.email}</a>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">NO. TELEPON / WA</div>
                    <div class="fw-bold text-dark text-break">
                      ${alum.phone ? `<span class="text-dark"><i class="bi bi-telephone me-1 text-success"></i>${alum.phone}</span>` : '-'}
                    </div>
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle h-100">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">TANGGAL BERGABUNG</div>
                    <div class="fw-bold text-dark text-break"><i class="bi bi-clock-history me-1 text-primary"></i>${registeredDate}</div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="p-3 rounded-3 bg-white border border-light-subtle">
                    <div class="text-muted small fw-semibold mb-1" style="font-size:11px;">ALAMAT LENGKAP</div>
                    <div class="text-dark text-break"><i class="bi bi-geo-alt-fill me-1 text-danger"></i>${alum.address || '-'}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 4: Media Sosial (if available) -->
          ${socialSectionHtml}
        </div>
      `;
    })
    .catch(err => {
      console.error(err);
      headerEl.innerHTML = '<h5 class="fw-bold mb-0">Detail Alumni</h5>';
      contentEl.innerHTML = '<div class="alert alert-danger m-3">Terjadi kesalahan saat memuat data alumni. Silakan refresh halaman.</div>';
    });
}


function generateRandomSetPassword() {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
  let pass = '';
  for (let i = 0; i < 10; i++) {
    pass += chars.charAt(Math.floor(Math.random() * chars.length));
  }
  document.getElementById('set-pass-input').value = pass;
  if (typeof showAppToast === 'function') {
    showAppToast('Password acak berhasil dibuat!', 'info');
  }
}

function copySetPassword() {
  const val = document.getElementById('set-pass-input').value;
  if (!val) {
    if (typeof showAppToast === 'function') {
      showAppToast('Silakan isi atau buat password terlebih dahulu.', 'warning');
    }
    return;
  }
  navigator.clipboard.writeText(val).then(() => {
    const icon = document.getElementById('set-copy-icon');
    if (icon) {
      icon.className = 'bi bi-check2 text-success';
      setTimeout(() => icon.className = 'bi bi-clipboard', 2000);
    }
    if (typeof showAppToast === 'function') {
      showAppToast('Password berhasil disalin ke clipboard!', 'success');
    }
  });
}

function openSetPassword() {
  document.getElementById('set-pass-input').value = '';
  document.getElementById('set-pass-error').classList.add('d-none');
  document.getElementById('set-pass-success').classList.add('d-none');
  document.getElementById('set-pass-btn').disabled = false;
  document.getElementById('set-pass-btn').innerHTML = '<i class="bi bi-save me-1"></i>Simpan Password';
  bsViewModal.hide();
  setTimeout(() => bsSetPasswordModal.show(), 300);
}

function submitSetPassword() {
  const newPass = document.getElementById('set-pass-input').value.trim();
  const errEl  = document.getElementById('set-pass-error');
  const sucEl  = document.getElementById('set-pass-success');
  const btn    = document.getElementById('set-pass-btn');

  errEl.classList.add('d-none');
  sucEl.classList.add('d-none');

  if (!newPass || newPass.length < 6) {
    errEl.textContent = 'Password minimal 6 karakter.';
    errEl.classList.remove('d-none');
    return;
  }

  btn.disabled = true;
  btn.innerHTML = 'Menyimpan...';

  const fd = new FormData();
  fd.append('id', currentAlumId);
  fd.append('new_password', newPass);
  fd.append('csrf_token', '<?= $_SESSION["csrf_token"] ?? generateCsrfToken() ?>');

  fetch('api/set_password.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Password';
      if (data.success) {
        sucEl.textContent = data.message;
        sucEl.classList.remove('d-none');
        setTimeout(() => { bsSetPasswordModal.hide(); location.reload(); }, 1500);
      } else {
        errEl.textContent = data.message;
        errEl.classList.remove('d-none');
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Password';
      errEl.textContent = 'Terjadi kesalahan jaringan.';
      errEl.classList.remove('d-none');
    });
}

function deleteAlumni(id, name) {
  appConfirm({
    title: 'Hapus Data Alumni',
    message: `Apakah Anda yakin ingin menghapus alumni "${name}"? Data ini tidak dapat dikembalikan.`,
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus Data',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (!confirmed) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'alumni.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'delete';
    form.appendChild(actionInput);
    
    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id';
    idInput.value = id;
    form.appendChild(idInput);
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>';
    form.appendChild(csrfInput);
    
    document.body.appendChild(form);
    form.submit();
  });
}

function exportExcel() {
  window.location.href = 'api/export_alumni.php';
}
</script>

<?php include 'includes/footer.php'; ?>
