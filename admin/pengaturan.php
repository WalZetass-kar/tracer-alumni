<?php
/**
 * Admin Portal - Pengaturan Kampus & Dokumen Tracer Study
 */

require_once 'check_auth.php';
require_once '../config/Database.php';
require_once '../config/Settings.php';

$pageTitle = 'Pengaturan Kampus';
include 'includes/header.php';

$settings = getAllSettings();
?>

<div class="p-3 p-md-4">
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
      <h3 class="fw-bold mb-1 text-admin-primary d-flex align-items-center gap-2">
        <i class="bi bi-gear-fill text-primary"></i> Pengaturan Kampus &amp; Dokumen
      </h3>
      <p class="text-muted small mb-0">Kelola identitas resmi perguruan tinggi, kop surat dokumen alumni, logo, serta pejabat penandatangan.</p>
    </div>
    <div>
      <button type="button" class="btn btn-primary btn-sm px-4 d-flex align-items-center gap-2 shadow-sm" onclick="document.getElementById('btn-submit-settings').click()">
        <i class="bi bi-save2-fill"></i> <span>Simpan Pengaturan</span>
      </button>
    </div>
  </div>

  <!-- Form Pengaturan Kampus -->
  <form id="form-settings" onsubmit="submitCampusSettings(event)" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>">
    <button type="submit" id="btn-submit-settings" class="d-none"></button>

    <div class="row g-4">
      <!-- Kolom Kiri: Form Detail -->
      <div class="col-12 col-xl-8">
        
        <!-- CARD 1: IDENTITAS PERGURUAN TINGGI -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
          <div class="card-header bg-white border-bottom py-3 px-4">
            <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
              <i class="bi bi-building-fill text-primary"></i> 1. Identitas Perguruan Tinggi
            </h5>
          </div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-12 col-md-8">
                <label class="form-label fw-semibold small text-admin-primary">Nama Resmi Kampus / Universitas <span class="text-danger">*</span></label>
                <input type="text" name="campus_name" class="form-control" value="<?= htmlspecialchars($settings['campus_name'] ?? '') ?>" required placeholder="Contoh: UNIVERSITAS HANG TUAH PEKANBARU">
                <div class="form-text small" style="font-size:11px;">Digunakan pada Kop Surat, Halaman Login, dan seluruh portal.</div>
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small text-admin-primary">Singkatan / Akronim</label>
                <input type="text" name="campus_short_name" class="form-control" value="<?= htmlspecialchars($settings['campus_short_name'] ?? '') ?>" placeholder="Contoh: UHTP">
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold small text-admin-primary">Alamat Lengkap Kampus <span class="text-danger">*</span></label>
                <textarea name="campus_address" class="form-control" rows="2" required placeholder="Jalan, Nomor, Kelurahan, Kota - Provinsi"><?= htmlspecialchars($settings['campus_address'] ?? '') ?></textarea>
              </div>

              <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small text-admin-primary">Kota Domisili Kampus <span class="text-danger">*</span></label>
                <input type="text" name="campus_city" class="form-control" value="<?= htmlspecialchars($settings['campus_city'] ?? '') ?>" required placeholder="Contoh: Pekanbaru">
                <div class="form-text small" style="font-size:11px;">Kota yang tercantum pada tanggal tanda tangan dokumen.</div>
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small text-admin-primary">Website Resmi</label>
                <input type="text" name="campus_website" class="form-control" value="<?= htmlspecialchars($settings['campus_website'] ?? '') ?>" placeholder="Contoh: www.htp.ac.id">
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small text-admin-primary">Email Resmi</label>
                <input type="email" name="campus_email" class="form-control" value="<?= htmlspecialchars($settings['campus_email'] ?? '') ?>" placeholder="Contoh: info@htp.ac.id">
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">No. Telepon / Fax Kampus</label>
                <input type="text" name="campus_phone" class="form-control" value="<?= htmlspecialchars($settings['campus_phone'] ?? '') ?>" placeholder="Contoh: 0761-xxxxxx">
              </div>
            </div>
          </div>
        </div>

        <!-- CARD 2: PENGESAHAN DOKUMEN TRACER STUDY -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
          <div class="card-header bg-white border-bottom py-3 px-4">
            <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
              <i class="bi bi-file-earmark-check-fill text-success"></i> 2. Pengesahan Dokumen Tracer Study / KTA
            </h5>
          </div>
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">Judul Utama Dokumen <span class="text-danger">*</span></label>
                <input type="text" name="system_title" class="form-control" value="<?= htmlspecialchars($settings['system_title'] ?? 'TRACER STUDY ALUMNI') ?>" required placeholder="Contoh: TRACER STUDY ALUMNI">
                <div class="form-text small" style="font-size:11px;">Baris pertama judul kop surat dokumen data alumni.</div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">Slogan / Subjudul Portal</label>
                <input type="text" name="system_sub_title" class="form-control" value="<?= htmlspecialchars($settings['system_sub_title'] ?? '') ?>" placeholder="Portal Tracer Study & Jaringan Komunitas Alumni">
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">Nama Pejabat Penandatangan <span class="text-danger">*</span></label>
                <input type="text" name="officer_name" class="form-control" value="<?= htmlspecialchars($settings['officer_name'] ?? '') ?>" required placeholder="Contoh: Bd. Rika Adriyani, SKM., M.Kes">
                <div class="form-text small" style="font-size:11px;">Nama beserta gelar lengkap pejabat yang mengesahkan dokumen data alumni.</div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">Jabatan Pejabat <span class="text-danger">*</span></label>
                <input type="text" name="officer_position" class="form-control" value="<?= htmlspecialchars($settings['officer_position'] ?? '') ?>" required placeholder="Contoh: Kepala Bagian Kemahasiswaan dan Alumni">
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold small text-admin-primary">NIP / NIDN Pejabat (Opsional)</label>
                <input type="text" name="officer_nip" class="form-control" value="<?= htmlspecialchars($settings['officer_nip'] ?? '-') ?>" placeholder="NIP / NIDN (kosongkan atau beri tanda - jika tidak ada)">
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Kolom Kanan: Logo & Live Kop Preview -->
      <div class="col-12 col-xl-4">
        
        <!-- CARD 3: LOGO KAMPUS -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
          <div class="card-header bg-white border-bottom py-3 px-4">
            <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
              <i class="bi bi-image-fill text-warning"></i> 3. Logo Resmi Kampus
            </h5>
          </div>
          <div class="card-body p-4 text-center">
            <div class="mb-3 p-3 bg-light rounded-3 d-inline-block border">
              <?php $currLogo = $settings['campus_logo'] ?? 'assets/logo_univ.png'; ?>
              <img id="logo-preview-img" src="../<?= htmlspecialchars($currLogo) ?>" alt="Logo Kampus" style="max-height: 120px; max-width: 160px; object-fit: contain;">
            </div>
            <div class="mb-3">
              <label for="input-logo-file" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                <i class="bi bi-upload me-1"></i> Ganti File Logo
              </label>
              <input type="file" id="input-logo-file" name="campus_logo_file" accept="image/png,image/jpeg,image/svg+xml,image/webp" class="d-none" onchange="previewNewLogo(this)">
              <div class="text-muted mt-2" style="font-size:11px;">Mendukung PNG transparan, JPG, SVG, WEBP (Maksimal 3 MB)</div>
            </div>
          </div>
        </div>

        <!-- CARD 4: PRATINJAU KOP SURAT REALTIME -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
          <div class="card-header bg-white border-bottom py-3 px-4">
            <h6 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
              <i class="bi bi-eye-fill text-info"></i> Pratinjau Kop Surat Resmi
            </h6>
          </div>
          <div class="card-body p-3 bg-light">
            <div class="bg-white p-3 rounded border text-center shadow-sm" style="font-family: Arial, sans-serif;">
              <div class="d-flex align-items-center gap-2 pb-2">
                <img id="kop-preview-logo" src="../<?= htmlspecialchars($currLogo) ?>" alt="Logo" style="width: 44px; height: 44px; object-fit: contain;">
                <div class="text-center flex-grow-1" style="font-size: 8.5px; line-height: 1.25;">
                  <div class="fw-bold text-dark text-uppercase" id="preview-sub-title" style="font-size: 9px;"><?= htmlspecialchars($settings['system_title'] ?? 'TRACER STUDY ALUMNI') ?></div>
                  <div class="fw-bold text-dark text-uppercase" id="preview-campus-name" style="font-size: 11px;"><?= htmlspecialchars($settings['campus_name'] ?? 'UNIVERSITAS HANG TUAH PEKANBARU') ?></div>
                  <div class="text-muted" id="preview-campus-address" style="font-size: 8px;"><?= htmlspecialchars($settings['campus_address'] ?? 'Jl. Mustafa Sari No. 5 Tangkerang Selatan, Pekanbaru - Riau') ?></div>
                  <div class="text-muted" id="preview-campus-web" style="font-size: 8px;">Website: <?= htmlspecialchars($settings['campus_website'] ?? 'www.htp.ac.id') ?> | Email: <?= htmlspecialchars($settings['campus_email'] ?? 'info@htp.ac.id') ?></div>
                </div>
              </div>
              <div style="border-bottom: 2px solid #000; border-top: 1px solid #000; height: 3px; margin-top: 4px;"></div>
              <div class="mt-2 fw-bold text-dark" style="font-size: 9px;">DOKUMEN DATA ALUMNI</div>
              <div class="text-muted" style="font-size: 7.5px;">Nomor Dokumen : TRC/2026/00001</div>
            </div>
            <div class="text-muted small text-center mt-2" style="font-size: 11px;">
              <i class="bi bi-info-circle me-1"></i> Data kop di atas akan langsung muncul pada dokumen cetak kartu alumni.
            </div>
          </div>
        </div>

        <!-- Tombol Aksi Simpan -->
        <div class="card border-0 shadow-sm rounded-3">
          <div class="card-body p-3">
            <button type="submit" id="btn-save-settings" class="btn btn-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-semibold">
              <i class="bi bi-save2-fill"></i>
              <span>Simpan Perubahan Pengaturan</span>
            </button>
            <div id="settings-status-msg" class="mt-2 text-center small fw-semibold d-none"></div>
          </div>
        </div>

      </div>
    </div>
  </form>
</div>

<script>
function previewNewLogo(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('logo-preview-img').src = e.target.result;
      document.getElementById('kop-preview-logo').src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}

// Live update kop preview as user types
document.addEventListener('DOMContentLoaded', () => {
  const mapInputs = [
    { name: 'campus_name', target: 'preview-campus-name' },
    { name: 'system_title', target: 'preview-sub-title' },
    { name: 'campus_address', target: 'preview-campus-address' },
  ];

  mapInputs.forEach(item => {
    const input = document.querySelector(`[name="${item.name}"]`);
    const target = document.getElementById(item.target);
    if (input && target) {
      input.addEventListener('input', () => {
        target.textContent = input.value || '-';
      });
    }
  });

  const webInput = document.querySelector('[name="campus_website"]');
  const emailInput = document.querySelector('[name="campus_email"]');
  const webTarget = document.getElementById('preview-campus-web');

  function updateContact() {
    if (webTarget) {
      webTarget.textContent = `Website: ${webInput?.value || '-'} | Email: ${emailInput?.value || '-'}`;
    }
  }
  if (webInput) webInput.addEventListener('input', updateContact);
  if (emailInput) emailInput.addEventListener('input', updateContact);
});

function submitCampusSettings(e) {
  e.preventDefault();
  const form = document.getElementById('form-settings');
  const btn = document.getElementById('btn-save-settings');
  const msgEl = document.getElementById('settings-status-msg');

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Menyimpan...';
  msgEl.className = 'mt-2 text-center small fw-semibold text-primary d-block';
  msgEl.textContent = 'Menyimpan konfigurasi kampus ke sistem...';

  const fd = new FormData(form);

  fetch('api/save_settings.php', {
    method: 'POST',
    body: fd
  })
  .then(r => r.json())
  .then(data => {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-save2-fill"></i> <span>Simpan Perubahan Pengaturan</span>';

    if (data.success) {
      msgEl.className = 'mt-2 text-center small fw-semibold text-success d-block';
      msgEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> ' + (data.message || 'Pengaturan berhasil disimpan!');
      setTimeout(() => {
        msgEl.className = 'mt-2 text-center small fw-semibold d-none';
      }, 4000);
    } else {
      msgEl.className = 'mt-2 text-center small fw-semibold text-danger d-block';
      msgEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> ' + (data.message || 'Gagal menyimpan pengaturan.');
    }
  })
  .catch(err => {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-save2-fill"></i> <span>Simpan Perubahan Pengaturan</span>';
    msgEl.className = 'mt-2 text-center small fw-semibold text-danger d-block';
    msgEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan jaringan. Silakan coba lagi.';
  });
}
</script>

<?php include 'includes/footer.php'; ?>
