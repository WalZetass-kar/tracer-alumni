<?php
/**
 * Admin Portal - Questionnaire Management (CRUD Questions & View Responses)
 */

require_once 'check_auth.php';
require_once '../config/Database.php';
require_once '../models/QuestionnaireModel.php';

use Models\QuestionnaireModel;

$questionnaireModel = new QuestionnaireModel();

// Handle Create / Update Question POST Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action === 'create' || $action === 'update') {
        verifyCsrfOrDie();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
        $text = trim($_POST['question_text'] ?? '');
        $type = trim($_POST['type'] ?? 'rating');

        if (!empty($text)) {
            $success = $questionnaireModel->saveQuestion($text, $type, $id);
            if ($success) {
                $msg = $id ? 'updated' : 'created';
                
                // Audit Logging
                if ($id) {
                    writeSystemLog("Edit Questionnaire Question", "Admin updated question: $text", $id);
                } else {
                    $newQId = $db->lastInsertId();
                    writeSystemLog("Create Questionnaire Question", "Admin created question: $text", $newQId);
                }
                
                header("Location: kuesioner.php?msg=$msg");
                exit;
            } else {
                $_SESSION['error'] = 'Gagal menyimpan pertanyaan. Silakan coba lagi.';
            }
        } else {
            $_SESSION['error'] = 'Pertanyaan wajib diisi.';
        }
    }
    
    // Handle Delete via POST
    if ($action === 'delete') {
        verifyCsrfOrDie();
        $id = (int) ($_POST['id'] ?? 0);
        
        // Retrieve question text for logging
        $stmtQ = $db->prepare("SELECT `question_text` FROM `questionnaire_questions` WHERE `id` = :id LIMIT 1");
        $stmtQ->execute(['id' => $id]);
        $text = $stmtQ->fetchColumn() ?: 'Unknown';
        
        $success = $questionnaireModel->deleteQuestion($id);
        if ($success) {
            // Audit Logging
            writeSystemLog("Delete Questionnaire Question", "Admin deleted question: $text", $id);
            
            header("Location: kuesioner.php?msg=deleted");
            exit;
        } else {
            $_SESSION['error'] = 'Gagal menghapus pertanyaan.';
        }
    }
}

// Fetch all questions and responses
$questions = $questionnaireModel->getAllQuestions();
$responses = $questionnaireModel->getAllResponses();

$groupedResponses = [];
foreach ($responses as $res) {
    $uId = $res['user_id'];
    if (!isset($groupedResponses[$uId])) {
        $groupedResponses[$uId] = [
            'name' => $res['name'],
            'email' => $res['email'],
            'program' => $res['program'],
            'angkatan' => $res['angkatan'],
            'updated_at' => $res['updated_at'],
            'answers' => []
        ];
    }
    $groupedResponses[$uId]['answers'][] = [
        'question_text' => $res['question_text'],
        'type' => $res['type'],
        'answer_value' => $res['answer_value']
    ];
}

$pageTitle = 'Kuesioner';
include 'includes/header.php';
?>

<div class="p-4">
  <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
    <h3 class="fw-bold mb-0 text-admin-primary">Kelola Kuesioner Alumni</h3>
    <button onclick="openCreateModal()" class="btn btn-primary d-flex align-items-center gap-2">
      <i class="bi bi-plus-lg"></i> Tambah Pertanyaan
    </button>
  </div>

  <?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <?php if ($_GET['msg'] === 'created'): ?>
      Pertanyaan kuesioner berhasil ditambahkan.
    <?php elseif ($_GET['msg'] === 'updated'): ?>
      Pertanyaan kuesioner berhasil diperbarui.
    <?php elseif ($_GET['msg'] === 'deleted'): ?>
      Pertanyaan kuesioner berhasil dihapus.
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <?php unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php endif; ?>

  <!-- Tab Selector -->
  <ul class="nav nav-tabs mb-4" id="kuesionerTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active fw-bold" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions-panel" type="button" role="tab" aria-controls="questions-panel" aria-selected="true">
        <i class="bi bi-question-circle me-1"></i> Daftar Pertanyaan
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-bold" id="responses-tab" data-bs-toggle="tab" data-bs-target="#responses-panel" type="button" role="tab" aria-controls="responses-panel" aria-selected="false">
        <i class="bi bi-chat-left-text me-1"></i> Respon Alumni (<?= count($groupedResponses) ?>)
      </button>
    </li>
  </ul>

  <div class="tab-content" id="kuesionerTabContent">
    
    <!-- Tab 1: Questions List -->
    <div class="tab-pane fade show active" id="questions-panel" role="tabpanel" aria-labelledby="questions-tab">
      <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th class="ps-4">No.</th>
                <th>Teks Pertanyaan</th>
                <th>Tipe Jawaban</th>
                <th class="pe-4 text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($questions)): ?>
              <tr>
                <td colspan="4" class="text-center py-5 text-muted">Belum ada pertanyaan kuesioner. Klik tombol tambah untuk memulai.</td>
              </tr>
              <?php else: 
                $no = 1;
                foreach ($questions as $q):
              ?>
              <tr>
                <td class="ps-4 text-secondary" style="font-size:13px;"><?= $no++ ?>.</td>
                <td class="fw-semibold text-dark" style="font-size:14px;"><?= htmlspecialchars($q['question_text']) ?></td>
                <td>
                  <?php if ($q['type'] === 'rating'): ?>
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">Penilaian (1-5)</span>
                  <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3">Teks Bebas</span>
                  <?php endif; ?>
                </td>
                <td class="pe-4 text-end">
                  <div class="d-inline-flex gap-2">
                    <button onclick='editQuestion(<?= json_encode($q) ?>)' class="btn btn-outline-primary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button onclick="deleteQuestion(<?= $q['id'] ?>, '<?= addslashes($q['question_text']) ?>')" class="btn btn-outline-danger btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <?php endforeach; 
              endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Tab 2: Alumni Responses (Grouped) -->
    <div class="tab-pane fade" id="responses-panel" role="tabpanel" aria-labelledby="responses-tab">
      <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
        <div class="table-responsive">
          <table class="table table-striped align-top mb-0">
            <thead>
              <tr>
                <th class="ps-4" style="width: 25%;">Alumni</th>
                <th style="width: 20%;">Prodi / Angkatan</th>
                <th style="width: 40%;">Jawaban Kuesioner</th>
                <th class="pe-4" style="width: 15%;">Waktu Mengisi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($groupedResponses)): ?>
              <tr>
                <td colspan="4" class="text-center py-5 text-muted">Belum ada respon yang dikirimkan oleh alumni.</td>
              </tr>
              <?php else: ?>
                <?php foreach ($groupedResponses as $uResponse): ?>
                <tr>
                  <td class="ps-4">
                    <div class="fw-bold text-dark" style="font-size:14px;"><?= htmlspecialchars($uResponse['name']) ?></div>
                    <div class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($uResponse['email']) ?></div>
                  </td>
                  <td style="font-size:13px; color:#4b5563;">
                    <?= htmlspecialchars($uResponse['program']) ?><br>
                    <span class="text-muted small" style="font-size:11px;">Angkatan <?= htmlspecialchars($uResponse['angkatan']) ?></span>
                  </td>
                  <td>
                    <div class="d-flex flex-column gap-2">
                      <?php foreach ($uResponse['answers'] as $ans): ?>
                        <div class="p-2 border-bottom border-light-subtle" style="font-size:12px;">
                          <div class="fw-semibold text-secondary mb-1"><?= htmlspecialchars($ans['question_text']) ?></div>
                          <div>
                            <?php if ($ans['type'] === 'rating'): ?>
                              <span class="badge bg-warning text-dark fw-bold rounded-pill px-2" style="font-size: 10px;"><?= (int)$ans['answer_value'] ?> / 5</span>
                              <span class="text-warning ms-1" style="font-size: 11px;"><?php for ($s = 1; $s <= 5; $s++): ?><i class="bi <?= ($s <= (int)$ans['answer_value']) ? 'bi-star-fill' : 'bi-star' ?>"></i><?php endfor; ?></span>
                            <?php else: ?>
                              <div class="text-dark p-2 border-start border-3 ps-2" style="background:#f8fafc; border-radius:4px; border-left-color: #1e3a8a !important; white-space:pre-line;"><?= htmlspecialchars($ans['answer_value']) ?></div>
                            <?php endif; ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </td>
                  <td class="pe-4 text-muted small" style="font-size:11px;"><?= date('d M Y, H:i', strtotime($uResponse['updated_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Add / Edit Modal (Bootstrap) -->
<div class="modal fade" id="question-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <form method="POST">
        <?= getCsrfTokenInput() ?>
        <div class="modal-header border-0 pb-0 justify-content-between">
          <h5 class="modal-title fw-bold text-admin-primary" id="modal-title">Tambah Pertanyaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <input type="hidden" name="action" id="form-action" value="create">
          <input type="hidden" name="id" id="question-id">
          
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">Teks Pertanyaan</label>
            <input type="text" name="question_text" id="question-text" required placeholder="Tuliskan pertanyaan baru..." class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">Tipe Jawaban</label>
            <select name="type" id="question-type" class="form-select">
              <option value="rating">Penilaian Skala Bintang (1 - 5)</option>
              <option value="text">Jawaban Teks Bebas</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let bsQuestionModal;
document.addEventListener('DOMContentLoaded', () => {
  bsQuestionModal = new bootstrap.Modal(document.getElementById('question-modal'));
});

function openCreateModal() {
  document.getElementById('modal-title').textContent = 'Tambah Pertanyaan';
  document.getElementById('form-action').value = 'create';
  document.getElementById('question-id').value = '';
  document.getElementById('question-text').value = '';
  document.getElementById('question-type').value = 'rating';
  
  bsQuestionModal.show();
}

function editQuestion(q) {
  document.getElementById('modal-title').textContent = 'Edit Pertanyaan';
  document.getElementById('form-action').value = 'update';
  document.getElementById('question-id').value = q.id;
  document.getElementById('question-text').value = q.question_text;
  document.getElementById('question-type').value = q.type;
  
  bsQuestionModal.show();
}

function deleteQuestion(id, text) {
  if (confirm(`Apakah Anda yakin ingin menghapus pertanyaan "${text}"?\nSemua respon jawaban alumni terkait pertanyaan ini juga akan terhapus secara permanen.`)) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'kuesioner.php';
    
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
