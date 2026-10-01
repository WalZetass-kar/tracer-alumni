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
        $id = $_POST['id'] ?? null;
        $title = trim($_POST['title']);
        $company = trim($_POST['company']);
        $location = trim($_POST['location']);
        $salary = trim($_POST['salary']);
        $type = trim($_POST['type']);
        $description = trim($_POST['description']);
        
        if ($id) {
            // Update
            $stmt = $db->prepare("UPDATE `jobs` SET `title` = :title, `company` = :company, `location` = :location, `salary` = :salary, `type` = :type, `description` = :description WHERE `id` = :id");
            $stmt->execute([
                'title' => $title,
                'company' => $company,
                'location' => $location,
                'salary' => $salary,
                'type' => $type,
                'description' => $description,
                'id' => $id
            ]);
            
            // Audit Logging
            writeSystemLog("Edit Job", "Admin updated job opening: $title at $company", $id);
            
            $msg = 'updated';
        } else {
            // Create
            $stmt = $db->prepare("INSERT INTO `jobs` (`title`, `company`, `location`, `salary`, `type`, `description`) VALUES (:title, :company, :location, :salary, :type, :description)");
            $stmt->execute([
                'title' => $title,
                'company' => $company,
                'location' => $location,
                'salary' => $salary,
                'type' => $type,
                'description' => $description
            ]);
            $newJobId = (int)$db->lastInsertId();
            
            require_once '../models/NotificationModel.php';
            $notif = new \Models\NotificationModel();
            $notif->broadcastNotification('Lowongan: ' . $title, $company . ' (' . $location . ')', 'job', $newJobId);
            
            // Audit Logging
            writeSystemLog("Create Job", "Admin created job opening: $title at $company", $newJobId);
            
            $msg = 'created';
        }
        
        header("Location: lowongan.php?msg=$msg");
        exit;
    }

    // Handle Delete via POST
    if ($_POST['action'] === 'delete') {
        verifyCsrfOrDie();
        $id = (int) ($_POST['id'] ?? 0);
        
        // Retrieve title and company for logging
        $stmtJob = $db->prepare("SELECT `title`, `company` FROM `jobs` WHERE `id` = :id LIMIT 1");
        $stmtJob->execute(['id' => $id]);
        $job = $stmtJob->fetch();
        $title = $job ? $job['title'] : 'Unknown';
        
        $stmt = $db->prepare("DELETE FROM `jobs` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);
        
        // Audit Logging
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

<div class="p-4">
  <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
    <h3 class="fw-bold mb-0 text-admin-primary">Kelola Lowongan Kerja</h3>
    <button onclick="openCreateModal()" class="btn btn-primary d-flex align-items-center gap-2">
      <i class="bi bi-plus-lg"></i> Tambah Lowongan
    </button>
  </div>

  <?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <?php if ($_GET['msg'] === 'created'): ?>
      Lowongan berhasil ditambahkan.
    <?php elseif ($_GET['msg'] === 'updated'): ?>
      Lowongan berhasil diperbarui.
    <?php elseif ($_GET['msg'] === 'deleted'): ?>
      Lowongan berhasil dihapus.
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php endif; ?>

  <!-- Jobs List -->
  <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
    <div class="list-group list-group-flush">
      <?php if (empty($allJobs)): ?>
      <div class="list-group-item text-center py-5 text-muted">Belum ada data lowongan kerja.</div>
      <?php else: ?>
        <?php foreach ($allJobs as $job): ?>
        <div class="list-group-item p-4 hover:bg-light transition">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div class="flex-grow-1 min-w-0">
              <h5 class="fw-bold mb-1" style="color:#1e3a8a;"><?= htmlspecialchars($job['title']) ?></h5>
              <p class="text-secondary small mb-2"><?= htmlspecialchars($job['company']) ?></p>
              <div class="d-flex flex-wrap gap-2 text-muted" style="font-size:12px;">
                <span class="d-flex align-items-center gap-1"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($job['location']) ?></span>
                <span class="d-flex align-items-center gap-1"><i class="bi bi-cash-stack"></i> <?= htmlspecialchars($job['salary']) ?></span>
                <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= htmlspecialchars($job['type']) ?></span>
              </div>
              <p class="text-muted small mt-2 mb-0" style="font-size:11px;">Diterbitkan pada <?= date('d M Y, H:i', strtotime($job['created_at'])) ?></p>
            </div>
            <div class="d-flex gap-2">
              <button onclick='editJob(<?= json_encode($job) ?>)' class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-pencil"></i> Edit
              </button>
              <button onclick="deleteJob(<?= $job['id'] ?>, '<?= addslashes($job['title']) ?>')" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Create/Edit Modal (Bootstrap) -->
<div class="modal fade" id="job-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form method="POST" class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden;">
      <?= getCsrfTokenInput() ?>
      <div class="modal-header border-0 pb-0 justify-content-between">
        <h5 class="modal-title fw-bold text-admin-primary" id="modal-title">Tambah Lowongan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="action" id="form-action" value="create">
        <input type="hidden" name="id" id="job-id">
        
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Posisi / Jabatan</label>
            <input type="text" name="title" id="job-title" required class="form-control">
          </div>
          
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Perusahaan</label>
            <input type="text" name="company" id="job-company" required class="form-control">
          </div>
          
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Lokasi</label>
            <input type="text" name="location" id="job-location" required class="form-control">
          </div>
          
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Rentang Gaji</label>
            <input type="text" name="salary" id="job-salary" required placeholder="e.g., 5-8 juta" class="form-control">
          </div>
          
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">Tipe Pekerjaan</label>
            <select name="type" id="job-type" required class="form-select">
              <option value="Full Time">Full Time</option>
              <option value="Part Time">Part Time</option>
              <option value="Contract">Contract</option>
              <option value="Freelance">Freelance</option>
              <option value="Internship">Internship</option>
            </select>
          </div>
          
          <div class="col-12">
            <label class="form-label fw-semibold small text-muted">Deskripsi & Persyaratan</label>
            <textarea name="description" id="job-description" rows="8" required class="form-control"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary px-4">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
let bsJobModal;
document.addEventListener('DOMContentLoaded', () => {
  bsJobModal = new bootstrap.Modal(document.getElementById('job-modal'));
});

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
  document.getElementById('job-description').value = job.description;
  
  bsJobModal.show();
}

function deleteJob(id, title) {
  if (confirm(`Apakah Anda yakin ingin menghapus lowongan "${title}"?`)) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'lowongan.php';
    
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
  }
}
</script>

<?php include 'includes/footer.php'; ?>
