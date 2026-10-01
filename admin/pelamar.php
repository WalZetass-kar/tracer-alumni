<?php
/**
 * Admin Portal - Kelola Berkas Pelamar Lowongan Kerja
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    verifyCsrfOrDie();
    $applicationId = (int)($_POST['id'] ?? 0);
    $status        = trim($_POST['status'] ?? '');

    $allowedStatuses = ['Pending', 'Sedang Ditinjau', 'Wawancara', 'Diterima', 'Ditolak'];
    if ($applicationId > 0 && in_array($status, $allowedStatuses)) {
        // Get job application details for logging
        $stmt = $db->prepare("SELECT ja.user_id, ja.job_id, u.name as alumni_name, j.title as job_title 
                              FROM `job_applications` ja 
                              JOIN `users` u ON ja.user_id = u.id 
                              JOIN `jobs` j ON ja.job_id = j.id 
                              WHERE ja.id = :id LIMIT 1");
        $stmt->execute(['id' => $applicationId]);
        $app = $stmt->fetch();

        if ($app) {
            $stmtUpdate = $db->prepare("UPDATE `job_applications` SET `status` = :status WHERE `id` = :id");
            $stmtUpdate->execute(['status' => $status, 'id' => $applicationId]);

            // Notify user about status update
            require_once '../models/NotificationModel.php';
            $notif = new \Models\NotificationModel();
            
            $statusMessages = [
                'Pending'         => 'Lamaran Anda untuk posisi "' . $app['job_title'] . '" masuk antrean review.',
                'Sedang Ditinjau' => 'Berkas CV lamaran Anda untuk posisi "' . $app['job_title'] . '" sedang ditinjau oleh HRD/Pemberi Kerja.',
                'Wawancara'       => 'Selamat! Anda dinyatakan lolos ke tahap wawancara untuk posisi "' . $app['job_title'] . '". Mohon pantau kontak Anda.',
                'Diterima'        => 'Selamat! Lamaran Anda untuk posisi "' . $app['job_title'] . '" telah DITERIMA.',
                'Ditolak'         => 'Terima kasih atas partisipasi Anda. Lamaran Anda untuk posisi "' . $app['job_title'] . '" saat ini belum sesuai.'
            ];

            $notifTitle = "Status Lamaran: " . $status;
            $notifMsg = $statusMessages[$status] ?? "Lamaran Anda untuk posisi '" . $app['job_title'] . "' diperbarui menjadi " . $status;
            $notif->broadcastNotification($notifTitle, $notifMsg, 'job', $app['job_id']);

            writeSystemLog("Update Application Status", "Admin set application ID $applicationId status to $status for " . $app['alumni_name'], $applicationId);
            
            $msg = 'status_updated';
        } else {
            $msg = 'not_found';
        }
    } else {
        $msg = 'invalid';
    }
    
    header("Location: pelamar.php?msg=$msg");
    exit;
}

// Fetch applications with filters
$filterStatus = $_GET['status'] ?? '';
$searchQuery = $_GET['search'] ?? '';

$sql = "SELECT ja.*, j.title as job_title, j.company as job_company, u.name as alumni_name, u.email as alumni_email, u.phone as alumni_phone 
        FROM `job_applications` ja
        JOIN `jobs` j ON ja.job_id = j.id
        JOIN `users` u ON ja.user_id = u.id";

$where = [];
$params = [];

if (!empty($filterStatus)) {
    $where[] = "ja.status = :status";
    $params['status'] = $filterStatus;
}

if (!empty($searchQuery)) {
    $where[] = "(u.name LIKE :search OR j.title LIKE :search OR j.company LIKE :search)";
    $params['search'] = '%' . $searchQuery . '%';
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY ja.applied_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

$pageTitle = 'Data Pelamar';
include 'includes/header.php';
?>

<style>
.cover-letter-text {
  font-family: inherit;
  font-size: 13px;
  background-color: #f8fafc;
  border-radius: 8px;
  padding: 10px 14px;
  border-left: 3px solid #1e3a8a;
  max-width: 100%;
  white-space: pre-wrap;
  color: #475569;
}
.badge-pending {
  background: #fef3c7; color: #d97706; border: 1px solid #fcd34d;
}
.badge-review {
  background: #e0f2fe; color: #0284c7; border: 1px solid #7dd3fc;
}
.badge-interview {
  background: #ede9fe; color: #7c3aed; border: 1px solid #c4b5fd;
}
.badge-diterima {
  background: #dcfce7; color: #16a34a; border: 1px solid #86efac;
}
.badge-ditolak {
  background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5;
}
</style>

<div class="p-3 p-md-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">Kelola Berkas Pelamar</h3>
      <p class="text-muted small mb-0">Tinjau CV dan status lamaran kerja alumni secara real-time</p>
    </div>
    
    <!-- Compact Filter Bar -->
    <form class="d-flex flex-wrap gap-2 align-items-center" method="GET" style="max-width:520px; width:100%;">
      <div class="input-group input-group-sm flex-grow-1" style="min-width:180px;">
        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
        <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" class="form-control border-start-0 ps-0" placeholder="Cari nama / lowongan...">
      </div>
      <select name="status" class="form-select form-select-sm" style="width:auto; min-width:140px;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="Pending" <?= $filterStatus === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Sedang Ditinjau" <?= $filterStatus === 'Sedang Ditinjau' ? 'selected' : '' ?>>Sedang Ditinjau</option>
        <option value="Wawancara" <?= $filterStatus === 'Wawancara' ? 'selected' : '' ?>>Wawancara</option>
        <option value="Diterima" <?= $filterStatus === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
        <option value="Ditolak" <?= $filterStatus === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
      </select>
      <button class="btn btn-primary btn-sm px-3" type="submit">Filter</button>
      <?php if (!empty($searchQuery) || !empty($filterStatus)): ?>
        <a href="pelamar.php" class="btn btn-outline-secondary btn-sm" title="Reset filter"><i class="bi bi-x-lg"></i></a>
      <?php endif; ?>
    </form>
  </div>

  <?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <?php if ($_GET['msg'] === 'status_updated'): ?>Status lamaran berhasil diperbarui dan notifikasi telah dikirim ke alumni.
    <?php elseif ($_GET['msg'] === 'deleted'): ?>Data lamaran berhasil dihapus.
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
        <thead class="table-light">
          <tr>
            <th class="ps-4">Pelamar / Alumni</th>
            <th>Lowongan & Perusahaan</th>
            <th>Tanggal Apply</th>
            <th>CV / Berkas</th>
            <th>Status</th>
            <th class="text-end pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($applications)): ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">Belum ada berkas lamaran masuk.</td>
          </tr>
          <?php else: ?>
            <?php foreach ($applications as $app): ?>
            <?php 
              $statusClass = 'badge-pending';
              if ($app['status'] === 'Sedang Ditinjau') $statusClass = 'badge-review';
              if ($app['status'] === 'Wawancara') $statusClass = 'badge-interview';
              if ($app['status'] === 'Diterima') $statusClass = 'badge-diterima';
              if ($app['status'] === 'Ditolak') $statusClass = 'badge-ditolak';
            ?>
            <tr>
              <!-- Pelamar -->
              <td class="ps-4 py-3">
                <div class="fw-bold text-dark"><?= htmlspecialchars($app['alumni_name']) ?></div>
                <div class="text-muted small" style="font-size:11.5px;"><?= htmlspecialchars($app['alumni_email']) ?></div>
                <div class="text-muted small" style="font-size:11.5px;"><?= htmlspecialchars($app['alumni_phone'] ?: '-') ?></div>
              </td>
              <!-- Lowongan -->
              <td>
                <div class="fw-semibold text-primary"><?= htmlspecialchars($app['job_title']) ?></div>
                <div class="text-muted small" style="font-size:11.5px;"><?= htmlspecialchars($app['job_company']) ?></div>
              </td>
              <!-- Tanggal Apply -->
              <td>
                <?= date('d M Y, H:i', strtotime($app['applied_at'])) ?>
              </td>
              <!-- CV / Berkas -->
              <td>
                <a href="<?= '../' . htmlspecialchars($app['cv_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3 d-inline-flex align-items-center gap-1" style="border-radius:8px; font-size:12px;">
                  <i class="bi bi-file-earmark-pdf-fill text-danger"></i> Unduh/Lihat CV
                </a>
              </td>
              <!-- Status -->
              <td>
                <span class="badge px-3 py-1.5 rounded-pill <?= $statusClass ?>"><?= $app['status'] ?></span>
              </td>
              <!-- Action -->
              <td class="text-end pe-4">
                <div class="dropdown d-inline-block">
                  <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:12px;">
                    Ubah Status
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:10px; font-size:13px;">
                    <li>
                      <form method="POST" action="pelamar.php" class="m-0">
                        <?= getCsrfTokenInput() ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $app['id'] ?>">
                        <input type="hidden" name="status" value="Sedang Ditinjau">
                        <button type="submit" class="dropdown-item text-primary d-flex align-items-center gap-2">
                          <i class="bi bi-hourglass-split"></i> Sedang Ditinjau
                        </button>
                      </form>
                    </li>
                    <li>
                      <form method="POST" action="pelamar.php" class="m-0">
                        <?= getCsrfTokenInput() ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $app['id'] ?>">
                        <input type="hidden" name="status" value="Wawancara">
                        <button type="submit" class="dropdown-item text-purple d-flex align-items-center gap-2" style="color:#7c3aed;">
                          <i class="bi bi-person-video"></i> Tahap Wawancara
                        </button>
                      </form>
                    </li>
                    <li>
                      <form method="POST" action="pelamar.php" class="m-0">
                        <?= getCsrfTokenInput() ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $app['id'] ?>">
                        <input type="hidden" name="status" value="Diterima">
                        <button type="submit" class="dropdown-item text-success d-flex align-items-center gap-2">
                          <i class="bi bi-check-circle"></i> Terima Lamaran
                        </button>
                      </form>
                    </li>
                    <li>
                      <form method="POST" action="pelamar.php" class="m-0">
                        <?= getCsrfTokenInput() ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $app['id'] ?>">
                        <input type="hidden" name="status" value="Ditolak">
                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                          <i class="bi bi-x-circle"></i> Tolak Lamaran
                        </button>
                      </form>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <form method="POST" action="pelamar.php" class="m-0">
                        <?= getCsrfTokenInput() ?>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $app['id'] ?>">
                        <input type="hidden" name="status" value="Pending">
                        <button type="submit" class="dropdown-item text-muted d-flex align-items-center gap-2">
                          <i class="bi bi-arrow-counterclockwise"></i> Kembalikan ke Pending
                        </button>
                      </form>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>

            <!-- Collapse Cover Letter if present -->
            <?php if (!empty($app['cover_letter'])): ?>
            <tr class="table-light-subtle">
              <td colspan="6" class="ps-4 py-2 border-0">
                <div class="d-flex align-items-start gap-2">
                  <span class="badge bg-secondary-subtle text-secondary small py-1" style="font-size:10px;">Cover Letter:</span>
                  <div class="cover-letter-text w-100"><?= htmlspecialchars($app['cover_letter']) ?></div>
                </div>
              </td>
            </tr>
            <?php endif; ?>

            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
