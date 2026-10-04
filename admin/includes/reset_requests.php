<?php
/**
 * Admin Portal - Kelola Permintaan Reset Password Alumni
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Ambil semua request dengan data user
$stmt = $db->query("
    SELECT r.id, r.email, r.status, r.token, r.requested_at, r.resolved_at,
           u.name, u.username, u.id AS user_id
    FROM `password_reset_requests` r
    JOIN `users` u ON r.user_id = u.id
    ORDER BY
        FIELD(r.status, 'pending', 'approved', 'rejected', 'used'),
        r.requested_at DESC
");
$allRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pendingCount = count(array_filter($allRequests, fn($r) => $r['status'] === 'pending'));

$pageTitle = 'Reset Password';
include 'includes/header.php';
?>

<div class="p-4">
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">
        <i class="bi bi-shield-lock-fill me-2"></i>Permintaan Reset Password
      </h3>
      <p class="text-muted small mb-0">Kelola permintaan reset password dari alumni</p>
    </div>
    <?php if ($pendingCount > 0): ?>
    <span class="badge fs-6 px-3 py-2" style="background:#fef3c7;color:#d97706;border-radius:12px;">
      <i class="bi bi-clock-fill me-1"></i><?= $pendingCount ?> Menunggu Persetujuan
    </span>
    <?php endif; ?>
  </div>

  <!-- Alert -->
  <div id="page-alert" class="alert d-none mb-4" role="alert" style="border-radius:12px;"></div>

  <!-- Table Card -->
  <div class="admin-content-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-4" style="width:40px;">#</th>
            <th>Alumni</th>
            <th>Email</th>
            <th>Waktu Request</th>
            <th>Status</th>
            <th class="text-end pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allRequests)): ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>
              Belum ada permintaan reset password.
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($allRequests as $i => $req): ?>
          <tr id="row-<?= $req['id'] ?>">
            <td class="ps-4 text-muted"><?= $i + 1 ?></td>
            <td>
              <div class="fw-semibold" style="color:#1e3a8a;"><?= htmlspecialchars($req['name']) ?></div>
              <div class="text-muted" style="font-size:12px;">@<?= htmlspecialchars($req['username']) ?></div>
            </td>
            <td>
              <span class="text-muted" style="font-size:13px;"><?= htmlspecialchars($req['email']) ?></span>
            </td>
            <td>
              <span class="text-muted small"><?= date('d M Y, H:i', strtotime($req['requested_at'])) ?></span>
            </td>
            <td>
              <?php
                $statusMap = [
                  'pending'  => ['bg' => '#fef3c7', 'color' => '#d97706', 'icon' => 'bi-clock-fill',         'label' => 'Menunggu'],
                  'approved' => ['bg' => '#dcfce7', 'color' => '#16a34a', 'icon' => 'bi-check-circle-fill',  'label' => 'Disetujui'],
                  'rejected' => ['bg' => '#fee2e2', 'color' => '#dc2626', 'icon' => 'bi-x-circle-fill',      'label' => 'Ditolak'],
                  'used'     => ['bg' => '#ede9fe', 'color' => '#7c3aed', 'icon' => 'bi-patch-check-fill',   'label' => 'Selesai'],
                ];
                $s = $statusMap[$req['status']] ?? $statusMap['pending'];
              ?>
              <span class="badge rounded-pill px-3 py-2" style="background:<?= $s['bg'] ?>;color:<?= $s['color'] ?>;font-size:12px;">
                <i class="bi <?= $s['icon'] ?> me-1"></i><?= $s['label'] ?>
              </span>
            </td>
            <td class="text-end pe-4">
              <?php if ($req['status'] === 'pending'): ?>
              <div class="d-flex gap-2 justify-content-end">
                <button onclick="handleRequest(<?= $req['id'] ?>, 'approve')"
                  class="btn btn-success btn-sm d-flex align-items-center gap-1" style="border-radius:8px;">
                  <i class="bi bi-check-lg"></i> Setujui
                </button>
                <button onclick="handleRequest(<?= $req['id'] ?>, 'reject')"
                  class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" style="border-radius:8px;">
                  <i class="bi bi-x-lg"></i> Tolak
                </button>
              </div>
              <?php elseif ($req['status'] === 'approved'): ?>
              <button onclick="showResetLink('<?= htmlspecialchars($req['token']) ?>')"
                class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 ms-auto" style="border-radius:8px;">
                <i class="bi bi-link-45deg"></i> Lihat Link
              </button>
              <?php else: ?>
              <span class="text-muted small">
                <?= $req['resolved_at'] ? date('d M Y', strtotime($req['resolved_at'])) : '-' ?>
              </span>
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

<!-- Reset Link Modal -->
<div class="modal fade" id="link-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <h5 class="modal-title fw-bold text-admin-primary mb-0 d-flex align-items-center gap-2" style="font-size:16px;">
          <i class="bi bi-link-45deg text-primary"></i> Link Reset Password
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <p class="text-muted small mb-3">
          Salin link di bawah dan kirimkan kepada alumni melalui WhatsApp, email, atau media lain.
        </p>
        <div class="d-flex gap-2">
          <input type="text" id="reset-link-input" class="form-control" readonly style="border-radius:10px;font-size:13px;">
          <button onclick="copyLink()" class="btn btn-primary px-3" style="border-radius:10px;white-space:nowrap;">
            <i class="bi bi-clipboard" id="copy-icon"></i>
          </button>
        </div>
        <div id="copy-success" class="text-success small mt-2 d-none">
          <i class="bi bi-check-circle me-1"></i>Link berhasil disalin!
        </div>
        <div class="alert mt-3 mb-0" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;color:#1e3a8a;font-size:12px;">
          <i class="bi bi-info-circle me-1"></i>
          Link ini hanya berlaku sekali dan akan hangus setelah alumni menggunakannya.
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const bsLinkModal = new bootstrap.Modal(document.getElementById('link-modal'));
const pageAlert   = document.getElementById('page-alert');

function showAlert(msg, type = 'success') {
  pageAlert.className = `alert alert-${type} mb-4`;
  pageAlert.innerHTML = msg;
  pageAlert.style.borderRadius = '12px';
}

function handleRequest(id, action) {
  const isApprove = action === 'approve';
  const label = isApprove ? 'menyetujui' : 'menolak';
  
  appConfirm({
    title: isApprove ? 'Setujui Reset Password' : 'Tolak Permintaan Reset',
    message: `Apakah Anda yakin ingin ${label} permintaan reset kata sandi alumni ini?`,
    icon: isApprove ? 'bi-shield-check' : 'bi-x-circle-fill',
    type: isApprove ? 'info' : 'warning',
    confirmText: isApprove ? 'Ya, Setujui' : 'Ya, Tolak Permintaan',
    confirmBtnClass: isApprove ? 'btn-primary' : 'btn-warning'
  }).then(confirmed => {
    if (!confirmed) return;

  const fd = new FormData();
  fd.append('id', id);
  fd.append('action', action);

  fetch('api/approve_reset.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        if (action === 'approve') {
          showAlert(
            `<i class="bi bi-check-circle-fill me-2"></i>Permintaan disetujui! 
             <button onclick="showResetLinkDirect('${data.reset_link}')" class="btn btn-sm btn-outline-primary ms-2">
               <i class="bi bi-link-45deg"></i> Lihat Link
             </button>`,
            'success'
          );
        } else {
          showAlert('<i class="bi bi-x-circle-fill me-2"></i>Permintaan berhasil ditolak.', 'warning');
        }
        // Reload page after 2.5s to refresh table
        setTimeout(() => location.reload(), 2500);
      } else {
        showAlert('<i class="bi bi-exclamation-triangle-fill me-2"></i>' + data.message, 'danger');
      }
    })
    .catch(() => showAlert('Terjadi kesalahan jaringan.', 'danger'));
  });
}

function showResetLink(token) {
  const base = `${location.protocol}//${location.host}`;
  const link = `${base}/alumni/reset_password.php?token=${token}`;
  document.getElementById('reset-link-input').value = link;
  document.getElementById('copy-success').classList.add('d-none');
  bsLinkModal.show();
}

function showResetLinkDirect(link) {
  document.getElementById('reset-link-input').value = link;
  document.getElementById('copy-success').classList.add('d-none');
  bsLinkModal.show();
}

function copyLink() {
  const input = document.getElementById('reset-link-input');
  input.select();
  navigator.clipboard.writeText(input.value).then(() => {
    document.getElementById('copy-icon').className = 'bi bi-clipboard-check';
    document.getElementById('copy-success').classList.remove('d-none');
    setTimeout(() => {
      document.getElementById('copy-icon').className = 'bi bi-clipboard';
    }, 2000);
  });
}
</script>

<?php include 'includes/footer.php'; ?>
