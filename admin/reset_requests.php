<?php
/**
 * Admin Portal - Permintaan Reset Password (Lupa Password) Alumni
 */
require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Handle POST: approve or reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfOrDie();
    $reqId  = (int) ($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($reqId > 0) {
        if ($action === 'approve') {
            try {
                $db->prepare("UPDATE `password_reset_requests` SET `status` = 'approved', `approved_at` = NOW() WHERE `id` = :id AND `status` = 'pending'")
                   ->execute(['id' => $reqId]);
                writeSystemLog("Approve Reset Password", "Admin menyetujui pengajuan reset password ID: $reqId");
            } catch (\Throwable $e) {}
            header("Location: reset_requests.php?msg=approved");
            exit;
        }
        if ($action === 'reject') {
            try {
                $db->prepare("DELETE FROM `password_reset_requests` WHERE `id` = :id")->execute(['id' => $reqId]);
                writeSystemLog("Reject Reset Password", "Admin menolak pengajuan reset password ID: $reqId");
            } catch (\Throwable $e) {}
            header("Location: reset_requests.php?msg=rejected");
            exit;
        }
    }
    header("Location: reset_requests.php");
    exit;
}

// Fetch all requests
$allRequests  = [];
$pendingCount = 0;
try {
    $allRequests = $db->query("
        SELECT r.id, r.status, r.created_at, r.approved_at,
               u.name, u.username, u.email, u.angkatan, u.program
        FROM `password_reset_requests` r
        JOIN `users` u ON u.id = r.user_id
        ORDER BY FIELD(r.status,'pending','approved','completed'), r.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $pendingCount = count(array_filter($allRequests, fn($r) => $r['status'] === 'pending'));
} catch (\Throwable $e) {}

$pageTitle = 'Reset Password';
include 'includes/header.php';
?>

<div class="p-3 p-md-4">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">
        <i class="bi bi-key-fill me-2"></i>Lupa Password Alumni
      </h3>
      <p class="text-muted small mb-0">Setujui permintaan alumni agar mereka bisa membuat password baru.</p>
    </div>
    <?php if ($pendingCount > 0): ?>
    <span class="badge fs-6 px-3 py-2" style="background:#fef3c7;color:#d97706;border-radius:12px;">
      <i class="bi bi-clock-fill me-1"></i><?= $pendingCount ?> Menunggu ACC
    </span>
    <?php endif; ?>
  </div>

  <?php if (($_GET['msg'] ?? '') === 'approved'): ?>
  <div class="alert alert-success d-flex align-items-center gap-2 mb-4" style="border-radius:12px;">
    <i class="bi bi-check-circle-fill"></i>
    Pengajuan berhasil di-ACC! Alumni sekarang bisa membuat password baru di halaman Lupa Password.
  </div>
  <?php elseif (($_GET['msg'] ?? '') === 'rejected'): ?>
  <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" style="border-radius:12px;">
    <i class="bi bi-x-circle-fill"></i> Pengajuan berhasil ditolak.
  </div>
  <?php endif; ?>

  <div class="alert mb-4" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;color:#1e3a8a;font-size:13.5px;">
    <i class="bi bi-info-circle-fill me-2"></i>
    Setelah Anda menekan <b>ACC</b>, alumni bisa membuka halaman <b>Lupa Password</b> → tab <b>"Cek Status"</b> → lalu mengisi password baru mereka sendiri.
  </div>

  <div class="admin-content-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-4" style="width:40px;">#</th>
            <th>Alumni</th>
            <th>Email</th>
            <th>Program / Angkatan</th>
            <th>Waktu Pengajuan</th>
            <th>Status</th>
            <th class="text-end pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allRequests)): ?>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>
              Belum ada permintaan reset password.
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($allRequests as $i => $req): ?>
          <tr>
            <td class="ps-4 text-muted"><?= $i + 1 ?></td>
            <td>
              <div class="fw-semibold" style="color:#1e3a8a;"><?= htmlspecialchars($req['name']) ?></div>
              <div class="text-muted" style="font-size:12px;">@<?= htmlspecialchars($req['username']) ?></div>
            </td>
            <td><span class="text-muted small"><?= htmlspecialchars($req['email']) ?></span></td>
            <td>
              <div class="small"><?= htmlspecialchars($req['program'] ?? '-') ?></div>
              <div class="text-muted small">Angkatan <?= htmlspecialchars($req['angkatan'] ?? '-') ?></div>
            </td>
            <td>
              <span class="text-muted small"><?= date('d M Y, H:i', strtotime($req['created_at'])) ?></span>
              <?php if ($req['approved_at']): ?>
                <div class="text-success" style="font-size:11px;">ACC: <?= date('d M Y H:i', strtotime($req['approved_at'])) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <?php
                $statusMap = [
                  'pending'   => ['bg'=>'#fef3c7','color'=>'#d97706','icon'=>'bi-clock-fill',       'label'=>'Menunggu ACC'],
                  'approved'  => ['bg'=>'#dcfce7','color'=>'#16a34a','icon'=>'bi-check-circle-fill','label'=>'Disetujui'],
                  'completed' => ['bg'=>'#ede9fe','color'=>'#7c3aed','icon'=>'bi-patch-check-fill', 'label'=>'Selesai'],
                ];
                $s = $statusMap[$req['status']] ?? $statusMap['pending'];
              ?>
              <span class="badge rounded-pill px-3 py-2" style="background:<?= $s['bg'] ?>;color:<?= $s['color'] ?>;font-size:12px;">
                <i class="bi <?= $s['icon'] ?> me-1"></i><?= $s['label'] ?>
              </span>
            </td>
            <td class="text-end pe-4">
              <?php if ($req['status'] === 'pending'): ?>
                <form method="POST" id="form-approve-<?= $req['id'] ?>">
                  <input type="hidden" name="action" value="approve">
                  <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>">
                  <button type="button" onclick="confirmResetAction('form-approve-<?= $req['id'] ?>', 'approve', '<?= htmlspecialchars(addslashes($req['name'])) ?>')" class="btn btn-success btn-sm" style="border-radius:8px;">
                    <i class="bi bi-check-lg me-1"></i>ACC
                  </button>
                </form>
                <form method="POST" id="form-reject-<?= $req['id'] ?>">
                  <input type="hidden" name="action" value="reject">
                  <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>">
                  <button type="button" onclick="confirmResetAction('form-reject-<?= $req['id'] ?>', 'reject', '<?= htmlspecialchars(addslashes($req['name'])) ?>')" class="btn btn-outline-danger btn-sm" style="border-radius:8px;">
                    <i class="bi bi-x-lg me-1"></i>Tolak
                  </button>
                </form>
              </div>
              <?php elseif ($req['status'] === 'approved'): ?>
                <span class="text-muted small fst-italic">Menunggu alumni set password</span>
              <?php else: ?>
                <span class="text-muted small fst-italic">Selesai</span>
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

<script>
function confirmResetAction(formId, action, name) {
  const isApprove = action === 'approve';
  appConfirm({
    title: isApprove ? 'Setujui Pengajuan' : 'Tolak Pengajuan',
    message: `Apakah Anda yakin ingin ${isApprove ? 'menyetujui (ACC)' : 'menolak'} pengajuan reset password dari ${name}?`,
    icon: isApprove ? 'bi-shield-check' : 'bi-x-circle-fill',
    type: isApprove ? 'info' : 'warning',
    confirmText: isApprove ? 'Ya, Setujui' : 'Ya, Tolak',
    confirmBtnClass: isApprove ? 'btn-success' : 'btn-danger'
  }).then(confirmed => {
    if (confirmed) {
      document.getElementById(formId).submit();
    }
  });
}
</script>

<?php include 'includes/footer.php'; ?>