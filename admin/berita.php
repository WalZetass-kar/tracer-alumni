<?php
/**
 * Admin Portal - Manajemen Berita Kampus
 * Fitur Tambah, Edit, Hapus Berita untuk Landing Page
 */

require_once 'check_auth.php';
require_once '../config/Database.php';

$db = \Config\Database::getConnection();

// Handle Create / Update
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create' || $_POST['action'] === 'update') {
        verifyCsrfOrDie();
        $id          = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $imageUrl    = trim($_POST['image_url'] ?? '');

        // Validasi input wajib
        if (empty($title) || empty($description) || empty($content)) {
            header("Location: berita.php?error=empty_fields");
            exit;
        }

        // Handle image upload jika ada file baru diunggah
        $finalImage = $imageUrl;
        if (!empty($_POST['existing_image'])) {
            $finalImage = $_POST['existing_image'];
        }

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image_file'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (in_array($file['type'], $allowedTypes) && $file['size'] <= 5 * 1024 * 1024) {
                $uploadDir = dirname(__DIR__) . '/uploads/news/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $fileName = 'news_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
                    $finalImage = 'uploads/news/' . $fileName;
                }
            }
        } elseif (!empty($imageUrl)) {
            $finalImage = $imageUrl;
        }

        if ($id) {
            $stmt = $db->prepare("UPDATE `news` SET `title` = :title, `description` = :description, `content` = :content, `image` = :image WHERE `id` = :id");
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'content'     => $content,
                'image'       => $finalImage,
                'id'          => $id
            ]);
            writeSystemLog("Edit Berita", "Admin memperbarui berita: $title", $id);
            $msg = 'updated';
        } else {
            $stmt = $db->prepare("INSERT INTO `news` (`title`, `description`, `content`, `image`, `created_at`) VALUES (:title, :description, :content, :image, NOW())");
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'content'     => $content,
                'image'       => $finalImage
            ]);
            $newId = (int)$db->lastInsertId();
            writeSystemLog("Tambah Berita", "Admin menambahkan berita baru: $title", $newId);
            $msg = 'created';
        }

        header("Location: berita.php?msg=$msg");
        exit;
    }

    // Handle Delete
    if ($_POST['action'] === 'delete') {
        verifyCsrfOrDie();
        $id = (int)($_POST['id'] ?? 0);
        $stmtNews = $db->prepare("SELECT `title`, `image` FROM `news` WHERE `id` = :id LIMIT 1");
        $stmtNews->execute(['id' => $id]);
        $news = $stmtNews->fetch();
        $title = $news ? $news['title'] : 'Berita';

        // Hapus file gambar fisik jika berada di folder uploads
        if ($news && !empty($news['image']) && strpos($news['image'], 'uploads/news/') === 0) {
            $filePath = dirname(__DIR__) . '/' . $news['image'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $stmt = $db->prepare("DELETE FROM `news` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);
        writeSystemLog("Hapus Berita", "Admin menghapus berita: $title", $id);

        header("Location: berita.php?msg=deleted");
        exit;
    }
}

// Fetch all news
$stmt = $db->query("SELECT * FROM `news` ORDER BY `created_at` DESC");
$allNews = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalNews = count($allNews);

$pageTitle = 'Berita Kampus';
include 'includes/header.php';
?>

<!-- ══ Page Header & Actions ══ -->
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="color:#1e3a8a;">Manajemen Berita Kampus</h4>
    <p class="text-muted mb-0" style="font-size:13px;">Kelola publikasi informasi, pengumuman, dan artikel almamater yang tampil di landing page.</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <a href="../home.php#berita" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2" style="font-size:13px;">
      <i class="bi bi-box-arrow-up-right me-1.5"></i> Lihat di Landing Page
    </a>
    <button type="button" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#newsModal" onclick="openAddModal()">
      <i class="bi bi-plus-lg me-1.5"></i> Tambah Berita Baru
    </button>
  </div>
</div>

<!-- Alert Notifikasi -->
<?php if (isset($_GET['msg'])): ?>
  <?php if ($_GET['msg'] === 'created'): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> Berita baru berhasil ditambahkan dan langsung tampil di landing page.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php elseif ($_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> Perubahan data berita berhasil disimpan.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php elseif ($_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-info alert-dismissible fade show rounded-3 mb-4" role="alert">
      <i class="bi bi-trash-fill me-2"></i> Berita berhasil dihapus dari sistem.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'empty_fields'): ?>
  <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i> Judul, ringkasan, dan isi berita wajib diisi.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- ══ Stat Card ══ -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-md-4">
    <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
      <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#eff6ff;color:#1e3a8a;">
          <i class="bi bi-newspaper fs-4"></i>
        </div>
        <div>
          <div class="text-muted" style="font-size:12px;">Total Berita Terpublikasi</div>
          <div class="fw-bold fs-4" style="color:#0f2460; line-height:1.2;"><?= number_format($totalNews) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ══ News List Card ══ -->
<div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
    <div class="fw-bold" style="font-size:15px; color:#1e3a8a;">
      <i class="bi bi-list-ul me-1.5"></i> Daftar Berita &amp; Artikel
    </div>
    <span class="badge bg-light text-secondary border px-2.5 py-1.5" style="font-size:12px;">
      <?= $totalNews ?> Berita Tersedia
    </span>
  </div>

  <div class="card-body p-0">
    <?php if (empty($allNews)): ?>
      <div class="text-center py-5">
        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
          <i class="bi bi-newspaper fs-2 text-muted"></i>
        </div>
        <h6 class="fw-bold text-secondary">Belum ada berita yang dipublikasikan</h6>
        <p class="text-muted small mb-3">Klik tombol di bawah untuk membuat publikasi berita almamater pertama.</p>
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3 py-2" data-bs-toggle="modal" data-bs-target="#newsModal" onclick="openAddModal()">
          <i class="bi bi-plus-lg me-1"></i> Buat Berita Sekarang
        </button>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:13.5px;">
          <thead class="table-light">
            <tr>
              <th style="width: 70px;" class="text-center">No</th>
              <th style="width: 110px;">Gambar</th>
              <th>Judul Berita &amp; Ringkasan</th>
              <th style="width: 160px;">Tanggal Terbit</th>
              <th style="width: 140px;" class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($allNews as $news): ?>
              <?php
                $imgSrc = htmlspecialchars($news['image'] ?? '');
                if (!empty($imgSrc) && strpos($imgSrc, 'http') !== 0) {
                    $imgSrc = '../' . $imgSrc;
                }
              ?>
              <tr>
                <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                <td>
                  <?php if (!empty($imgSrc)): ?>
                    <img src="<?= $imgSrc ?>" alt="Thumbnail" class="rounded-3 border object-fit-cover shadow-sm" style="width:80px; height:52px;" onerror="this.onerror=null; this.src='https://placehold.co/120x80/e2e8f0/64748b?text=No+Image';">
                  <?php else: ?>
                    <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center text-muted" style="width:80px; height:52px; font-size:11px;">
                      <i class="bi bi-image"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="fw-bold text-dark mb-1" style="font-size:14.5px;">
                    <?= htmlspecialchars($news['title']) ?>
                  </div>
                  <div class="text-muted" style="font-size:12.5px; line-height:1.4; max-width:620px;">
                    <?= htmlspecialchars(mb_strimwidth($news['description'], 0, 130, '...')) ?>
                  </div>
                </td>
                <td>
                  <div class="text-secondary fw-semibold">
                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                    <?= date('d M Y', strtotime($news['created_at'])) ?>
                  </div>
                  <div class="text-muted small">
                    <?= date('H:i', strtotime($news['created_at'])) ?> WIB
                  </div>
                </td>
                <td class="text-center">
                  <div class="d-flex align-items-center justify-content-center gap-1.5">
                    <button type="button" class="btn btn-light btn-sm rounded-2 text-primary border" title="Edit Berita" onclick='editNews(<?= json_encode($news, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-light btn-sm rounded-2 text-danger border" title="Hapus Berita" onclick="deleteNews(<?= (int)$news['id'] ?>, '<?= htmlspecialchars(addslashes($news['title'])) ?>')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ══ Modal Tambah / Edit Berita ══ -->
<div class="modal fade" id="newsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form method="POST" action="berita.php" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <?= getCsrfTokenInput() ?>
      <input type="hidden" name="action" id="form-action" value="create">
      <input type="hidden" name="id" id="news-id" value="">
      <input type="hidden" name="existing_image" id="existing-image" value="">

      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white flex-shrink-0">
        <h5 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:16px;">
          <i class="bi bi-newspaper text-primary"></i>
          <span id="modal-title">Tambah Berita Baru</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body p-4" style="overflow-y:auto; -webkit-overflow-scrolling:touch; overscroll-behavior:contain; max-height:calc(85vh - 130px);">
        <!-- Judul Berita -->
        <div class="mb-3">
          <label for="news-title" class="form-label fw-semibold" style="font-size:13px;">Judul Berita <span class="text-danger">*</span></label>
          <input type="text" class="form-control rounded-3" id="news-title" name="title" placeholder="Contoh: Wisuda Periode Semester Genap 2026" required>
        </div>

        <!-- Ringkasan / Deskripsi Singkat -->
        <div class="mb-3">
          <label for="news-description" class="form-label fw-semibold" style="font-size:13px;">Ringkasan Singkat (Lead Text) <span class="text-danger">*</span></label>
          <textarea class="form-control rounded-3" id="news-description" name="description" rows="2" placeholder="Deskripsi singkat yang tampil pada kartu berita di halaman utama (1-2 kalimat)..." required></textarea>
          <div class="text-muted" style="font-size:11.5px; margin-top:3px;">Ringkasan ini akan tampil pada cuplikan berita di landing page.</div>
        </div>

        <!-- Isi Berita Lengkap -->
        <div class="mb-3">
          <label for="news-content" class="form-label fw-semibold" style="font-size:13px;">Isi Lengkap Berita <span class="text-danger">*</span></label>
          <textarea class="form-control rounded-3" id="news-content" name="content" rows="6" placeholder="Tuliskan isi berita, detail pengumuman, atau artikel secara menyeluruh..." required></textarea>
        </div>

        <!-- Upload Gambar / URL Gambar -->
        <div class="row g-3 mb-2">
          <div class="col-md-6">
            <label for="news-image-file" class="form-label fw-semibold" style="font-size:13px;">Unggah File Gambar</label>
            <input type="file" class="form-control rounded-3" id="news-image-file" name="image_file" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="previewSelectedImage(this)">
            <div class="text-muted" style="font-size:11px; margin-top:3px;">JPG, PNG, WEBP (Maksimal 5MB)</div>
          </div>
          <div class="col-md-6">
            <label for="news-image-url" class="form-label fw-semibold" style="font-size:13px;">Atau Menggunakan URL Gambar Eksternal</label>
            <input type="url" class="form-control rounded-3" id="news-image-url" name="image_url" placeholder="https://domain.com/gambar.jpg" oninput="previewUrlImage(this.value)">
            <div class="text-muted" style="font-size:11px; margin-top:3px;">Opsional: Tautan langsung dari internet</div>
          </div>
        </div>

        <!-- Pratinjau Gambar -->
        <div id="image-preview-wrap" class="mt-3 p-3 bg-light rounded-3 border text-center" style="display:none;">
          <div class="text-muted small mb-2">Pratinjau Gambar Banner:</div>
          <img id="image-preview" src="" alt="Pratinjau" class="rounded-3 shadow-sm object-fit-cover" style="max-height: 160px; max-width: 100%;">
        </div>

      </div>

      <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end gap-2 flex-shrink-0">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
        <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm" id="btn-submit-modal" style="border-radius:10px; background:#0f2460; border-color:#0f2460;"><i class="bi bi-save me-1"></i>Simpan Publikasi</button>
      </div>
    </form>
  </div>
</div>

<script>
let bsNewsModal = null;

function getNewsModal() {
  if (!bsNewsModal && typeof bootstrap !== 'undefined') {
    const modalEl = document.getElementById('newsModal');
    if (modalEl) {
      bsNewsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
    }
  }
  return bsNewsModal;
}

document.addEventListener('DOMContentLoaded', () => {
  getNewsModal();
});

function openAddModal() {
  document.getElementById('modal-title').textContent = 'Tambah Berita Baru';
  document.getElementById('form-action').value = 'create';
  document.getElementById('news-id').value = '';
  document.getElementById('news-title').value = '';
  document.getElementById('news-description').value = '';
  document.getElementById('news-content').value = '';
  document.getElementById('news-image-url').value = '';
  document.getElementById('news-image-file').value = '';
  document.getElementById('existing-image').value = '';
  document.getElementById('image-preview-wrap').style.display = 'none';
  document.getElementById('btn-submit-modal').textContent = 'Publikasikan Berita';
  
  const modal = getNewsModal();
  if (modal) {
    modal.show();
  } else if (typeof bootstrap !== 'undefined') {
    const m = new bootstrap.Modal(document.getElementById('newsModal'));
    m.show();
  }
}

function editNews(news) {
  document.getElementById('modal-title').textContent = 'Edit Berita Kampus';
  document.getElementById('form-action').value = 'update';
  document.getElementById('news-id').value = news.id;
  document.getElementById('news-title').value = news.title;
  document.getElementById('news-description').value = news.description || '';
  document.getElementById('news-content').value = news.content || '';
  document.getElementById('existing-image').value = news.image || '';
  document.getElementById('news-image-file').value = '';

  const img = news.image || '';
  if (img.startsWith('http')) {
    document.getElementById('news-image-url').value = img;
    document.getElementById('image-preview').src = img;
    document.getElementById('image-preview-wrap').style.display = 'block';
  } else if (img) {
    document.getElementById('news-image-url').value = '';
    document.getElementById('image-preview').src = '../' + img;
    document.getElementById('image-preview-wrap').style.display = 'block';
  } else {
    document.getElementById('news-image-url').value = '';
    document.getElementById('image-preview-wrap').style.display = 'none';
  }

  document.getElementById('btn-submit-modal').textContent = 'Simpan Perubahan';
  
  const modal = getNewsModal();
  if (modal) {
    modal.show();
  } else if (typeof bootstrap !== 'undefined') {
    const m = new bootstrap.Modal(document.getElementById('newsModal'));
    m.show();
  }
}

function previewSelectedImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('image-preview').src = e.target.result;
      document.getElementById('image-preview-wrap').style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function previewUrlImage(url) {
  if (url && url.startsWith('http')) {
    document.getElementById('image-preview').src = url;
    document.getElementById('image-preview-wrap').style.display = 'block';
  }
}

function deleteNews(id, title) {
  appConfirm({
    title: 'Hapus Berita / Agenda',
    message: `Apakah Anda yakin ingin menghapus berita "${title}"? Artikel ini tidak akan dapat dipulihkan.`,
    icon: 'bi-trash3-fill',
    type: 'danger',
    confirmText: 'Ya, Hapus Berita',
    confirmBtnClass: 'btn-danger'
  }).then(confirmed => {
    if (!confirmed) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'berita.php';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>';
    form.appendChild(csrfInput);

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

    document.body.appendChild(form);
    form.submit();
  });
}
</script>

<?php include 'includes/footer.php'; ?>
