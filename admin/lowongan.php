<?php
/**
 * Admin Portal - Lowongan Management
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Handle Create/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create' || $_POST['action'] === 'update') {
        verifyCsrfOrDie();
        $id          = $_POST['id'] ?? null;
        $title       = trim($_POST['title']);
        $company     = trim($_POST['company']);
        $location    = trim($_POST['location']);
        $salary      = trim($_POST['salary']);
        $type        = trim($_POST['type']);
        $description = trim($_POST['description']);
        $requirements= trim($_POST['requirements'] ?? '');
        $deadline    = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
        $apply_url   = trim($_POST['apply_url'] ?? '');

        // Handle thumbnail upload
        $thumbnailPath = $_POST['existing_thumbnail'] ?? null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['thumbnail'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (in_array($file['type'], $allowedTypes) && $file['size'] <= 5 * 1024 * 1024) {
                $uploadDir = dirname(__DIR__) . '/uploads/jobs/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $fileName = 'job_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
                    $thumbnailPath = 'uploads/jobs/' . $fileName;
                }
            }
        }

        if ($id) {
            $stmt = $db->prepare("UPDATE `jobs` SET `title`=:title, `company`=:company, `location`=:location, `salary`=:salary, `type`=:type, `description`=:description, `requirements`=:requirements, `deadline`=:deadline, `apply_url`=:apply_url, `thumbnail`=:thumbnail WHERE `id`=:id");
            $stmt->execute([
                'title' => $title, 'company' => $company, 'location' => $location,
                'salary' => $salary, 'type' => $type, 'description' => $description,
                'requirements' => $requirements, 'deadline' => $deadline,
                'apply_url' => $apply_url, 'thumbnail' => $thumbnailPath, 'id' => $id
            ]);
            writeSystemLog("Edit Job", "Admin updated job opening: $title at $company", $id);
            $msg = 'updated';
        } else {
            $stmt = $db->prepare("INSERT INTO `jobs` (`title`,`company`,`location`,`salary`,`type`,`description`,`requirements`,`deadline`,`apply_url`,`thumbnail`) VALUES (:title,:company,:location,:salary,:type,:description,:requirements,:deadline,:apply_url,:thumbnail)");
            $stmt->execute([
                'title' => $title, 'company' => $company, 'location' => $location,
                'salary' => $salary, 'type' => $type, 'description' => $description,
                'requirements' => $requirements, 'deadline' => $deadline,
                'apply_url' => $apply_url, 'thumbnail' => $thumbnailPath
            ]);
            $newJobId = (int)$db->lastInsertId();

            require_once '../models/NotificationModel.php';
            $notif = new \Models\NotificationModel();
            $notif->broadcastNotification('Lowongan: ' . $title, $company . ' (' . $location . ')', 'job', $newJobId);
            writeSystemLog("Create Job", "Admin created job opening: $title at $company", $newJobId);
            $msg = 'created';
        }

        header("Location: lowongan.php?msg=$msg");
        exit;
    }

    // Handle Delete
    if ($_POST['action'] === 'delete') {
        verifyCsrfOrDie();
        $id = (int)($_POST['id'] ?? 0);
        $stmtJob = $db->prepare("SELECT `title`, `company`, `thumbnail` FROM `jobs` WHERE `id` = :id LIMIT 1");
        $stmtJob->execute(['id' => $id]);
        $job = $stmtJob->fetch();
        $title = $job ? $job['title'] : 'Unknown';

        // Delete thumbnail file if local
        if ($job && !empty($job['thumbnail']) && strpos($job['thumbnail'], 'uploads/') === 0) {
            $filePath = dirname(__DIR__) . '/' . $job['thumbnail'];
            if (file_exists($filePath)) @unlink($filePath);
        }

        $stmt = $db->prepare("DELETE FROM `jobs` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);
        writeSystemLog("Delete Job", "Admin deleted job opening: $title", $id);
        header("Location: lowongan.php?msg=deleted");
        exit;
    }
}

// Fetch all jobs
$stmt = $db->query("SELECT * FROM `jobs` ORDER BY `created_at` DESC");
$allJobs = $stmt->fetchAll();

$pageTitle = 'Lowongan';
include 'includes/header.php';
?>

<style>
.job-thumbnail-box {
  width: 64px; height: 64px; object-fit: cover;
  border-radius: 10px; border: 1px solid #e2e8f0;
  background: #f8fafc; flex-shrink: 0;
}
.job-thumb-placeholder {
  width: 64px; height: 64px; border-radius: 10px;
  background: linear-gradient(135deg, #1e3a8a, #3b82f6);
  display: flex; align-items: center; justify-content: center;
  color: white; font-size: 22px; flex-shrink: 0;
}
.thumb-preview-wrap {
  position: relative; display: inline-block;
}
.thumb-preview-wrap img {
  width: 120px; height: 80px; object-fit: cover;
  border-radius: 8px; border: 2px solid #93c5fd;
  display: block; margin-top: 8px;
}
.deadline-badge {
  font-size: 11px; color: #dc2626;
  background: #fef2f2; padding: 2px 8px;
  border-radius: 999px; border: 1px solid #fca5a5;
}
.deadline-ok-badge {
  font-size: 11px; color: #16a34a;
  background: #f0fdf4; padding: 2px 8px;
  border-radius: 999px; border: 1px solid #86efac;
}
</style>

<div class="p-3 p-md-4">
  <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">Kelola Lowongan Kerja</h3>
      <p class="text-muted small mb-0">Publikasikan dan kelola info karir alumni</p>
    </div>
    <button onclick="openCreateModal()" class="btn btn-primary d-flex align-items-center gap-2">
      <i class="bi bi-plus-lg"></i> Tambah Lowongan
    </button>
  </div>

  <?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <?php if ($_GET['msg'] === 'created'): ?>Lowongan berhasil ditambahkan.
    <?php elseif ($_GET['msg'] === 'updated'): ?>Lowongan berhasil diperbarui.
    <?php elseif ($_GET['msg'] === 'deleted'): ?>Lowongan berhasil dihapus.
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- Jobs List -->
  <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
    <div class="list-group list-group-flush">
      <?php if (empty($allJobs)): ?>
      <div class="list-group-item text-center py-5 text-muted">Belum ada data lowongan kerja.</div>
      <?php else: ?>
        <?php foreach ($allJobs as $job): ?>
        <div class="list-group-item p-3">
          <div class="d-flex gap-3 align-items-start">
            <!-- Thumbnail -->
            <?php if (!empty($job['thumbnail'])): ?>
              <img src="<?= '../' . htmlspecialchars($job['thumbnail']) ?>" alt="Thumbnail" class="job-thumbnail-box">
            <?php else: ?>
              <div class="job-thumb-placeholder"><i class="bi bi-briefcase-fill"></i></div>
            <?php endif; ?>

            <div class="flex-grow-1 min-w-0">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                  <h5 class="fw-bold mb-1" style="color:#1e3a8a;"><?= htmlspecialchars($job['title']) ?></h5>
                  <p class="text-secondary small mb-2 fw-semibold"><?= htmlspecialchars($job['company']) ?></p>
                  <div class="d-flex flex-wrap gap-2 text-muted" style="font-size:12px;">
                    <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?></span>
                    <span><i class="bi bi-cash-stack me-1"></i><?= htmlspecialchars($job['salary']) ?></span>
                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= htmlspecialchars($job['type']) ?></span>
                    <?php if (!empty($job['apply_url'])): ?>
                      <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><i class="bi bi-link-45deg me-1"></i>Ada Link Lamaran</span>
                    <?php endif; ?>
                    <?php if (!empty($job['deadline'])): ?>
                      <?php $isPast = strtotime($job['deadline']) < time(); ?>
                      <span class="<?= $isPast ? 'deadline-badge' : 'deadline-ok-badge' ?>">
                        <i class="bi bi-calendar-event me-1"></i>Deadline: <?= date('d M Y', strtotime($job['deadline'])) ?>
                        <?= $isPast ? ' (Expired)' : '' ?>
                      </span>
                    <?php endif; ?>
                  </div>
                  <p class="text-muted mt-1 mb-0" style="font-size:11px;">Diterbitkan pada <?= date('d M Y, H:i', strtotime($job['created_at'])) ?></p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center mt-2 mt-sm-0">
                  <?php
                    $stmtCount = $db->prepare("SELECT COUNT(*) FROM `job_applications` WHERE `job_id` = :job_id");
                    $stmtCount->execute(['job_id' => $job['id']]);
                    $appCount = (int)$stmtCount->fetchColumn();
                  ?>
                  <a href="pelamar.php?search=<?= urlencode($job['title']) ?>" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
                    <i class="bi bi-people-fill"></i> <span class="d-none d-sm-inline">Pelamar</span> (<?= $appCount ?>)
                  </a>
                  <button onclick='editJob(<?= json_encode($job) ?>)' class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil"></i><span class="d-none d-sm-inline ms-1">Edit</span>
                  </button>
                  <button onclick="deleteJob(<?= $job['id'] ?>, '<?= addslashes($job['title']) ?>')" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i><span class="d-none d-sm-inline ms-1">Hapus</span>
                  </button>
                </div>

              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="job-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <?= getCsrfTokenInput() ?>
      <input type="hidden" name="existing_thumbnail" id="existing-thumbnail" value="">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white flex-shrink-0">
        <h5 class="modal-title fw-bold text-admin-primary mb-0 d-flex align-items-center gap-2">
          <i class="bi bi-briefcase-fill text-primary"></i>
          <span id="modal-title">Tambah Lowongan</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4" style="overflow-y:auto; -webkit-overflow-scrolling:touch; overscroll-behavior:contain; max-height:calc(85vh - 130px);">
        <input type="hidden" name="action" id="form-action" value="create">
        <input type="hidden" name="id" id="job-id">

        <div class="row g-3">
          <!-- Thumbnail -->
          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Thumbnail Perusahaan / Lowongan</label>
            <input type="file" name="thumbnail" id="job-thumbnail" accept="image/jpeg,image/png,image/webp" class="form-control" onchange="previewThumb(this)">
            <div id="thumb-preview-wrap" class="thumb-preview-wrap" style="display:none;">
              <img id="thumb-preview" src="" alt="Preview">
              <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeThumb()"><i class="bi bi-trash me-1"></i>Hapus Gambar</button>
            </div>
            <small class="text-muted">Format: JPG, PNG, WEBP. Maks 5MB. Biarkan kosong jika tidak ingin mengubah gambar.</small>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Posisi / Jabatan <span class="text-danger">*</span></label>
            <input type="text" name="title" id="job-title" required class="form-control" placeholder="Contoh: Software Engineer">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Perusahaan <span class="text-danger">*</span></label>
            <input type="text" name="company" id="job-company" required class="form-control" placeholder="Contoh: PT Telkom Indonesia">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Lokasi <span class="text-danger">*</span></label>
            <input type="text" name="location" id="job-location" required class="form-control" placeholder="Contoh: Jakarta, Remote">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Rentang Gaji <span class="text-danger">*</span></label>
            <input type="text" name="salary" id="job-salary" required class="form-control" placeholder="Contoh: 5-8 juta">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Tipe Pekerjaan <span class="text-danger">*</span></label>
            <select name="type" id="job-type" required class="form-select">
              <option value="Full Time">Full Time</option>
              <option value="Part Time">Part Time</option>
              <option value="Contract">Contract</option>
              <option value="Freelance">Freelance</option>
              <option value="Internship">Internship</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Deadline Lamaran</label>
            <input type="date" name="deadline" id="job-deadline" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Link Lamaran (URL / Email)</label>
            <input type="text" name="apply_url" id="job-apply-url" class="form-control" placeholder="https://... atau mailto:hr@perusahaan.com">
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
            <textarea name="description" id="job-description" rows="4" required class="form-control" placeholder="Jelaskan tanggung jawab pekerjaan, lingkungan kerja, dll."></textarea>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Syarat & Kualifikasi</label>
            <textarea name="requirements" id="job-requirements" rows="4" class="form-control" placeholder="Contoh:&#10;- Lulusan D3/S1 Teknik Informatika&#10;- Menguasai PHP dan MySQL&#10;- Pengalaman minimal 1 tahun"></textarea>
            <small class="text-muted">Tulis syarat per baris dengan tanda "-" untuk tampilan terbaik.</small>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top py-2.5 px-4 d-flex justify-content-end gap-2 flex-shrink-0">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
        <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm" style="border-radius:10px; background:#0f2460; border-color:#0f2460;"><i class="bi bi-save me-1"></i>Simpan Lowongan</button>
      </div>
    </form>
  </div>
</div>

<script>
let bsJobModal;
document.addEventListener('DOMContentLoaded', () => {
  bsJobModal = new bootstrap.Modal(document.getElementById('job-modal'));
});

function previewThumb(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('thumb-preview').src = e.target.result;
      document.getElementById('thumb-preview-wrap').style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function removeThumb() {
  document.getElementById('job-thumbnail').value = '';
  document.getElementById('thumb-preview-wrap').style.display = 'none';
  document.getElementById('existing-thumbnail').value = '';
}

function openCreateModal() {
  document.getElementById('modal-title').textContent = 'Tambah Lowongan';
  document.getElementById('form-action').value = 'create';
  document.getElementById('job-id').value = '';
  document.getElementById('job-title').value = '';
  document.getElementById('job-company').value = '';
  document.getElementById('job-location').value = '';
  document.getElementById('job-salary').value = '';
  document.getElementById('job-type').value = 'Full Time';
  document.getElementById('job-description').value = '';
  document.getElementById('job-requirements').value = '';
  document.getElementById('job-deadline').value = '';
  document.getElementById('job-apply-url').value = '';
  document.getElementById('existing-thumbnail').value = '';
  document.getElementById('thumb-preview-wrap').style.display = 'none';
  bsJobModal.show();
}

function editJob(job) {
  document.getElementById('modal-title').textContent = 'Edit Lowongan';
  document.getElementById('form-action').value = 'update';
  document.getElementById('job-id').value = job.id;
  document.getElementById('job-title').value = job.title;
  document.getElementById('job-company').value = job.company;
  document.getElementById('job-location').value = job.location;
  document.getElementById('job-salary').value = job.salary;
  document.getElementById('job-type').value = job.type;
  document.getElementById('job-description').value = job.description || '';
  document.getElementById('job-requirements').value = job.requirements || '';
  document.getElementById('job-deadline').value = job.deadline || '';
  document.getElementById('job-apply-url').value = job.apply_url || '';
  document.getElementById('existing-thumbnail').value = job.thumbnail || '';

  if (job.thumbnail) {
    document.getElementById('thumb-preview').src = '../' + job.thumbnail;
    document.getElementById('thumb-preview-wrap').style.display = 'block';
  } else {
    document.getElementById('thumb-preview-wrap').style.display = 'none';
  }

  bsJobModal.show();
}

function deleteJob(id, title) {
  appConfirm({
    title: 'Hapus Lowongan Pekerjaan',
    message: `Apakah Anda yakin ingin menghapus lowongan "${title}"? Data lowongan dan berkas pelamar terkait akan ikut terhapus.`,
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus Lowongan',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (!confirmed) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'lowongan.php';
    [['action', 'delete'], ['id', id], ['csrf_token', '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>']].forEach(([n, v]) => {
      const inp = document.createElement('input');
      inp.type = 'hidden'; inp.name = n; inp.value = v;
      form.appendChild(inp);
    });
    document.body.appendChild(form);
    form.submit();
  });
}
</script>

<?php include 'includes/footer.php'; ?>
