<?php
/**
 * Admin Portal - Forum Moderasi
 */
require_once 'check_auth.php';
require_once '../config/Database.php';
require_once '../models/ForumModel.php';
use Models\ForumModel;

$forum = new ForumModel();
$db    = \Config\Database::getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfOrDie();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete_thread') {
        $id = (int)($_POST['id'] ?? 0);
        
        // Get title for logging
        $stmtT = $db->prepare("SELECT `title` FROM `forum_threads` WHERE `id` = :id LIMIT 1");
        $stmtT->execute(['id' => $id]);
        $title = $stmtT->fetchColumn() ?: 'Unknown';
        
        $forum->deleteThread($id);
        
        // Audit Logging
        writeSystemLog("Delete Thread", "Admin deleted forum thread: $title", $id);
        
        header("Location: forum.php?msg=thread_deleted");
        exit;
    }
    if ($action === 'delete_reply') {
        $id = (int)($_POST['id'] ?? 0);
        
        // Get content snippet for logging
        $stmtR = $db->prepare("SELECT `content` FROM `forum_replies` WHERE `id` = :id LIMIT 1");
        $stmtR->execute(['id' => $id]);
        $content = $stmtR->fetchColumn() ?: 'Unknown';
        $contentSnippet = mb_strimwidth($content, 0, 40, '...');
        
        $forum->deleteReply($id);
        
        // Audit Logging
        writeSystemLog("Delete Reply", "Admin deleted forum reply: \"$contentSnippet\"", $id);
        
        header("Location: forum.php?msg=reply_deleted");
        exit;
    }
    if ($action === 'pin') {
        $id  = (int)($_POST['id'] ?? 0);
        $pin = (int)($_POST['pin'] ?? 0);
        
        // Get title for logging
        $stmtT = $db->prepare("SELECT `title` FROM `forum_threads` WHERE `id` = :id LIMIT 1");
        $stmtT->execute(['id' => $id]);
        $title = $stmtT->fetchColumn() ?: 'Unknown';
        
        $forum->pinThread($id, $pin === 1);
        
        // Audit Logging
        $pinStatus = $pin === 1 ? 'pinned' : 'unpinned';
        writeSystemLog("Pin Thread", "Admin $pinStatus forum thread: $title", $id);
        
        header("Location: forum.php?msg=updated");
        exit;
    }
    if ($action === 'lock') {
        $id   = (int)($_POST['id'] ?? 0);
        $lock = (int)($_POST['lock'] ?? 0);
        
        // Get title for logging
        $stmtT = $db->prepare("SELECT `title` FROM `forum_threads` WHERE `id` = :id LIMIT 1");
        $stmtT->execute(['id' => $id]);
        $title = $stmtT->fetchColumn() ?: 'Unknown';
        
        $forum->lockThread($id, $lock === 1);
        
        // Audit Logging
        $lockStatus = $lock === 1 ? 'locked' : 'unlocked';
        writeSystemLog("Lock Thread", "Admin $lockStatus forum thread: $title", $id);
        
        header("Location: forum.php?msg=updated");
        exit;
    }
}

$threads = $forum->getAllThreadsAdmin();
$stats   = $forum->getCategoryStats();
$totalT  = $forum->getTotalThreads();
$totalR  = $forum->getTotalReplies();

$catLabels = ['umum'=>'Umum','karir'=>'Karir','akademik'=>'Akademik','alumni'=>'Alumni Network','lainnya'=>'Lainnya'];
$catColors = ['umum'=>'primary','karir'=>'success','akademik'=>'purple','alumni'=>'warning','lainnya'=>'secondary'];

$pageTitle = 'Forum';
include 'includes/header.php';
?>

<!-- Flash message -->
<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-4" role="alert">
  <i class="bi bi-check-circle-fill"></i>
  <?= ['thread_deleted'=>'Thread berhasil dihapus.','reply_deleted'=>'Balasan berhasil dihapus.','updated'=>'Status thread diperbarui.'][$_GET['msg']] ?? 'Berhasil.' ?>
  <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Header -->
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1" style="color:#1e3a8a;"><i class="bi bi-chat-dots-fill me-2"></i>Moderasi Forum</h5>
    <p class="text-muted small mb-0">Kelola diskusi dan balasan alumni</p>
  </div>
</div>

<!-- Stat Cards -->
<div class="row g-2 g-md-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 h-100 text-center">
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#1e3a8a;"><?= $totalT ?></div>
      <div class="text-muted small" style="font-size:11px;">Total Thread</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card admin-stat-card p-3 h-100 text-center">
      <div class="fs-3 fs-md-2 fw-bold mb-1" style="color:#059669;"><?= $totalR ?></div>
      <div class="text-muted small" style="font-size:11px;">Total Balasan</div>
    </div>
  </div>
  <?php foreach (['umum','karir','akademik'] as $c): ?>
  <div class="col-4 col-lg-2">
    <div class="card admin-stat-card p-2 p-md-3 h-100 text-center">
      <div class="fs-4 fs-md-3 fw-bold mb-1" style="color:#1e3a8a;"><?= $stats[$c] ?? 0 ?></div>
      <div class="text-muted small" style="font-size:11px;"><?= $catLabels[$c] ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Thread Table -->
<div class="admin-content-card p-3 p-md-4">
  <h6 class="fw-bold mb-3" style="color:#1e3a8a;"><i class="bi bi-list-ul me-2"></i>Semua Thread (<?= count($threads) ?>)</h6>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Judul & Penulis</th>
          <th>Kategori</th>
          <th>Balasan</th>
          <th>Status</th>
          <th>Waktu</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($threads)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada thread di forum.</td></tr>
        <?php else: ?>
        <?php foreach ($threads as $t): ?>
        <tr>
          <td style="max-width:300px;">
            <div class="fw-semibold text-truncate" style="color:#1e3a8a;font-size:13px;"><?= htmlspecialchars($t['title']) ?></div>
            <div class="text-muted" style="font-size:11px;"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($t['author_name']) ?></div>
          </td>
          <td>
            <?php $c = $t['category']; ?>
            <span class="badge rounded-pill bg-light text-dark border" style="font-size:11px;"><?= $catLabels[$c] ?? $c ?></span>
          </td>
          <td><span class="badge bg-light text-dark"><?= $t['reply_count'] ?></span></td>
          <td>
            <?php if ($t['is_pinned']): ?><span class="badge me-1" style="background:#fef3c7;color:#d97706;"><i class="bi bi-pin-angle-fill"></i> Pinned</span><?php endif; ?>
            <?php if ($t['is_locked']): ?><span class="badge bg-secondary"><i class="bi bi-lock-fill"></i> Dikunci</span><?php endif; ?>
            <?php if (!$t['is_pinned'] && !$t['is_locked']): ?><span class="text-muted small">—</span><?php endif; ?>
          </td>
          <td style="font-size:12px;" class="text-muted"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
          <td class="text-end">
            <div class="d-flex gap-1 justify-content-end flex-wrap">
              <!-- Pin / Unpin -->
              <form method="POST" class="d-inline">
                <?= getCsrfTokenInput() ?>
                <input type="hidden" name="action" value="pin">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <input type="hidden" name="pin" value="<?= $t['is_pinned'] ? 0 : 1 ?>">
                <button type="submit" class="btn btn-sm <?= $t['is_pinned'] ? 'btn-warning' : 'btn-outline-warning' ?>" title="<?= $t['is_pinned'] ? 'Unpin' : 'Pin' ?>">
                  <i class="bi bi-pin-angle<?= $t['is_pinned'] ? '-fill' : '' ?>"></i>
                </button>
              </form>
              <!-- Lock / Unlock -->
              <form method="POST" class="d-inline">
                <?= getCsrfTokenInput() ?>
                <input type="hidden" name="action" value="lock">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <input type="hidden" name="lock" value="<?= $t['is_locked'] ? 0 : 1 ?>">
                <button type="submit" class="btn btn-sm <?= $t['is_locked'] ? 'btn-secondary' : 'btn-outline-secondary' ?>" title="<?= $t['is_locked'] ? 'Buka Kunci' : 'Kunci Thread' ?>">
                  <i class="bi bi-lock<?= $t['is_locked'] ? '-fill' : '' ?>"></i>
                </button>
              </form>
              <!-- Lihat Balasan -->
              <button class="btn btn-sm btn-outline-primary" onclick="loadReplies(<?= $t['id'] ?>, '<?= htmlspecialchars(addslashes($t['title'])) ?>')" title="Lihat Balasan">
                <i class="bi bi-chat-fill"></i>
              </button>
              <!-- Hapus Thread -->
              <form method="POST" id="del-thread-<?= $t['id'] ?>" class="d-inline">
                <?= getCsrfTokenInput() ?>
                <input type="hidden" name="action" value="delete_thread">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button type="button" onclick="confirmDeleteThread('del-thread-<?= $t['id'] ?>', '<?= htmlspecialchars(addslashes($t['title'])) ?>')" class="btn btn-sm btn-outline-danger" title="Hapus Thread">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="reply-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <h5 class="fw-bold mb-0 d-flex align-items-center gap-2 text-dark" id="reply-modal-title" style="font-size:16px;">
          <i class="bi bi-chat-dots-fill text-primary"></i> Balasan Diskusi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4" id="reply-modal-body">
        <div class="text-center py-4"><div class="spinner-border spinner-border-sm" style="color:#1e3a8a;"></div></div>
      </div>
      <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
const bsReplyModal = new bootstrap.Modal(document.getElementById('reply-modal'));

function confirmDeleteThread(formId, title) {
  appConfirm({
    title: 'Hapus Thread Diskusi',
    message: `Apakah Anda yakin ingin menghapus thread "${title}" beserta semua balasannya?`,
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus Thread',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (confirmed) document.getElementById(formId).submit();
  });
}

function confirmDeleteReply(replyId) {
  appConfirm({
    title: 'Hapus Balasan',
    message: 'Apakah Anda yakin ingin menghapus balasan ini dari thread diskusi?',
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (confirmed) {
      const f = document.createElement('form');
      f.method = 'POST';
      f.action = 'forum.php';
      f.innerHTML = `<input type="hidden" name="action" value="delete_reply"><input type="hidden" name="id" value="${replyId}"><input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>">`;
      document.body.appendChild(f);
      f.submit();
    }
  });
}

function loadReplies(threadId, title) {
  document.getElementById('reply-modal-title').textContent = title;
  document.getElementById('reply-modal-body').innerHTML = '<div class="text-center py-4"><div class="spinner-border spinner-border-sm" style="color:#1e3a8a;"></div></div>';
  bsReplyModal.show();

  fetch(`../api/forum.php?action=thread&id=${threadId}`)
    .then(r => r.json())
    .then(data => {
      if (!data.success || data.replies.length === 0) {
        document.getElementById('reply-modal-body').innerHTML = '<p class="text-muted text-center">Belum ada balasan pada thread ini.</p>';
        return;
      }
      const html = data.replies.map(r => {
        const isSub = r.parent_id !== null;
        const subStyle = isSub ? 'style="margin-left: 32px; border-left: 2px solid #cbd5e1; padding-left: 12px;"' : '';
        const replyingTo = isSub ? `<span class="text-muted small mb-1 d-block" style="font-size: 11px;"><i class="bi bi-reply-fill me-1"></i>membalas <span class="fw-semibold text-primary">@${escHtml(r.parent_author_name)}</span></span>` : '';
        
        return `
          <div class="mb-3" id="admin-reply-${r.id}" ${subStyle}>
            <div class="d-flex gap-3 align-items-start">
              <img src="${r.avatar_url}" class="rounded-circle flex-shrink-0" width="36" height="36" style="object-fit:cover;border:2px solid #dbeafe;" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(r.author_name)}&background=1e3a8a&color=fff&size=36'">
              <div class="flex-grow-1">
                <div class="p-3 rounded-3" style="background:#f8faff;">
                  <div class="d-flex justify-content-between align-items-start mb-1">
                    <div>
                      <span class="fw-semibold" style="font-size:13px;color:#1e3a8a;">${escHtml(r.author_name)}</span>
                      <span class="text-muted ms-2" style="font-size:11px;">${r.time_ago}</span>
                    </div>
                    <button type="button" onclick="confirmDeleteReply('${r.id}')" class="btn btn-sm btn-outline-danger py-0 px-1" title="Hapus">
                      <i class="bi bi-trash" style="font-size:12px;"></i>
                    </button>
                  </div>
                  ${replyingTo}
                  <p class="mb-0 text-secondary" style="font-size:13px;white-space:pre-line;">${escHtml(r.content)}</p>
                </div>
              </div>
            </div>
          </div>`;
      }).join('');
      document.getElementById('reply-modal-body').innerHTML = html;
    });
}

function escHtml(str) {
  if (!str) return '';
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
</script>

<?php include 'includes/footer.php'; ?>
