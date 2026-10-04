<?php
/**
 * Admin Portal - Questionnaire Management (CRUD Questions & View Responses)
 */

require_once 'check_auth.php';
require_once '../config/Database.php';
require_once '../models/QuestionnaireModel.php';

use Config\Database;
use Models\QuestionnaireModel;

$db = Database::getConnection();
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
$tracerResponses = $questionnaireModel->getAllTracerKuesionerResponses();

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

<div class="p-3 p-md-4">
  <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary">Kelola Kuesioner Alumni</h3>
      <p class="text-muted small mb-0">Pertanyaan evaluasi dan respon umpan balik alumni</p>
    </div>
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

  <!-- Tab Selector (Smooth Horizontal Scroll on Mobile) -->
  <ul class="nav nav-tabs mb-4 flex-nowrap overflow-x-auto no-scrollbar" id="kuesionerTab" role="tablist">
    <li class="nav-item flex-shrink-0" role="presentation">
      <button class="nav-link active fw-bold" id="tracer-tab" data-bs-toggle="tab" data-bs-target="#tracer-panel" type="button" role="tab" aria-controls="tracer-panel" aria-selected="true">
        <i class="bi bi-mortarboard-fill me-1"></i> Tracer Study Dikti (<?= count($tracerResponses) ?>)
      </button>
    </li>
    <li class="nav-item flex-shrink-0" role="presentation">
      <button class="nav-link fw-bold" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions-panel" type="button" role="tab" aria-controls="questions-panel" aria-selected="false">
        <i class="bi bi-question-circle me-1"></i> Pertanyaan Tambahan
      </button>
    </li>
    <li class="nav-item flex-shrink-0" role="presentation">
      <button class="nav-link fw-bold" id="responses-tab" data-bs-toggle="tab" data-bs-target="#responses-panel" type="button" role="tab" aria-controls="responses-panel" aria-selected="false">
        <i class="bi bi-chat-left-text me-1"></i> Respon Tambahan (<?= count($groupedResponses) ?>)
      </button>
    </li>
  </ul>

  <div class="tab-content" id="kuesionerTabContent">
    
    <!-- Tab 1: Tracer Study Dikti Responses -->
    <div class="tab-pane fade show active" id="tracer-panel" role="tabpanel" aria-labelledby="tracer-tab">
      <div class="card border border-light-subtle shadow-sm overflow-hidden" style="border-radius:16px;">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-4">Alumni</th>
                <th>NIM / Prodi</th>
                <th>Status Karir Saat Ini</th>
                <th>Tempat Kerja / Lanjut Studi</th>
                <th>Kelengkapan</th>
                <th>Waktu Pengisian</th>
                <th class="pe-4 text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($tracerResponses)): ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">Belum ada alumni yang mengisi kuesioner Tracer Study Dikti.</td>
              </tr>
              <?php else: ?>
                <?php foreach ($tracerResponses as $tr): 
                  $idData = json_decode($tr['identitas'], true) ?: [];
                  $ansData = json_decode($tr['answers'], true) ?: [];
                  $status = $ansData['status_saat_ini'] ?? 'Belum diisi';
                  $workOrStudy = $ansData['nama_perusahaan'] ?? $ansData['studi_lanjut_perguruan_tinggi'] ?? '-';
                  $percent = (int)($tr['completion_percent'] ?? 100);
                ?>
                <tr>
                  <td class="ps-4">
                    <div class="fw-bold text-dark" style="font-size:14px;"><?= htmlspecialchars($tr['name']) ?></div>
                    <div class="text-muted small" style="font-size:11px;"><?= htmlspecialchars($tr['email']) ?></div>
                  </td>
                  <td>
                    <span class="badge bg-light text-secondary border"><?= htmlspecialchars($idData['nim'] ?? $tr['nim'] ?? '-') ?></span><br>
                    <span class="small text-muted"><?= htmlspecialchars($idData['kode_prodi'] ?? $tr['program'] ?? '-') ?></span>
                  </td>
                  <td>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 11.5px;">
                      <?= htmlspecialchars($status) ?>
                    </span>
                  </td>
                  <td class="small fw-semibold text-dark">
                    <?= htmlspecialchars($workOrStudy) ?>
                    <?php if (!empty($ansData['jabatan'])): ?>
                      <div class="text-muted fw-normal" style="font-size: 11px;"><?= htmlspecialchars($ansData['jabatan']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge bg-success text-white rounded-pill px-2 py-0.5" style="font-size: 10px;"><?= $percent ?>% Lengkap</span>
                  </td>
                  <td class="text-muted small" style="font-size:11px;"><?= date('d M Y, H:i', strtotime($tr['updated_at'])) ?></td>
                  <td class="pe-4 text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick='showTracerDetail(<?= htmlspecialchars(json_encode($tr, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP), ENT_QUOTES, 'UTF-8') ?>)'>
                      <i class="bi bi-eye me-1"></i> Detail
                    </button>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Tab 2: Additional Questions List -->
    <div class="tab-pane fade" id="questions-panel" role="tabpanel" aria-labelledby="questions-tab">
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
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <form method="POST">
        <?= getCsrfTokenInput() ?>
        <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
          <h5 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
            <i class="bi bi-question-circle-fill text-primary"></i>
            <span id="modal-title">Tambah Pertanyaan</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-4">
          <input type="hidden" name="action" id="form-action" value="create">
          <input type="hidden" name="id" id="question-id">
          
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">Teks Pertanyaan</label>
            <input type="text" name="question_text" id="question-text" required placeholder="Tuliskan pertanyaan baru..." class="form-control" style="border-radius:10px;">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">Tipe Jawaban</label>
            <select name="type" id="question-type" class="form-select" style="border-radius:10px;">
              <option value="rating">Penilaian Skala Bintang (1 - 5)</option>
              <option value="text">Jawaban Teks Bebas</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm" style="border-radius:10px; background:#0f2460; border-color:#0f2460;"><i class="bi bi-save me-1"></i>Simpan Pertanyaan</button>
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
  appConfirm({
    title: 'Hapus Pertanyaan Kuesioner',
    message: `Apakah Anda yakin ingin menghapus pertanyaan "${text}"? Semua respon jawaban alumni terkait pertanyaan ini juga akan terhapus secara permanen.`,
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus Pertanyaan',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (!confirmed) return;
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
  });
}

// ── Tracer Study Detail Modal Viewer ────────────────────────
let bsTracerDetailModal = null;

function showTracerDetail(tr) {
  if (!bsTracerDetailModal) {
    const el = document.getElementById('tracer-detail-modal');
    if (el) bsTracerDetailModal = new bootstrap.Modal(el);
  }

  const idData = typeof tr.identitas === 'string' ? JSON.parse(tr.identitas || '{}') : (tr.identitas || {});
  const ans = typeof tr.answers === 'string' ? JSON.parse(tr.answers || '{}') : (tr.answers || {});

  document.getElementById('td-alumni-name').textContent = tr.name || '-';
  document.getElementById('td-alumni-meta').textContent = `${idData.nim || tr.nim || '-'} • ${idData.kode_prodi || tr.program || '-'} (Lulus ${idData.tahun_lulus || tr.angkatan || '-'})`;

  // Identitas
  document.getElementById('td-nim').textContent = idData.nim || tr.nim || '-';
  document.getElementById('td-kode-pt').textContent = idData.kode_pt || '-';
  document.getElementById('td-tahun-lulus').textContent = idData.tahun_lulus || '-';
  document.getElementById('td-prodi').textContent = idData.kode_prodi || tr.program || '-';
  document.getElementById('td-email').textContent = idData.email || tr.email || '-';
  document.getElementById('td-telp').textContent = idData.telp || '-';
  document.getElementById('td-nik').textContent = idData.nik || '-';
  document.getElementById('td-npwp').textContent = idData.npwp || '-';
  document.getElementById('td-wilayah').textContent = `${idData.kabupaten || '-'}, ${idData.provinsi || '-'}`;

  // Pertanyaan 1 - 20
  document.getElementById('td-q1').textContent = ans.status_saat_ini || '-';
  document.getElementById('td-q2').textContent = ans.dapat_kerja_6_bulan || '-';
  document.getElementById('td-q3-lama').textContent = ans.lama_dapat_kerja ? `${ans.lama_dapat_kerja} Bulan` : '-';
  document.getElementById('td-q3-gaji').textContent = ans.pendapatan_per_bulan ? `Rp ${Number(ans.pendapatan_per_bulan).toLocaleString()}` : '-';

  document.getElementById('td-q4-jenis').textContent = ans.jenis_perusahaan || '-';
  document.getElementById('td-q5-nama').textContent = ans.nama_perusahaan || '-';
  document.getElementById('td-q6-posisi').textContent = ans.jabatan || '-';
  document.getElementById('td-q7-tingkat').textContent = ans.tingkat_tempat_kerja || '-';

  document.getElementById('td-q8-biaya').textContent = ans.studi_lanjut_sumber_biaya || '-';
  document.getElementById('td-q8-pt').textContent = ans.studi_lanjut_perguruan_tinggi || '-';
  document.getElementById('td-q8-prodi').textContent = ans.studi_lanjut_prodi || '-';
  document.getElementById('td-q8-tgl').textContent = ans.studi_lanjut_tanggal_masuk || '-';

  document.getElementById('td-q9-dana').textContent = ans.sumber_dana_kuliah || '-';
  document.getElementById('td-q10-erat').textContent = ans.hubungan_bidang_studi || '-';
  document.getElementById('td-q11-sesuai').textContent = ans.tingkat_pendidikan_sesuai || '-';

  document.getElementById('td-q14-kapan').textContent = ans.kapan_mulai_cari_kerja || '-';
  
  const caraList = Array.isArray(ans.cara_cari_kerja) ? ans.cara_cari_kerja : [];
  document.getElementById('td-q15-cara').innerHTML = caraList.length ? caraList.map(c => `<li>${c}</li>`).join('') : '-';

  document.getElementById('td-q16-lamaran').textContent = ans.jumlah_lamaran ? `${ans.jumlah_lamaran} berkas` : '-';
  document.getElementById('td-q17-respon').textContent = ans.jumlah_respon ? `${ans.jumlah_respon} respon` : '-';
  document.getElementById('td-q18-wawancara').textContent = ans.jumlah_wawancara ? `${ans.jumlah_wawancara} kali` : '-';
  document.getElementById('td-q19-status').textContent = ans.status_pencarian_kerja || '-';

  const alasanList = Array.isArray(ans.alasan_tidak_sesuai) ? ans.alasan_tidak_sesuai : [];
  let alasanHtml = alasanList.length ? alasanList.map(a => `<li>${a}</li>`).join('') : '<em>Tidak ada / sudah sesuai</em>';
  if (ans.alasan_lainnya) {
    alasanHtml += `<div class="mt-2 text-muted small"><strong>Catatan Lain:</strong> ${ans.alasan_lainnya}</div>`;
  }
  document.getElementById('td-q20-alasan').innerHTML = alasanHtml;

  // Kompetensi Matrix
  const komp = ans.kompetensi || {};
  const kompKeys = {
    etika: 'Etika & Integritas',
    keahlian: 'Keahlian Bidang Ilmu',
    binggris: 'Bahasa Inggris / Asing',
    tekno_info: 'Teknologi Informasi'
  };
  let kompHtml = '';
  for (const [k, lbl] of Object.entries(kompKeys)) {
    const valA = komp[k]?.a || '-';
    const valB = komp[k]?.b || '-';
    kompHtml += `<tr><td class="text-start">${lbl}</td><td><span class="badge bg-primary text-white">${valA} / 5</span></td><td><span class="badge bg-success text-white">${valB} / 5</span></td></tr>`;
  }
  document.getElementById('td-kompetensi-tbody').innerHTML = kompHtml;

  if (bsTracerDetailModal) bsTracerDetailModal.show();
}
</script>

<!-- Tracer Study Detail Modal -->
<div class="modal fade" id="tracer-detail-modal" tabindex="-1" aria-labelledby="tracerDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <div>
          <h5 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2" id="td-alumni-name" style="font-size:16px;">
            <i class="bi bi-file-earmark-text-fill text-primary"></i> Detail Tracer Study Alumni
          </h5>
          <span class="text-muted small" id="td-alumni-meta"></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body p-4" style="font-size: 13px;">
        <!-- Identitas Card -->
        <div class="card border border-light-subtle shadow-sm p-3 mb-4 rounded-3 bg-light bg-opacity-50">
          <h6 class="fw-bold text-admin-primary mb-2 border-bottom pb-2"><i class="bi bi-person-lines-fill me-1"></i> Identitas Alumni</h6>
          <div class="row g-2">
            <div class="col-6 col-md-3"><strong>NIM:</strong> <span id="td-nim"></span></div>
            <div class="col-6 col-md-3"><strong>Kode PT:</strong> <span id="td-kode-pt"></span></div>
            <div class="col-6 col-md-3"><strong>Tahun Lulus:</strong> <span id="td-tahun-lulus"></span></div>
            <div class="col-6 col-md-3"><strong>Prodi:</strong> <span id="td-prodi"></span></div>
            <div class="col-6 col-md-4"><strong>Email:</strong> <span id="td-email"></span></div>
            <div class="col-6 col-md-4"><strong>No. Telp / WA:</strong> <span id="td-telp"></span></div>
            <div class="col-6 col-md-4"><strong>NIK:</strong> <span id="td-nik"></span></div>
            <div class="col-6 col-md-4"><strong>NPWP:</strong> <span id="td-npwp"></span></div>
            <div class="col-12 col-md-8"><strong>Domisili:</strong> <span id="td-wilayah"></span></div>
          </div>
        </div>

        <!-- Jawaban Kuesioner Wajib -->
        <div class="card border border-light-subtle shadow-sm p-3 mb-4 rounded-3">
          <h6 class="fw-bold text-admin-primary mb-3 border-bottom pb-2"><i class="bi bi-card-checklist me-1"></i> Status Pekerjaan & Karir</h6>
          
          <div class="mb-3">
            <div class="text-muted small fw-bold">1. Status Saat Ini:</div>
            <div class="fw-semibold text-primary" id="td-q1"></div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-4"><strong>≤ 6 Bulan Dapat Kerja:</strong> <span id="td-q2"></span></div>
            <div class="col-md-4"><strong>Masa Tunggu Kerja:</strong> <span id="td-q3-lama"></span></div>
            <div class="col-md-4"><strong>Pendapatan Rata-rata:</strong> <span id="td-q3-gaji" class="text-success fw-bold"></span></div>
          </div>

          <div class="row g-2 mb-3 p-2 bg-light rounded-3">
            <div class="col-md-6"><strong>Jenis Perusahaan:</strong> <span id="td-q4-jenis"></span></div>
            <div class="col-md-6"><strong>Nama Perusahaan:</strong> <span id="td-q5-nama" class="fw-bold"></span></div>
            <div class="col-md-6"><strong>Jabatan / Posisi:</strong> <span id="td-q6-posisi"></span></div>
            <div class="col-md-6"><strong>Tingkat Tempat Kerja:</strong> <span id="td-q7-tingkat"></span></div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-12"><strong>Studi Lanjut:</strong></div>
            <div class="col-md-3">Sumber Biaya: <span id="td-q8-biaya"></span></div>
            <div class="col-md-3">Kampus: <span id="td-q8-pt"></span></div>
            <div class="col-md-3">Prodi: <span id="td-q8-prodi"></span></div>
            <div class="col-md-3">Tgl Masuk: <span id="td-q8-tgl"></span></div>
          </div>

          <div class="row g-2">
            <div class="col-md-4"><strong>Sumber Dana Kuliah:</strong> <span id="td-q9-dana"></span></div>
            <div class="col-md-4"><strong>Hubungan Bidang Studi:</strong> <span id="td-q10-erat" class="badge bg-info-subtle text-info border"></span></div>
            <div class="col-md-4"><strong>Kesesuaian Pendidikan:</strong> <span id="td-q11-sesuai"></span></div>
          </div>
        </div>

        <!-- Kompetensi Lulusan -->
        <div class="card border border-light-subtle shadow-sm p-3 mb-4 rounded-3">
          <h6 class="fw-bold text-admin-primary mb-2 border-bottom pb-2"><i class="bi bi-bar-chart-fill me-1"></i> 12. Kompetensi Lulusan</h6>
          <table class="table table-sm table-bordered text-center align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-start">Aspek Kompetensi</th>
                <th>A - Penguasaan Lulus</th>
                <th>B - Kebutuhan Industri</th>
              </tr>
            </thead>
            <tbody id="td-kompetensi-tbody"></tbody>
          </table>
        </div>

        <!-- Aktivitas Pencarian Kerja -->
        <div class="card border border-light-subtle shadow-sm p-3 rounded-3">
          <h6 class="fw-bold text-admin-primary mb-3 border-bottom pb-2"><i class="bi bi-briefcase-fill me-1"></i> Aktivitas Pencarian Kerja</h6>
          
          <div class="mb-2"><strong>14. Waktu Mulai Mencari:</strong> <span id="td-q14-kapan"></span></div>
          
          <div class="mb-3">
            <strong>15. Cara Mencari Pekerjaan:</strong>
            <ul id="td-q15-cara" class="mb-0 ps-3"></ul>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-4"><strong>Lamaran Terkirim:</strong> <span id="td-q16-lamaran"></span></div>
            <div class="col-md-4"><strong>Respon Perusahaan:</strong> <span id="td-q17-respon"></span></div>
            <div class="col-md-4"><strong>Wawancara Dihadiri:</strong> <span id="td-q18-wawancara"></span></div>
          </div>

          <div class="mb-3">
            <strong>19. Status Pencarian Kerja:</strong> <span id="td-q19-status" class="fw-bold"></span>
          </div>

          <div>
            <strong>20. Alasan Mengambil Pekerjaan Tidak Sesuai:</strong>
            <ul id="td-q20-alasan" class="mb-0 ps-3"></ul>
          </div>
        </div>

      </div>

      <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end">
        <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal" style="border-radius:8px;">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

