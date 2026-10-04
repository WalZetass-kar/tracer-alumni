<?php
/**
 * Alumni Portal - Profil Alumni & Rekam Jejak Karir
 */

$rawAvatar = $currentUser['avatar'] ?? '';
$avatarUrl = (!empty($rawAvatar) && !str_contains($rawAvatar, 'pexels.com')) ? htmlspecialchars($rawAvatar) : 'assets/default_avatar.svg';
if (!str_starts_with($avatarUrl, 'http') && !str_starts_with($avatarUrl, '/') && !str_starts_with($avatarUrl, 'assets/')) {
    $avatarUrl = htmlspecialchars($currentUser['avatar']);
}

// Tracer Study data
$statusKarir     = strtolower($tracerData['status'] ?? $currentUser['status_alumni'] ?? 'bekerja');
if ($statusKarir === 'kuliah lanjut' || $statusKarir === 'kuliah') {
    // Normalisasi jika sebelumnya diisi kuliah
    $statusKarir = 'bekerja';
}
$gajiVal         = $tracerData['gaji'] ?? '';
$jenjangVal      = $tracerData['jenjang'] ?? '';
$studiLanjutVal  = strtolower($tracerData['studi_lanjut'] ?? (!empty($tracerData['universitas']) ? 'ya' : 'tidak'));

// Format Tanggal Indonesia & Waktu Cetak
$indoMonths = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$mNum = (int)date('n');
$currentIndoDate = date('j') . ' ' . ($indoMonths[$mNum] ?? date('F')) . ' ' . date('Y');
$currentPrintTimestamp = date('d/m/Y H:i:s');

// Tempat & Tanggal Lahir (Format: Pekanbaru, 01 August 1988)
$ttlStr = '-';
if (!empty($currentUser['tempat_lahir']) && !empty($currentUser['tanggal_lahir'])) {
    $tDate = strtotime($currentUser['tanggal_lahir']);
    $ttlStr = $currentUser['tempat_lahir'] . ', ' . date('d F Y', $tDate);
} elseif (!empty($currentUser['tempat_lahir'])) {
    $ttlStr = $currentUser['tempat_lahir'];
} elseif (!empty($currentUser['tanggal_lahir'])) {
    $tDate = strtotime($currentUser['tanggal_lahir']);
    $ttlStr = date('d F Y', $tDate);
}

// Format Nomor Dokumen Alumni (Contoh: TRC/2015/01363)
$docYear = !empty($currentUser['tahun_lulus']) ? $currentUser['tahun_lulus'] : (!empty($currentUser['angkatan']) ? $currentUser['angkatan'] : date('Y'));
$docNum = str_pad((string)$currentUser['id'], 5, '0', STR_PAD_LEFT);
$nomorDokumen = "TRC/{$docYear}/{$docNum}";

// Normalisasi Status Karir untuk Dokumen
$statusKerjaUpper = 'BELUM BEKERJA';
if ($statusKarir === 'bekerja') {
    $statusKerjaUpper = 'BEKERJA';
} elseif ($statusKarir === 'wirausaha') {
    $statusKerjaUpper = 'WIRAUSAHA';
} elseif ($statusKarir === 'mencari_kerja') {
    $statusKerjaUpper = 'MENCARI KERJA';
}

// Data Karir untuk Dokumen Data Alumni
$namaInstansiDoc = '-';
$jabatanDoc = '-';
$bidangPekerjaanDoc = '-';
$gajiDoc = 'Rp 0';
$masaTungguDoc = !empty($tracerData['masa_tunggu']) ? $tracerData['masa_tunggu'] : '- Bulan';

if ($statusKarir === 'bekerja') {
    $namaInstansiDoc = !empty($tracerData['perusahaan']) ? $tracerData['perusahaan'] : '-';
    $jabatanDoc = !empty($tracerData['posisi']) ? $tracerData['posisi'] : '-';
    $bidangPekerjaanDoc = !empty($tracerData['alamat_pekerjaan']) ? $tracerData['alamat_pekerjaan'] : '-';
    $gajiDoc = !empty($tracerData['gaji']) ? $tracerData['gaji'] : 'Rp 0';
} elseif ($statusKarir === 'wirausaha') {
    $namaInstansiDoc = !empty($tracerData['nama_usaha']) ? $tracerData['nama_usaha'] : '-';
    $jabatanDoc = 'Owner / Pemilik Usaha';
    $bidangPekerjaanDoc = !empty($tracerData['bidang_usaha']) ? $tracerData['bidang_usaha'] : '-';
    $gajiDoc = !empty($tracerData['gaji']) ? $tracerData['gaji'] : 'Rp 0';
}

// Status Studi Lanjut untuk Dokumen
$lanjutStudiDoc = 'TIDAK';
if ($studiLanjutVal === 'ya') {
    $lanjutStudiDoc = 'YA';
    if (!empty($tracerData['universitas'])) {
        $lanjutStudiDoc .= ' (' . $tracerData['universitas'];
        if (!empty($tracerData['program_studi'])) {
            $lanjutStudiDoc .= ' - ' . $tracerData['program_studi'];
        }
        $lanjutStudiDoc .= ')';
    }
}
?>

<!-- Section Profil Alumni -->
<section class="page-section" id="page-profil">
  <!-- Header Title & Quick Action Buttons -->
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
      <h4 class="fw-bold mb-1 text-admin-primary d-flex align-items-center gap-2">
        <i class="bi bi-person-vcard-fill text-primary"></i> Profil Alumni
      </h4>
      <p class="text-muted small mb-0">Kelola data alumni, riwayat karir, status studi lanjut, dan unduh dokumen data alumni resmi.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap profile-header-actions">
      <button type="button" class="btn btn-outline-primary btn-sm px-3 d-flex align-items-center gap-1.5" onclick="openDokumenPrintModal()">
        <i class="bi bi-printer-fill"></i> <span>Cetak Dokumen</span>
      </button>
      <button type="button" class="btn btn-primary btn-sm px-3.5 d-flex align-items-center gap-1.5 shadow-sm" onclick="document.getElementById('btn-save-alumni-profile').click()">
        <i class="bi bi-save2-fill"></i> <span>Simpan Perubahan</span>
      </button>
    </div>
  </div>

  <!-- Navigation Pills (Tabs) -->
  <div class="d-flex align-items-center gap-2 mb-4 overflow-x-auto pb-1 no-scrollbar flex-nowrap" style="white-space: nowrap;">
    <a href="#sec-data-alumni" class="btn btn-sm btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold active" onclick="activateProfilTab(this)">
      <i class="bi bi-person-lines-fill me-1"></i>Informasi Alumni
    </a>
    <a href="#sec-karir" class="btn btn-sm btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold" onclick="activateProfilTab(this)">
      <i class="bi bi-briefcase-fill me-1"></i>Informasi Karir
    </a>
    <a href="#sec-studi-lanjut" class="btn btn-sm btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold" onclick="activateProfilTab(this)">
      <i class="bi bi-mortarboard-fill me-1"></i>Studi Lanjut
    </a>
    <a href="#sec-dokumen" class="btn btn-sm btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold" onclick="activateProfilTab(this)">
      <i class="bi bi-file-earmark-text-fill me-1"></i>Dokumen Rekam Jejak
    </a>
    <a href="#sec-lamaran" class="btn btn-sm btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold" onclick="activateProfilTab(this)">
      <i class="bi bi-send-check me-1"></i>Riwayat Lamaran
    </a>
  </div>

  <!-- ============================================================== -->
  <!-- 1. DOKUMEN DATA ALUMNI PREVIEW                                -->
  <!-- ============================================================== -->
  <div class="content-card p-3 p-md-4 mb-4" id="sec-dokumen">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-file-earmark-person-fill text-primary"></i> Dokumen Rekam Jejak Data Alumni
        </h5>
        <p class="text-muted small mb-0">Format resmi dokumen bukti pendataan data alumni dan pengisian tracer study <?= htmlspecialchars(getSetting('campus_name', 'Universitas Hang Tuah Pekanbaru')) ?>.</p>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1.5 shadow-sm px-3" onclick="openDokumenPrintModal()">
          <i class="bi bi-printer-fill"></i> <span>Cetak Dokumen (Print / PDF)</span>
        </button>
      </div>
    </div>

    <!-- Official Document Sheet Container -->
    <div class="dokumen-preview-container">
      <div class="dokumen-data-alumni-sheet">
        <!-- KOP SURAT -->
        <div class="dokumen-kop">
          <div class="dokumen-logo-wrap text-start">
            <img src="<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="Logo Kampus" class="dokumen-logo">
          </div>
          <div class="dokumen-header-text">
            <div class="kop-title-sub"><?= htmlspecialchars(getSetting('system_title', 'TRACER STUDY ALUMNI')) ?></div>
            <div class="kop-title-main"><?= htmlspecialchars(getSetting('campus_name', 'UNIVERSITAS HANG TUAH PEKANBARU')) ?></div>
            <div class="kop-address"><?= htmlspecialchars(getSetting('campus_address', 'Jl. Mustafa Sari No. 5 Tangkerang Selatan, Pekanbaru - Riau')) ?></div>
            <div class="kop-contact">Website: <?= htmlspecialchars(getSetting('campus_website', 'www.htp.ac.id')) ?> | Email: <?= htmlspecialchars(getSetting('campus_email', 'info@htp.ac.id')) ?></div>
          </div>
        </div>
        <div class="dokumen-double-line"></div>

        <!-- TITLE -->
        <div class="dokumen-title-section text-center my-3">
          <div class="dokumen-main-title">DOKUMEN DATA ALUMNI</div>
          <div class="dokumen-doc-number">Nomor Dokumen : <?= $nomorDokumen ?></div>
        </div>

        <!-- TABEL 1: IDENTITAS ALUMNI -->
        <table class="table-dokumen">
          <thead>
            <tr>
              <th colspan="2">IDENTITAS ALUMNI</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="col-label">Nama Lengkap</td>
              <td class="col-val text-uppercase fw-bold"><?= htmlspecialchars($currentUser['name']) ?></td>
            </tr>
            <tr>
              <td class="col-label">NIM</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['username']) ?></td>
            </tr>
            <tr>
              <td class="col-label">NIK</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['nik'] ?? '0') ?></td>
            </tr>
            <tr>
              <td class="col-label">Program Studi</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['program'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">Tempat / Tanggal Lahir</td>
              <td class="col-val"><?= htmlspecialchars($ttlStr) ?></td>
            </tr>
            <tr>
              <td class="col-label">Kontak</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['phone'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">Email</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['email'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">Alamat</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['address'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">Tahun Masuk</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['angkatan'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">Tahun Lulus</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['tahun_lulus'] ?? '-') ?></td>
            </tr>
            <tr>
              <td class="col-label">IPK</td>
              <td class="col-val"><?= htmlspecialchars($currentUser['ipk'] ?? '-') ?></td>
            </tr>
          </tbody>
        </table>

        <!-- TABEL 2: INFORMASI TRACER STUDY -->
        <table class="table-dokumen">
          <thead>
            <tr>
              <th colspan="2">INFORMASI TRACER STUDY</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="col-label">Status Kerja</td>
              <td class="col-val text-uppercase fw-bold"><?= htmlspecialchars($statusKerjaUpper) ?></td>
            </tr>
            <tr>
              <td class="col-label">Nama Instansi</td>
              <td class="col-val"><?= htmlspecialchars($namaInstansiDoc) ?></td>
            </tr>
            <tr>
              <td class="col-label">Jabatan</td>
              <td class="col-val"><?= htmlspecialchars($jabatanDoc) ?></td>
            </tr>
            <tr>
              <td class="col-label">Bidang Pekerjaan</td>
              <td class="col-val"><?= htmlspecialchars($bidangPekerjaanDoc) ?></td>
            </tr>
            <tr>
              <td class="col-label">Masa Tunggu Kerja</td>
              <td class="col-val"><?= htmlspecialchars($masaTungguDoc) ?></td>
            </tr>
            <tr>
              <td class="col-label">Gaji</td>
              <td class="col-val"><?= htmlspecialchars($gajiDoc) ?></td>
            </tr>
            <tr>
              <td class="col-label">Lanjut Studi</td>
              <td class="col-val text-uppercase"><?= htmlspecialchars($lanjutStudiDoc) ?></td>
            </tr>
          </tbody>
        </table>

        <!-- PENGESAHAN / TANDA TANGAN -->
        <div class="dokumen-signature-wrapper d-flex justify-content-end">
          <div class="dokumen-signature-box text-center">
            <div class="sig-date"><?= htmlspecialchars(getSetting('campus_city', 'Pekanbaru')) ?>, <?= $currentIndoDate ?></div>
            <div class="sig-role fw-semibold"><?= htmlspecialchars(getSetting('officer_position', 'Kepala Bagian Kemahasiswaan dan Alumni')) ?></div>
            <div class="sig-name"><?= htmlspecialchars(getSetting('officer_name', 'Bd. Rika Adriyani, SKM., M.Kes')) ?></div>
          </div>
        </div>

        <!-- FOOTER ELEKTRONIK -->
        <div class="dokumen-footer-note text-center">
          <div>Dokumen ini dicetak secara elektronik melalui Sistem Tracer Study <?= htmlspecialchars(getSetting('campus_name', 'UNIVERSITAS HANG TUAH PEKANBARU')) ?></div>
          <div>Dicetak pada <?= $currentPrintTimestamp ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ============================================================== -->
  <!-- FORM TERPADU PROFIL ALUMNI                                    -->
  <!-- ============================================================== -->
  <form id="alumni-unified-form" onsubmit="submitUnifiedAlumniProfile(event)">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>">

    <!-- ============================================================== -->
    <!-- 2. BAGIAN I: INFORMASI ALUMNI (DATA PRIBADI & AKADEMIK)        -->
    <!-- ============================================================== -->
    <div class="content-card p-3 p-md-4 mb-4" id="sec-data-alumni">
      <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2 flex-wrap gap-2">
        <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-person-lines-fill text-primary"></i> 1. Informasi Alumni (Data Pribadi &amp; Akademik)
        </h5>
        <span class="badge bg-light text-primary border px-2.5 py-1 small">Identitas &amp; Akademik</span>
      </div>

      <div class="row g-4">
        <!-- Kolom Foto Profil -->
        <div class="col-md-3 text-center">
          <input type="file" id="alumni-photo-input" accept="image/jpeg,image/jpg,image/png" class="d-none">
          <div class="position-relative d-inline-block mb-3" id="alumni-photo-wrapper" style="cursor:pointer;" onclick="document.getElementById('alumni-photo-input').click()" title="Klik untuk mengganti foto profil">
            <img id="alumni-photo-preview" class="rounded-circle object-fit-cover profile-user-avatar" src="<?= $avatarUrl ?>" alt="Avatar" style="width:120px;height:120px;border:4px solid #dbeafe;box-shadow: 0 4px 14px rgba(30,58,138,0.12);">
            <div class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center shadow" style="width:34px;height:34px;background:#1e3a8a;border:2px solid #fff;">
              <i class="bi bi-camera-fill text-white" style="font-size:14px;"></i>
            </div>
          </div>
          <div>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="document.getElementById('alumni-photo-input').click()">
              <i class="bi bi-camera me-1"></i>Ganti Foto
            </button>
            <p id="alumni-photo-status" class="small fw-semibold mt-2 mb-0 d-none"></p>
            <div class="mt-2 text-muted" style="font-size:11px;">Maksimal 2 MB (JPG, PNG)</div>
          </div>
        </div>

        <!-- Kolom Form Data Diri -->
        <div class="col-md-9">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="name" id="inp-unified-name" class="form-control" value="<?= htmlspecialchars($currentUser['name']) ?>" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary">NIM / Username <span class="text-muted fw-normal">(ID Alumni)</span></label>
              <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($currentUser['username']) ?>" readonly disabled>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary">Program Studi <?= htmlspecialchars(getSetting('campus_short_name', 'Kampus')) ?></label>
              <select name="program" class="form-select">
                <option value="">-- Pilih Program Studi --</option>
                <?php 
                  $prodiList = [
                    'Teknik Informatika',
                    'Komputerisasi Akuntansi',
                    'Manajemen Informatika',
                    'Administrasi Bisnis',
                    'Hubungan Masyarakat',
                    'Sekretari'
                  ];
                  $currProdi = $currentUser['program'] ?? '';
                  foreach ($prodiList as $p):
                ?>
                <option value="<?= $p ?>" <?= ($currProdi === $p) ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label fw-semibold small text-admin-primary">Angkatan</label>
              <input type="number" name="angkatan" class="form-control" value="<?= htmlspecialchars($currentUser['angkatan'] ?? '') ?>" placeholder="Contoh: 2020">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label fw-semibold small text-admin-primary">Tahun Lulus</label>
              <input type="number" name="tahun_lulus" class="form-control" value="<?= htmlspecialchars($currentUser['tahun_lulus'] ?? '') ?>" placeholder="Contoh: 2023">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-geo-fill me-1 text-primary"></i>Tempat Lahir</label>
              <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($currentUser['tempat_lahir'] ?? '') ?>" placeholder="Kota tempat lahir">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-calendar-event me-1 text-primary"></i>Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($currentUser['tanggal_lahir'] ?? '') ?>">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-card-heading me-1 text-primary"></i>NIK (Nomor Induk Kependudukan)</label>
              <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($currentUser['nik'] ?? '0') ?>" placeholder="Nomor KTP / NIK (Contoh: 1471...)">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-award-fill me-1 text-warning"></i>IPK Terakhir</label>
              <input type="text" name="ipk" class="form-control" value="<?= htmlspecialchars($currentUser['ipk'] ?? '-') ?>" placeholder="Contoh: 3.50 atau -">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-building me-1 text-primary"></i>Asal Sekolah</label>
              <input type="text" name="asal_sekolah" class="form-control" value="<?= htmlspecialchars($currentUser['asal_sekolah'] ?? '') ?>" placeholder="Contoh: SMA Negeri 1 Pekanbaru">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-telephone-fill me-1 text-success"></i>No. HP / WhatsApp</label>
              <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>" placeholder="Contoh: 081234567890">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-envelope-fill me-1 text-primary"></i>Email Utama <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($currentUser['email']) ?>" required placeholder="alamat.email@domain.com">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-admin-primary"><i class="bi bi-geo-alt-fill me-1 text-danger"></i>Alamat Lengkap Domisili</label>
              <textarea name="address" class="form-control" rows="2" placeholder="Alamat tempat tinggal saat ini (Jalan, RT/RW, Kelurahan, Kecamatan, Kota)"><?= htmlspecialchars($currentUser['address'] ?? '') ?></textarea>
            </div>

            <!-- Media Sosial & Portofolio -->
            <div class="col-12 pt-2">
              <div class="text-muted small fw-semibold text-uppercase mb-2" style="font-size:11px; letter-spacing:0.5px;">Media Sosial &amp; Portofolio Online</div>
              <div class="row g-2">
                <div class="col-12 col-sm-6">
                  <div class="input-group">
                    <span class="input-group-text bg-light text-primary"><i class="bi bi-linkedin"></i></span>
                    <input type="url" name="linkedin" class="form-control" value="<?= htmlspecialchars($currentUser['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/username">
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="input-group">
                    <span class="input-group-text bg-light text-danger"><i class="bi bi-instagram"></i></span>
                    <input type="text" name="instagram" class="form-control" value="<?= htmlspecialchars($currentUser['instagram'] ?? '') ?>" placeholder="@username_instagram">
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="input-group">
                    <span class="input-group-text bg-light text-primary"><i class="bi bi-facebook"></i></span>
                    <input type="text" name="facebook" class="form-control" value="<?= htmlspecialchars($currentUser['facebook'] ?? '') ?>" placeholder="Link / Nama Facebook">
                  </div>
                </div>
                <div class="col-12 col-sm-6">
                  <div class="input-group">
                    <span class="input-group-text bg-light text-success"><i class="bi bi-globe"></i></span>
                    <input type="url" name="website" class="form-control" value="<?= htmlspecialchars($currentUser['website'] ?? '') ?>" placeholder="https://website-pribadi.com">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- 3. BAGIAN II: INFORMASI KARIR                                  -->
    <!-- ============================================================== -->
    <div class="content-card p-3 p-md-4 mb-4" id="sec-karir">
      <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2 flex-wrap gap-2">
        <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-briefcase-fill text-primary"></i> 2. Informasi Karir &amp; Pekerjaan
        </h5>
        <span class="badge bg-light text-success border px-2.5 py-1 small">Status Karir</span>
      </div>

      <!-- Pilihan Status Karir -->
      <div class="mb-4">
        <label class="form-label fw-semibold small text-admin-primary mb-2">Status Karir Anda Saat Ini:</label>
        <div class="row g-2">
          <div class="col-6 col-md-3">
            <input type="radio" class="btn-check" name="career_status" id="cs-bekerja" value="bekerja" <?= ($statusKarir === 'bekerja') ? 'checked' : '' ?> onchange="toggleCareerSubforms()">
            <label class="btn btn-outline-primary w-100 py-2.5 d-flex flex-column align-items-center gap-1 rounded-3" for="cs-bekerja">
              <i class="bi bi-building fs-5"></i>
              <span class="fw-semibold small">Bekerja</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <input type="radio" class="btn-check" name="career_status" id="cs-wirausaha" value="wirausaha" <?= ($statusKarir === 'wirausaha') ? 'checked' : '' ?> onchange="toggleCareerSubforms()">
            <label class="btn btn-outline-primary w-100 py-2.5 d-flex flex-column align-items-center gap-1 rounded-3" for="cs-wirausaha">
              <i class="bi bi-shop fs-5"></i>
              <span class="fw-semibold small">Wirausaha</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <input type="radio" class="btn-check" name="career_status" id="cs-mencari" value="mencari_kerja" <?= ($statusKarir === 'mencari_kerja') ? 'checked' : '' ?> onchange="toggleCareerSubforms()">
            <label class="btn btn-outline-primary w-100 py-2.5 d-flex flex-column align-items-center gap-1 rounded-3" for="cs-mencari">
              <i class="bi bi-clock-history fs-5"></i>
              <span class="fw-semibold small">Mencari Kerja</span>
            </label>
          </div>
          <div class="col-6 col-md-3">
            <input type="radio" class="btn-check" name="career_status" id="cs-belum" value="belum_bekerja" <?= ($statusKarir === 'belum_bekerja') ? 'checked' : '' ?> onchange="toggleCareerSubforms()">
            <label class="btn btn-outline-primary w-100 py-2.5 d-flex flex-column align-items-center gap-1 rounded-3" for="cs-belum">
              <i class="bi bi-dash-circle fs-5"></i>
              <span class="fw-semibold small">Belum Bekerja</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Sub-Form: Jika Bekerja -->
      <div id="subform-bekerja" class="border rounded-3 p-3 bg-light-subtle mb-3 <?= ($statusKarir === 'bekerja') ? '' : 'd-none' ?>">
        <div class="fw-semibold text-primary mb-3 small d-flex align-items-center gap-2">
          <i class="bi bi-info-circle-fill"></i> Lengkapi Informasi Pekerjaan Anda:
        </div>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Nama Perusahaan / Instansi</label>
            <input type="text" name="perusahaan" class="form-control" value="<?= htmlspecialchars($tracerData['perusahaan'] ?? '') ?>" placeholder="Contoh: PT Telkom Indonesia">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Posisi / Jabatan</label>
            <input type="text" name="posisi" class="form-control" value="<?= htmlspecialchars($tracerData['posisi'] ?? '') ?>" placeholder="Contoh: Staff IT / Supervisor">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Rentang Gaji / Penghasilan Bulanan</label>
            <select name="gaji" class="form-select">
              <option value="">-- Pilih Rentang Gaji --</option>
              <option value="< Rp 3.000.000" <?= ($gajiVal === '< Rp 3.000.000') ? 'selected' : '' ?>>&lt; Rp 3.000.000</option>
              <option value="Rp 3.000.000 - 5.000.000" <?= ($gajiVal === 'Rp 3.000.000 - 5.000.000') ? 'selected' : '' ?>>Rp 3.000.000 - 5.000.000</option>
              <option value="Rp 5.000.000 - 10.000.000" <?= ($gajiVal === 'Rp 5.000.000 - 10.000.000') ? 'selected' : '' ?>>Rp 5.000.000 - 10.000.000</option>
              <option value="> Rp 10.000.000" <?= ($gajiVal === '> Rp 10.000.000') ? 'selected' : '' ?>>&gt; Rp 10.000.000</option>
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Tanggal Mulai Bekerja</label>
            <input type="date" name="mulai_kerja" class="form-control" value="<?= htmlspecialchars($tracerData['mulai_kerja'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Masa Tunggu Mendapat Kerja</label>
            <input type="text" name="masa_tunggu" class="form-control" value="<?= htmlspecialchars($tracerData['masa_tunggu'] ?? '') ?>" placeholder="Contoh: Langsung Bekerja, 3 Bulan, atau - Bulan">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Alamat Kantor / Perusahaan</label>
            <input type="text" name="alamat_pekerjaan" class="form-control" value="<?= htmlspecialchars($tracerData['alamat_pekerjaan'] ?? '') ?>" placeholder="Kota / Alamat kantor">
          </div>
        </div>
      </div>

      <!-- Sub-Form: Jika Wirausaha -->
      <div id="subform-wirausaha" class="border rounded-3 p-3 bg-light-subtle mb-3 <?= ($statusKarir === 'wirausaha') ? '' : 'd-none' ?>">
        <div class="fw-semibold text-primary mb-3 small d-flex align-items-center gap-2">
          <i class="bi bi-info-circle-fill"></i> Lengkapi Informasi Usaha / Bisnis Anda:
        </div>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Nama Usaha / Brand</label>
            <input type="text" name="nama_usaha" class="form-control" value="<?= htmlspecialchars($tracerData['nama_usaha'] ?? '') ?>" placeholder="Contoh: Kopi Nusantara">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Bidang Usaha</label>
            <input type="text" name="bidang_usaha" class="form-control" value="<?= htmlspecialchars($tracerData['bidang_usaha'] ?? '') ?>" placeholder="Contoh: Kuliner, Retail, Jasa IT">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small text-admin-primary">Alamat Tempat Usaha</label>
            <input type="text" name="alamat_usaha" class="form-control" value="<?= htmlspecialchars($tracerData['alamat_usaha'] ?? '') ?>" placeholder="Lokasi tempat usaha Anda">
          </div>
        </div>
      </div>

      <!-- Sub-Form: Jika Mencari Kerja / Belum -->
      <div id="subform-mencari" class="border rounded-3 p-3 bg-light-subtle mb-3 <?= (in_array($statusKarir, ['mencari_kerja', 'belum_bekerja'])) ? '' : 'd-none' ?>">
        <div class="d-flex align-items-center gap-2 text-muted small">
          <i class="bi bi-lightbulb text-warning fs-5"></i>
          <div>
            Anda dapat melihat lowongan kerja eksklusif alumni pada menu <strong>Lowongan Kerja</strong> dan melamar langsung secara online!
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- 4. BAGIAN III: STUDI LANJUT ATAU TIDAK                         -->
    <!-- ============================================================== -->
    <div class="content-card p-3 p-md-4 mb-4" id="sec-studi-lanjut">
      <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2 flex-wrap gap-2">
        <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-mortarboard-fill text-primary"></i> 3. Studi Lanjut atau Tidak
        </h5>
        <span class="badge bg-light text-info border px-2.5 py-1 small">Pendidikan Lanjutan</span>
      </div>

      <!-- Switch Pilihan: Studi Lanjut atau Tidak -->
      <div class="mb-4">
        <label class="form-label fw-semibold small text-admin-primary mb-2">Apakah Anda sedang atau akan melanjutkan studi (kuliah lanjutan)?</label>
        <div class="row g-2">
          <div class="col-12 col-sm-6">
            <input type="radio" class="btn-check" name="studi_lanjut" id="sl-ya" value="ya" <?= ($studiLanjutVal === 'ya') ? 'checked' : '' ?> onchange="toggleStudiLanjutSubforms()">
            <label class="btn btn-outline-primary w-100 py-3 d-flex align-items-center gap-3 rounded-3 text-start" for="sl-ya">
              <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary flex-shrink-0" style="width:40px;height:40px;">
                <i class="bi bi-mortarboard-fill fs-5"></i>
              </div>
              <div>
                <div class="fw-bold text-dark">Ya, Melanjutkan Studi Lanjut</div>
                <div class="text-muted small" style="font-size:11px;">Sedang menempuh atau telah diterima di perguruan tinggi</div>
              </div>
            </label>
          </div>
          <div class="col-12 col-sm-6">
            <input type="radio" class="btn-check" name="studi_lanjut" id="sl-tidak" value="tidak" <?= ($studiLanjutVal !== 'ya') ? 'checked' : '' ?> onchange="toggleStudiLanjutSubforms()">
            <label class="btn btn-outline-primary w-100 py-3 d-flex align-items-center gap-3 rounded-3 text-start" for="sl-tidak">
              <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary-subtle text-secondary flex-shrink-0" style="width:40px;height:40px;">
                <i class="bi bi-x-circle-fill fs-5"></i>
              </div>
              <div>
                <div class="fw-bold text-dark">Tidak Melanjutkan Studi Lanjut</div>
                <div class="text-muted small" style="font-size:11px;">Fokus pada karir, bisnis, atau belum berencana kuliah lanjut</div>
              </div>
            </label>
          </div>
        </div>
      </div>

      <!-- Sub-Form: Jika Studi Lanjut (Ya) -->
      <div id="subform-studi-ya" class="border rounded-3 p-3 bg-light-subtle mb-3 <?= ($studiLanjutVal === 'ya') ? '' : 'd-none' ?>">
        <div class="fw-semibold text-primary mb-3 small d-flex align-items-center gap-2">
          <i class="bi bi-journal-bookmark-fill"></i> Data Perguruan Tinggi &amp; Program Studi Lanjutan:
        </div>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Nama Universitas / Perguruan Tinggi</label>
            <input type="text" name="universitas" class="form-control" value="<?= htmlspecialchars($tracerData['universitas'] ?? '') ?>" placeholder="Contoh: Universitas Riau / Universitas Islam Riau">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Program Studi Lanjutan</label>
            <input type="text" name="program_studi" class="form-control" value="<?= htmlspecialchars($tracerData['program_studi'] ?? '') ?>" placeholder="Contoh: Sistem Informasi / Manajemen">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Jenjang Pendidikan</label>
            <select name="jenjang" class="form-select">
              <option value="">-- Pilih Jenjang --</option>
              <option value="D4" <?= ($jenjangVal === 'D4') ? 'selected' : '' ?>>D4 (Sarjana Terapan)</option>
              <option value="S1" <?= ($jenjangVal === 'S1') ? 'selected' : '' ?>>S1 (Sarjana)</option>
              <option value="S2" <?= ($jenjangVal === 'S2') ? 'selected' : '' ?>>S2 (Magister)</option>
              <option value="S3" <?= ($jenjangVal === 'S3') ? 'selected' : '' ?>>S3 (Doktor)</option>
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold small text-admin-primary">Tahun Masuk / Mulai Kuliah</label>
            <input type="number" name="tahun_masuk_studi" class="form-control" value="<?= htmlspecialchars($tracerData['tahun_masuk_studi'] ?? '') ?>" placeholder="Contoh: 2024">
          </div>
        </div>
      </div>

      <!-- Sub-Form: Jika Tidak Studi Lanjut -->
      <div id="subform-studi-tidak" class="border rounded-3 p-3 bg-light-subtle mb-3 <?= ($studiLanjutVal !== 'ya') ? '' : 'd-none' ?>">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold small text-admin-primary">Alasan / Fokus Utama Saat Ini (Opsional)</label>
            <select name="alasan_tidak_studi" class="form-select">
              <?php $alasanVal = $tracerData['alasan_tidak_studi'] ?? ''; ?>
              <option value="">-- Pilih Alasan / Fokus --</option>
              <option value="Fokus Bekerja dan Meniti Karir" <?= ($alasanVal === 'Fokus Bekerja dan Meniti Karir') ? 'selected' : '' ?>>Fokus Bekerja dan Meniti Karir</option>
              <option value="Fokus Membangun dan Mengembangkan Bisnis" <?= ($alasanVal === 'Fokus Membangun dan Mengembangkan Bisnis') ? 'selected' : '' ?>>Fokus Membangun dan Mengembangkan Bisnis</option>
              <option value="Kendala Biaya atau Waktu" <?= ($alasanVal === 'Kendala Biaya atau Waktu') ? 'selected' : '' ?>>Kendala Biaya atau Waktu</option>
              <option value="Belum Ada Rencana Studi Lanjut" <?= ($alasanVal === 'Belum Ada Rencana Studi Lanjut') ? 'selected' : '' ?>>Belum Ada Rencana Studi Lanjut</option>
              <option value="Lainnya" <?= ($alasanVal === 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- BOTTOM ACTION BAR: BUTTON SIMPAN PERUBAHAN & CETAK KARTU       -->
    <!-- ============================================================== -->
    <div class="card border border-light-subtle shadow-sm p-3 mb-5" style="border-radius:14px; background:#fff;">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2">
          <div class="spinner-border spinner-border-sm text-primary d-none" id="save-unified-spinner" role="status"></div>
          <span id="save-unified-msg" class="small fw-semibold text-muted">Pastikan data Anda telah diisi dengan benar sebelum menyimpan.</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap ms-auto profile-bottom-actions">
          <button type="button" class="btn btn-outline-primary px-3" onclick="openDokumenPrintModal()">
            <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen Alumni
          </button>
          <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm" id="btn-save-alumni-profile">
            <i class="bi bi-save2-fill"></i> <span>Simpan Perubahan</span>
          </button>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 576px) {
        .profile-header-actions,
        .profile-bottom-actions {
          width: 100% !important;
          margin-left: 0 !important;
        }
        .profile-header-actions .btn,
        .profile-bottom-actions .btn {
          width: 100% !important;
          justify-content: center;
        }
      }
    </style>
  </form>

  <!-- ============================================================== -->
  <!-- 5. RIWAYAT LAMARAN KERJA (COLLAPSIBLE / TAMBAHAN)             -->
  <!-- ============================================================== -->
  <div id="sec-lamaran" class="mb-4">
    <div class="content-card p-3 p-md-4">
      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <h5 class="fw-bold mb-0 text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-send-check-fill text-primary"></i> Riwayat Berkas Lamaran Saya
        </h5>
        <span class="badge bg-light text-primary border small"><?= count($appliedJobsMap) ?> Lamaran</span>
      </div>
      <?php if (empty($appliedJobsMap)): ?>
        <div class="text-center py-4 text-muted small">
          <i class="bi bi-file-earmark-person fs-2 d-block mb-2 text-muted"></i>
          Anda belum mengirimkan berkas lamaran ke lowongan kerja manapun.<br>
          <a href="#page-lowongan" class="btn btn-link btn-sm text-primary text-decoration-none mt-1" onclick="document.querySelector('.nav-item[data-page=\'lowongan\']').click()">
            <i class="bi bi-briefcase me-1"></i>Lihat Lowongan Tersedia
          </a>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table align-middle table-hover mb-0" style="font-size: 13.5px;">
            <thead>
              <tr>
                <th>Posisi / Perusahaan</th>
                <th>Tanggal Kirim</th>
                <th>Status Berkas</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($appliedJobsMap as $appJobId => $app): ?>
                <?php 
                  $badgeClass = 'bg-warning text-dark';
                  if ($app['status'] === 'Sedang Ditinjau') $badgeClass = 'bg-info text-dark';
                  if ($app['status'] === 'Wawancara') $badgeClass = 'bg-primary text-white';
                  if ($app['status'] === 'Diterima') $badgeClass = 'bg-success text-white';
                  if ($app['status'] === 'Ditolak') $badgeClass = 'bg-danger text-white';
                ?>
                <tr style="cursor: pointer;" onclick="openJobModal(<?= $appJobId ?>)">
                  <td>
                    <div class="fw-bold text-primary"><?= htmlspecialchars($app['title']) ?></div>
                    <div class="text-muted small" style="font-size: 11px;"><?= htmlspecialchars($app['company']) ?> &bull; <?= htmlspecialchars($app['location']) ?></div>
                  </td>
                  <td>
                    <?= date('d M Y, H:i', strtotime($app['applied_at'])) ?>
                  </td>
                  <td>
                    <span class="badge px-3 py-1.5 rounded-pill <?= $badgeClass ?>"><?= $app['status'] ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- MODAL CETAK DOKUMEN ALUMNI (PRINT PREVIEW & PDF DOWNLOAD)       -->
<!-- ============================================================== -->
<div class="modal fade" id="modal-cetak-dokumen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px; overflow:hidden;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <h5 class="modal-title fw-bold text-admin-primary d-flex align-items-center gap-2">
          <i class="bi bi-printer-fill text-primary"></i> Cetak Dokumen Data Alumni
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      
      <div class="modal-body p-3 p-md-4 text-center bg-light">
        <p class="text-muted small mb-3">Pratinjau cetak resmi Dokumen Data Alumni Universitas Hang Tuah Pekanbaru. Klik tombol cetak untuk mencetak langsung ke kertas A4 atau menyimpannya sebagai file PDF.</p>

        <!-- Printable Document Area inside Modal -->
        <div class="d-flex justify-content-center py-2 overflow-x-auto">
          <div class="dokumen-data-alumni-sheet text-start shadow" id="printable-dokumen-alumni">
            <!-- KOP SURAT -->
            <div class="dokumen-kop">
              <div class="dokumen-logo-wrap text-start">
                <img src="<?= htmlspecialchars(getSetting('campus_logo', 'assets/logo_univ.png')) ?>" alt="Logo Kampus" class="dokumen-logo">
              </div>
              <div class="dokumen-header-text">
                <div class="kop-title-sub"><?= htmlspecialchars(getSetting('system_title', 'TRACER STUDY ALUMNI')) ?></div>
                <div class="kop-title-main"><?= htmlspecialchars(getSetting('campus_name', 'UNIVERSITAS HANG TUAH PEKANBARU')) ?></div>
                <div class="kop-address"><?= htmlspecialchars(getSetting('campus_address', 'Jl. Mustafa Sari No. 5 Tangkerang Selatan, Pekanbaru - Riau')) ?></div>
                <div class="kop-contact">Website: <?= htmlspecialchars(getSetting('campus_website', 'www.htp.ac.id')) ?> | Email: <?= htmlspecialchars(getSetting('campus_email', 'info@htp.ac.id')) ?></div>
              </div>
            </div>
            <div class="dokumen-double-line"></div>

            <!-- TITLE -->
            <div class="dokumen-title-section text-center my-3">
              <div class="dokumen-main-title">DOKUMEN DATA ALUMNI</div>
              <div class="dokumen-doc-number">Nomor Dokumen : <?= $nomorDokumen ?></div>
            </div>

            <!-- TABEL 1: IDENTITAS ALUMNI -->
            <table class="table-dokumen">
              <thead>
                <tr>
                  <th colspan="2">IDENTITAS ALUMNI</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="col-label">Nama Lengkap</td>
                  <td class="col-val text-uppercase fw-bold"><?= htmlspecialchars($currentUser['name']) ?></td>
                </tr>
                <tr>
                  <td class="col-label">NIM</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['username']) ?></td>
                </tr>
                <tr>
                  <td class="col-label">NIK</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['nik'] ?? '0') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Program Studi</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['program'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Tempat / Tanggal Lahir</td>
                  <td class="col-val"><?= htmlspecialchars($ttlStr) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Kontak</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['phone'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Email</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['email'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Alamat</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['address'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Tahun Masuk</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['angkatan'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">Tahun Lulus</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['tahun_lulus'] ?? '-') ?></td>
                </tr>
                <tr>
                  <td class="col-label">IPK</td>
                  <td class="col-val"><?= htmlspecialchars($currentUser['ipk'] ?? '-') ?></td>
                </tr>
              </tbody>
            </table>

            <!-- TABEL 2: INFORMASI TRACER STUDY -->
            <table class="table-dokumen">
              <thead>
                <tr>
                  <th colspan="2">INFORMASI TRACER STUDY</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="col-label">Status Kerja</td>
                  <td class="col-val text-uppercase fw-bold"><?= htmlspecialchars($statusKerjaUpper) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Nama Instansi</td>
                  <td class="col-val"><?= htmlspecialchars($namaInstansiDoc) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Jabatan</td>
                  <td class="col-val"><?= htmlspecialchars($jabatanDoc) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Bidang Pekerjaan</td>
                  <td class="col-val"><?= htmlspecialchars($bidangPekerjaanDoc) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Masa Tunggu Kerja</td>
                  <td class="col-val"><?= htmlspecialchars($masaTungguDoc) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Gaji</td>
                  <td class="col-val"><?= htmlspecialchars($gajiDoc) ?></td>
                </tr>
                <tr>
                  <td class="col-label">Lanjut Studi</td>
                  <td class="col-val text-uppercase"><?= htmlspecialchars($lanjutStudiDoc) ?></td>
                </tr>
              </tbody>
            </table>

            <!-- PENGESAHAN / TANDA TANGAN -->
            <div class="dokumen-signature-wrapper d-flex justify-content-end">
              <div class="dokumen-signature-box text-center">
                <div class="sig-date"><?= htmlspecialchars(getSetting('campus_city', 'Pekanbaru')) ?>, <?= $currentIndoDate ?></div>
                <div class="sig-role fw-semibold"><?= htmlspecialchars(getSetting('officer_position', 'Kepala Bagian Kemahasiswaan dan Alumni')) ?></div>
                <div class="sig-name"><?= htmlspecialchars(getSetting('officer_name', 'Bd. Rika Adriyani, SKM., M.Kes')) ?></div>
                <?php $sigNip = getSetting('officer_nip', ''); if (!empty($sigNip) && $sigNip !== '-'): ?>
                  <div class="sig-nip text-muted fw-semibold" style="font-size: 11px; margin-top: 2px;">NIP. <?= htmlspecialchars($sigNip) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- FOOTER ELEKTRONIK -->
            <div class="dokumen-footer-note text-center">
              <div>Dokumen ini dicetak secara elektronik melalui Sistem Tracer Study <?= htmlspecialchars(getSetting('campus_name', 'UNIVERSITAS HANG TUAH PEKANBARU')) ?></div>
              <div>Dicetak pada <?= $currentPrintTimestamp ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer bg-light border-top py-2.5 px-4 d-flex justify-content-between flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" style="border-radius:10px;">
          Tutup
        </button>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-primary btn-sm px-4 d-flex align-items-center gap-1.5 shadow-sm" onclick="executeDokumenPrint()" style="border-radius:10px; background:#0f2460; border-color:#0f2460;">
            <i class="bi bi-printer-fill"></i> <span>Cetak Sekarang (Print / PDF)</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================== -->
<!-- JAVASCRIPT LOGIC UNTUK PROFIL ALUMNI & DOKUMEN                 -->
<!-- ============================================================== -->
<script>
let bsDokumenPrintModal;
document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('modal-cetak-dokumen');
  if (modalEl) {
    bsDokumenPrintModal = new bootstrap.Modal(modalEl);
  }

  // Listener ganti foto profil alumni
  const photoInput = document.getElementById('alumni-photo-input');
  if (photoInput) {
    photoInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        uploadAlumniPhoto(this.files[0]);
      }
    });
  }
});

// Buka Modal Cetak Dokumen Alumni
function openDokumenPrintModal() {
  if (bsDokumenPrintModal) {
    bsDokumenPrintModal.show();
  }
}

// Eksekusi Print Browser
function executeDokumenPrint() {
  window.print();
}

// Toggling Subform Karir
function toggleCareerSubforms() {
  const bVal = document.querySelector('input[name="career_status"]:checked')?.value || 'bekerja';
  const subBekerja   = document.getElementById('subform-bekerja');
  const subWirausaha = document.getElementById('subform-wirausaha');
  const subMencari   = document.getElementById('subform-mencari');

  if (subBekerja)   subBekerja.classList.toggle('d-none', bVal !== 'bekerja');
  if (subWirausaha) subWirausaha.classList.toggle('d-none', bVal !== 'wirausaha');
  if (subMencari)   subMencari.classList.toggle('d-none', !['mencari_kerja', 'belum_bekerja'].includes(bVal));
}

// Toggling Subform Studi Lanjut
function toggleStudiLanjutSubforms() {
  const sVal = document.querySelector('input[name="studi_lanjut"]:checked')?.value || 'tidak';
  const subYa    = document.getElementById('subform-studi-ya');
  const subTidak = document.getElementById('subform-studi-tidak');

  if (subYa)    subYa.classList.toggle('d-none', sVal !== 'ya');
  if (subTidak) subTidak.classList.toggle('d-none', sVal === 'ya');
}

// Navigasi pill scroll halus
function activateProfilTab(btn) {
  document.querySelectorAll('#page-profil .no-scrollbar a').forEach(el => el.classList.remove('active'));
  btn.classList.add('active');
}

// Upload Foto Alumni Ajax
function uploadAlumniPhoto(file) {
  const statusEl = document.getElementById('alumni-photo-status');
  if (statusEl) {
    statusEl.className = 'small fw-semibold text-primary mt-2 mb-0 d-block';
    statusEl.textContent = 'Mengunggah foto...';
  }

  const fd = new FormData();
  fd.append('avatar', file);
  fd.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>');

  fetch('api/upload_avatar.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      if (data.success && data.avatar_url) {
        if (statusEl) {
          statusEl.className = 'small fw-semibold text-success mt-2 mb-0 d-block';
          statusEl.textContent = 'Foto berhasil diperbarui!';
          setTimeout(() => statusEl.classList.add('d-none'), 3000);
        }
        document.querySelectorAll('.profile-user-avatar, .navbar-user-avatar').forEach(img => {
          img.src = data.avatar_url;
        });
      } else {
        if (statusEl) {
          statusEl.className = 'small fw-semibold text-danger mt-2 mb-0 d-block';
          statusEl.textContent = data.message || 'Gagal mengunggah foto.';
        }
      }
    })
    .catch(() => {
      if (statusEl) {
        statusEl.className = 'small fw-semibold text-danger mt-2 mb-0 d-block';
        statusEl.textContent = 'Terjadi kesalahan jaringan saat mengunggah foto.';
      }
    });
}

// Simpan Terpadu Profil Alumni (Biodata, Karir, Studi Lanjut)
function submitUnifiedAlumniProfile(e) {
  e.preventDefault();
  const form = document.getElementById('alumni-unified-form');
  const btn = document.getElementById('btn-save-alumni-profile');
  const spinner = document.getElementById('save-unified-spinner');
  const msgEl = document.getElementById('save-unified-msg');

  if (btn) btn.disabled = true;
  if (spinner) spinner.classList.remove('d-none');
  if (msgEl) {
    msgEl.className = 'small fw-semibold text-primary';
    msgEl.textContent = 'Menyimpan perubahan profil alumni...';
  }

  const fd = new FormData(form);

  fetch('api/save_alumni_profile.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      if (btn) btn.disabled = false;
      if (spinner) spinner.classList.add('d-none');

      if (data.success) {
        if (msgEl) {
          msgEl.className = 'small fw-semibold text-success';
          msgEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> ' + (data.message || 'Perubahan berhasil disimpan!');
        }

        // Perbarui teks di seluruh UI (nama, status badge, dll)
        const newName = fd.get('name');
        if (newName) {
          document.querySelectorAll('.profile-user-name, .navbar-user-name').forEach(el => el.textContent = newName);
        }
        if (data.status_label) {
          document.querySelectorAll('.profile-user-status').forEach(el => el.textContent = data.status_label);
        }

        // Tampilkan toast / floating notif bila ada
        if (typeof showToast === 'function') {
          showToast(data.message, 'success');
        }
      } else {
        if (msgEl) {
          msgEl.className = 'small fw-semibold text-danger';
          msgEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> ' + (data.message || 'Gagal menyimpan perubahan.');
        }
      }
    })
    .catch(err => {
      console.error(err);
      if (btn) btn.disabled = false;
      if (spinner) spinner.classList.add('d-none');
      if (msgEl) {
        msgEl.className = 'small fw-semibold text-danger';
        msgEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan jaringan. Silakan coba lagi.';
      }
    });
}
</script>
