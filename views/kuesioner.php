<?php
$currentUser = $currentUser ?? [];
$tkIdentitas = $tkIdentitas ?? [];
$tkAnswers   = $tkAnswers ?? [];
$questionnaireProgress = (int)($questionnaireProgress ?? 0);

// Default identity values from profile or previous submission
$valNim         = $tkIdentitas['nim'] ?? $currentUser['nim'] ?? '13075008';
$valKodePT      = $tkIdentitas['kode_pt'] ?? '171040';
$valTahunLulus  = $tkIdentitas['tahun_lulus'] ?? $currentUser['angkatan'] ?? '2015';
$valProdi       = $tkIdentitas['kode_prodi'] ?? $currentUser['program'] ?? 'Sistem Informasi';
$valNama        = $tkIdentitas['nama'] ?? $currentUser['name'] ?? 'ZULFADHLI';
$valEmail       = $tkIdentitas['email'] ?? $currentUser['email'] ?? 'zoelfadli.18@gmail.com';
$valTelp        = $tkIdentitas['telp'] ?? $currentUser['phone'] ?? '';
$valNik         = $tkIdentitas['nik'] ?? $currentUser['nik'] ?? '0';
$valNpwp        = $tkIdentitas['npwp'] ?? '';
$valProvinsi    = $tkIdentitas['provinsi'] ?? '';
$valKabupaten   = $tkIdentitas['kabupaten'] ?? '';

// Indonesian Provinces
$provinces = [
  'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung',
  'DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
  'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
  'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
  'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
  'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan', 'Luar Negeri'
];
?>

<style>
  .kuesioner-header-pill {
    background: #ffffff !important;
    color: #0f2460 !important;
    font-size: 12px;
    font-weight: 700;
    gap: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }
  .kuesioner-progress-card {
    background: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 12px;
    min-width: 140px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  }
  .q-badge-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 26px;
    padding: 0 8px;
    border-radius: 999px;
    background-color: #0f2460 !important;
    color: #ffffff !important;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1;
    flex-shrink: 0;
  }
  .table-responsive input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    vertical-align: middle;
  }
  @media (max-width: 576px) {
    .kuesioner-progress-card {
      min-width: 100px;
      padding: 8px 12px !important;
    }
    .kuesioner-progress-card .fs-4 {
      font-size: 1.25rem !important;
    }
  }
</style>

<!-- ══ Kuesioner Tracer Study Alumni ══ -->
<section class="page-section" id="page-kuesioner">
  
  <!-- Header Banner -->
  <div class="rounded-4 p-4 mb-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent));">
    <!-- SVG background decoration -->
    <svg viewBox="0 0 24 24" fill="currentColor" class="position-absolute" style="right:20px; bottom:-20px; width:140px; height:140px; opacity:0.08; color:#ffffff; pointer-events:none;">
      <path d="M12 3L1 9L12 15L21 10.09V17H23V9M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z"/>
    </svg>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative" style="z-index:2;">
      <div>
        <div class="d-inline-flex align-items-center rounded-pill px-3 py-1 mb-2 shadow-sm kuesioner-header-pill">
          <i class="bi bi-mortarboard-fill text-warning" style="font-size: 14px;"></i>
          <span style="color: #0f2460;">Standar Dikti / Kemendikbudristek</span>
        </div>
        <h4 class="fw-bold mb-1 text-white">Kuesioner Tracer Study Alumni</h4>
        <p class="mb-0 opacity-75 small text-white">Partisipasi Anda sangat berharga bagi evaluasi mutu kurikulum, akreditasi kampus, dan pengembangan jejaring lulusan <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?>.</p>
      </div>

      <div class="d-flex align-items-center gap-2">
        <div class="p-3 rounded-3 text-center kuesioner-progress-card">
          <div class="fs-4 fw-bold" id="q-progress-val" style="color: #0f2460; font-weight: 800;"><?= $questionnaireProgress ?>%</div>
          <div style="font-size: 11.5px; font-weight: 700; color: #475569;">Status Kelengkapan</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Progress Bar Card -->
  <div class="card border border-light-subtle shadow-sm p-3 mb-4 rounded-3 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-1 small">
      <span class="fw-semibold text-primary" id="q-progress-text">Progress Pengisian Tracer Study: <?= $questionnaireProgress ?>%</span>
      <span class="text-muted fw-semibold" id="q-progress-counter">Terisi otomatis</span>
    </div>
    <div class="progress" style="height: 10px; border-radius: 6px; background-color: #e2e8f0;">
      <div id="q-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: <?= $questionnaireProgress ?>%;"></div>
    </div>
  </div>

  <form id="questionnaire-form">
    <input type="hidden" name="is_tracer_study" value="1">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

    <!-- ══ BAGIAN 1: Identitas Alumni ══ -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white">
      <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-light-subtle">
        <div class="rounded-circle p-2 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width:36px; height:36px;">
          <i class="bi bi-person-vcard-fill fs-5"></i>
        </div>
        <h5 class="fw-bold mb-0 text-admin-primary">Identitas Alumni</h5>
      </div>

      <div class="row g-3">
        <div class="col-md-6 col-lg-3">
          <label class="form-label small fw-semibold text-muted">NIM <span class="text-danger">*</span></label>
          <input type="text" name="identitas[nim]" class="form-control form-control-sm" value="<?= htmlspecialchars($valNim) ?>" required>
        </div>

        <div class="col-md-6 col-lg-3">
          <label class="form-label small fw-semibold text-muted">Kode PT</label>
          <input type="text" name="identitas[kode_pt]" class="form-control form-control-sm" value="<?= htmlspecialchars($valKodePT) ?>">
        </div>

        <div class="col-md-6 col-lg-3">
          <label class="form-label small fw-semibold text-muted">Tahun Lulus <span class="text-danger">*</span></label>
          <input type="number" name="identitas[tahun_lulus]" class="form-control form-control-sm" value="<?= htmlspecialchars($valTahunLulus) ?>" required>
        </div>

        <div class="col-md-6 col-lg-3">
          <label class="form-label small fw-semibold text-muted">Kode / Nama Prodi <span class="text-danger">*</span></label>
          <input type="text" name="identitas[kode_prodi]" class="form-control form-control-sm" value="<?= htmlspecialchars($valProdi) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="identitas[nama]" class="form-control form-control-sm" value="<?= htmlspecialchars($valNama) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Email Aktif <span class="text-danger">*</span></label>
          <input type="email" name="identitas[email]" class="form-control form-control-sm" value="<?= htmlspecialchars($valEmail) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
          <input type="tel" name="identitas[telp]" class="form-control form-control-sm" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($valTelp) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">NIK (Nomor Induk Kependudukan)</label>
          <input type="text" name="identitas[nik]" class="form-control form-control-sm" placeholder="16 digit NIK" value="<?= htmlspecialchars($valNik) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">NPWP</label>
          <input type="text" name="identitas[npwp]" class="form-control form-control-sm" placeholder="Nomor NPWP jika ada" value="<?= htmlspecialchars($valNpwp) ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Provinsi Domisili Saat Ini <span class="text-danger">*</span></label>
          <select name="identitas[provinsi]" class="form-select form-select-sm" required>
            <option value="">Pilih Provinsi</option>
            <?php foreach ($provinces as $p): ?>
              <option value="<?= $p ?>" <?= ($valProvinsi === $p) ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Kabupaten / Kota Domisili <span class="text-danger">*</span></label>
          <input type="text" name="identitas[kabupaten]" class="form-control form-control-sm" placeholder="Contoh: Kota Bandung, Kab. Sleman" value="<?= htmlspecialchars($valKabupaten) ?>" required>
        </div>
      </div>
    </div>

    <!-- ══ BAGIAN 2: Kuesioner Wajib ══ -->

    <!-- Q1. Status Anda Saat Ini -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">1</span>
        <span>Jelaskan Status Anda Saat Ini <span class="text-danger">*</span></span>
      </div>
      <?php
      $ansQ1 = $tkAnswers['status_saat_ini'] ?? '';
      $optsQ1 = [
        'Bekerja (full time/part time)',
        'Belum Memungkinkan Bekerja',
        'Wiraswasta',
        'Melanjutkan Pendidikan',
        'Tidak Bekerja Tetapi Sedang Mencari Kerja'
      ];
      ?>
      <div class="d-flex flex-column gap-2 ms-1">
        <?php foreach ($optsQ1 as $opt): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="kuesioner[status_saat_ini]" id="q1_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ1 === $opt) ? 'checked' : '' ?> required>
            <label class="form-check-label small" for="q1_<?= md5($opt) ?>">
              <?= $opt ?>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Q2-3. Pekerjaan dan Pendapatan -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">2-3</span>
        <span>Pekerjaan dan Pendapatan</span>
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label small fw-semibold text-muted">Apakah Anda mendapatkan pekerjaan ≤ 6 bulan setelah lulus?</label>
          <?php $ansQ2 = $tkAnswers['dapat_kerja_6_bulan'] ?? ''; ?>
          <div class="d-flex gap-4 mt-1">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="kuesioner[dapat_kerja_6_bulan]" id="q2_ya" value="Ya" <?= ($ansQ2 === 'Ya') ? 'checked' : '' ?>>
              <label class="form-check-label small" for="q2_ya">Ya</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="kuesioner[dapat_kerja_6_bulan]" id="q2_tidak" value="Tidak" <?= ($ansQ2 === 'Tidak') ? 'checked' : '' ?>>
              <label class="form-check-label small" for="q2_tidak">Tidak</label>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Lama mendapatkan pekerjaan (bulan)</label>
          <div class="input-group input-group-sm">
            <input type="number" min="0" max="120" name="kuesioner[lama_dapat_kerja]" class="form-control" placeholder="Contoh: 3" value="<?= htmlspecialchars($tkAnswers['lama_dapat_kerja'] ?? '') ?>">
            <span class="input-group-text">bulan</span>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Pendapatan rata-rata per bulan</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text">Rp</span>
            <input type="number" step="50000" min="0" name="kuesioner[pendapatan_per_bulan]" class="form-control" placeholder="Contoh: 5000000" value="<?= htmlspecialchars($tkAnswers['pendapatan_per_bulan'] ?? '') ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- Q4-7. Informasi Pekerjaan -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">4-7</span>
        <span>Informasi Pekerjaan</span>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Jenis Perusahaan / Instansi</label>
          <?php
          $ansQ4 = $tkAnswers['jenis_perusahaan'] ?? '';
          $optsQ4 = ['Pemerintah', 'BUMN/BUMD', 'Multilateral', 'Non Profit', 'Swasta', 'Wirausaha', 'Lainnya'];
          ?>
          <select name="kuesioner[jenis_perusahaan]" class="form-select form-select-sm">
            <option value="">Pilih Jenis Perusahaan</option>
            <?php foreach ($optsQ4 as $opt): ?>
              <option value="<?= $opt ?>" <?= ($ansQ4 === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Nama Perusahaan / Kantor</label>
          <input type="text" name="kuesioner[nama_perusahaan]" class="form-control form-control-sm" placeholder="Nama kantor tempat bekerja" value="<?= htmlspecialchars($tkAnswers['nama_perusahaan'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Jabatan / Posisi</label>
          <input type="text" name="kuesioner[jabatan]" class="form-control form-control-sm" placeholder="Contoh: IT Support, Web Developer, Supervisor" value="<?= htmlspecialchars($tkAnswers['jabatan'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Tingkat Tempat Kerja</label>
          <?php
          $ansQ7 = $tkAnswers['tingkat_tempat_kerja'] ?? '';
          $optsQ7 = ['Lokal / Wilayah', 'Nasional', 'Multinasional / Internasional'];
          ?>
          <select name="kuesioner[tingkat_tempat_kerja]" class="form-select form-select-sm">
            <option value="">Pilih Tingkat</option>
            <?php foreach ($optsQ7 as $opt): ?>
              <option value="<?= $opt ?>" <?= ($ansQ7 === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <!-- Q8. Studi Lanjut -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">8</span>
        <span>Studi Lanjut (Khusus yang Melanjutkan Pendidikan)</span>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Sumber Biaya</label>
          <?php
          $ansQ8 = $tkAnswers['studi_lanjut_sumber_biaya'] ?? '';
          $optsQ8 = ['Biaya Sendiri / Keluarga', 'Beasiswa Pemerintah', 'Beasiswa Lembaga / Swasta', 'Beasiswa Perguruan Tinggi', 'Lainnya'];
          ?>
          <select name="kuesioner[studi_lanjut_sumber_biaya]" class="form-select form-select-sm">
            <option value="">Pilih Sumber Biaya</option>
            <?php foreach ($optsQ8 as $opt): ?>
              <option value="<?= $opt ?>" <?= ($ansQ8 === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Perguruan Tinggi</label>
          <input type="text" name="kuesioner[studi_lanjut_perguruan_tinggi]" class="form-control form-control-sm" placeholder="Nama kampus studi lanjut" value="<?= htmlspecialchars($tkAnswers['studi_lanjut_perguruan_tinggi'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Program Studi</label>
          <input type="text" name="kuesioner[studi_lanjut_prodi]" class="form-control form-control-sm" placeholder="Prodi studi lanjut" value="<?= htmlspecialchars($tkAnswers['studi_lanjut_prodi'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold text-muted">Tanggal Masuk</label>
          <input type="date" name="kuesioner[studi_lanjut_tanggal_masuk]" class="form-control form-control-sm" value="<?= htmlspecialchars($tkAnswers['studi_lanjut_tanggal_masuk'] ?? '') ?>">
        </div>
      </div>
    </div>

    <!-- Q9-11. Pendidikan dan Kesesuaian Pekerjaan -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">9-11</span>
        <span>Pendidikan dan Kesesuaian Pekerjaan</span>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-semibold text-muted mb-2">Sumber Dana Kuliah</label>
        <?php
        $ansQ9 = $tkAnswers['sumber_dana_kuliah'] ?? '';
        $optsQ9 = [
          'Biaya Sendiri / Keluarga', 'Beasiswa ADIK', 'Beasiswa BIDIKMISI', 'Beasiswa PPA',
          'Beasiswa AFIRMASI', 'Beasiswa Perusahaan / Swasta', 'Lainnya'
        ];
        ?>
        <div class="row g-2">
          <?php foreach ($optsQ9 as $opt): ?>
            <div class="col-sm-6 col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="kuesioner[sumber_dana_kuliah]" id="q9_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ9 === $opt) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="q9_<?= md5($opt) ?>"><?= $opt ?></label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-semibold text-muted mb-2">Seberapa erat hubungan bidang studi dengan pekerjaan Anda?</label>
        <?php
        $ansQ10 = $tkAnswers['hubungan_bidang_studi'] ?? '';
        $optsQ10 = ['Sangat Erat', 'Erat', 'Cukup Erat', 'Kurang Erat', 'Tidak Sama Sekali'];
        ?>
        <div class="row g-2">
          <?php foreach ($optsQ10 as $opt): ?>
            <div class="col-sm-6 col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="kuesioner[hubungan_bidang_studi]" id="q10_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ10 === $opt) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="q10_<?= md5($opt) ?>"><?= $opt ?></label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <label class="form-label small fw-semibold text-muted mb-2">Tingkat pendidikan yang paling sesuai untuk pekerjaan saat ini</label>
        <?php
        $ansQ11 = $tkAnswers['tingkat_pendidikan_sesuai'] ?? '';
        $optsQ11 = ['Setingkat Lebih Tinggi', 'Tingkat Yang Sama', 'Setingkat Lebih Rendah', 'Tidak Perlu Pendidikan Tinggi'];
        ?>
        <div class="row g-2">
          <?php foreach ($optsQ11 as $opt): ?>
            <div class="col-sm-6 col-md-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="kuesioner[tingkat_pendidikan_sesuai]" id="q11_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ11 === $opt) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="q11_<?= md5($opt) ?>"><?= $opt ?></label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Q12. Kompetensi -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-2 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">12</span>
        <span>Kompetensi Lulusan</span>
      </div>
      <p class="text-muted small mb-3">Nilai penguasaan Anda saat lulus (A) dan kebutuhan di dunia kerja (B) dalam skala 1 (Sangat Rendah) hingga 5 (Sangat Tinggi).</p>

      <?php
      $kompetensiList = [
        'etika'       => 'Etika &amp; Integritas',
        'keahlian'    => 'Keahlian Bidang Ilmu (Kompetensi Utama)',
        'binggris'    => 'Bahasa Inggris / Asing',
        'tekno_info'  => 'Teknologi Informasi &amp; Digital'
      ];
      $savedKomp = $tkAnswers['kompetensi'] ?? [];
      ?>

      <div class="d-block d-md-none text-muted mb-2" style="font-size:11px;">
        <i class="bi bi-arrows-expand-vertical me-1 text-primary" style="display:inline-block; transform:rotate(90deg);"></i>
        <span>Geser ke samping untuk melihat seluruh skala 1 s/d 5</span>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center small mb-0" style="min-width: 600px;">
          <thead class="table-light">
            <tr>
              <th rowspan="2" class="align-middle text-start" style="width: 32%;">Aspek Kompetensi</th>
              <th colspan="5" class="fw-bold" style="background-color: #dbeafe; color: #1e3a8a;">A - Penguasaan Saat Lulus</th>
              <th colspan="5" class="fw-bold" style="background-color: #dcfce7; color: #166534;">B - Kebutuhan Dunia Kerja</th>
            </tr>
            <tr style="font-size: 11px;">
              <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
              <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kompetensiList as $kKey => $kLabel): 
              $valA = (int)($savedKomp[$kKey]['a'] ?? 0);
              $valB = (int)($savedKomp[$kKey]['b'] ?? 0);
            ?>
              <tr>
                <td class="text-start fw-semibold text-admin-primary"><?= $kLabel ?></td>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <td>
                    <input type="radio" name="kuesioner[kompetensi][<?= $kKey ?>][a]" value="<?= $i ?>" <?= ($valA === $i) ? 'checked' : '' ?>>
                  </td>
                <?php endfor; ?>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <td>
                    <input type="radio" name="kuesioner[kompetensi][<?= $kKey ?>][b]" value="<?= $i ?>" <?= ($valB === $i) ? 'checked' : '' ?>>
                  </td>
                <?php endfor; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Q13. Penekanan Metode Pembelajaran -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-2 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">13</span>
        <span>Penekanan Metode Pembelajaran</span>
      </div>
      <p class="text-muted small mb-3">Menurut Anda, seberapa besar penekanan pada metode pembelajaran berikut dilaksanakan di program studi Anda?</p>

      <?php
      $metodeList = [
        'perkuliahan'    => 'Perkuliahan',
        'demonstrasi'    => 'Demonstrasi',
        'proyek_riset'   => 'Partisipasi dalam Proyek Riset',
        'magang'         => 'Magang',
        'praktikum'      => 'Praktikum',
        'kerja_lapangan' => 'Kerja Lapangan',
        'diskusi'        => 'Diskusi'
      ];
      $metodeScale = ['Sangat Besar', 'Besar', 'Cukup Besar', 'Kurang Besar', 'Tidak Sama Sekali'];
      $savedMetode = $tkAnswers['metode_pembelajaran'] ?? [];
      ?>

      <div class="d-block d-md-none text-muted mb-2" style="font-size:11px;">
        <i class="bi bi-arrows-expand-vertical me-1 text-primary" style="display:inline-block; transform:rotate(90deg);"></i>
        <span>Geser ke samping untuk melihat seluruh skala metode</span>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center small mb-0" style="min-width: 620px;">
          <thead class="table-light">
            <tr>
              <th class="text-start" style="width: 35%;">Metode Pembelajaran</th>
              <?php foreach ($metodeScale as $s): ?>
                <th style="font-size: 11px;"><?= $s ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($metodeList as $mKey => $mLabel): 
              $currentMVal = $savedMetode[$mKey] ?? '';
            ?>
              <tr>
                <td class="text-start fw-semibold text-admin-primary"><?= $mLabel ?></td>
                <?php foreach ($metodeScale as $s): ?>
                  <td>
                    <input type="radio" name="kuesioner[metode_pembelajaran][<?= $mKey ?>]" value="<?= $s ?>" <?= ($currentMVal === $s) ? 'checked' : '' ?>>
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Q14. Kapan Mulai Mencari Pekerjaan -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-1 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">14</span>
        <span>Kapan Anda mulai mencari pekerjaan?</span>
      </div>
      <p class="text-muted small mb-3"><em>Mohon pekerjaan sambilan tidak dimasukkan.</em></p>

      <?php
      $ansQ14 = $tkAnswers['kapan_mulai_cari_kerja'] ?? '';
      $optsQ14 = ['Sebelum lulus', 'Setelah lulus', 'Saya tidak mencari pekerjaan'];
      ?>
      <div class="d-flex flex-column gap-2 ms-1">
        <?php foreach ($optsQ14 as $opt): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="kuesioner[kapan_mulai_cari_kerja]" id="q14_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ14 === $opt) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="q14_<?= md5($opt) ?>"><?= $opt ?></label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Q15. Bagaimana Anda Mencari Pekerjaan -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-1 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">15</span>
        <span>Bagaimana Anda mencari pekerjaan?</span>
      </div>
      <p class="text-muted small mb-3"><em>Jawaban dapat dipilih lebih dari satu.</em></p>

      <?php
      $optsQ15 = [
        'Iklan koran/majalah/brosur',
        'Melamar tanpa mengetahui lowongan',
        'Bursa atau pameran kerja',
        'Internet / iklan online',
        'Dihubungi perusahaan',
        'Menghubungi Kemenaker',
        'Agen tenaga kerja',
        'Pusat karir kampus',
        'Hubungan alumni',
        'Networking sejak kuliah',
        'Relasi dosen/orang tua/teman',
        'Membangun bisnis sendiri',
        'Penempatan kerja/magang',
        'Melanjutkan tempat kerja saat kuliah',
        'Lainnya'
      ];
      $savedCara = (array)($tkAnswers['cara_cari_kerja'] ?? []);
      ?>
      <div class="row g-2">
        <?php foreach ($optsQ15 as $opt): ?>
          <div class="col-sm-6 col-md-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="kuesioner[cara_cari_kerja][]" id="q15_<?= md5($opt) ?>" value="<?= $opt ?>" <?= in_array($opt, $savedCara) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="q15_<?= md5($opt) ?>"><?= $opt ?></label>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Q16-18. Aktivitas Lamaran Kerja -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">16-18</span>
        <span>Aktivitas Lamaran Kerja</span>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">Jumlah Lamaran yang Dikirim</label>
          <div class="input-group input-group-sm">
            <input type="number" min="0" name="kuesioner[jumlah_lamaran]" class="form-control" placeholder="Contoh: 10" value="<?= htmlspecialchars($tkAnswers['jumlah_lamaran'] ?? '') ?>">
            <span class="input-group-text">perusahaan</span>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">Jumlah Respon Diterima</label>
          <div class="input-group input-group-sm">
            <input type="number" min="0" name="kuesioner[jumlah_respon]" class="form-control" placeholder="Contoh: 4" value="<?= htmlspecialchars($tkAnswers['jumlah_respon'] ?? '') ?>">
            <span class="input-group-text">perusahaan</span>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">Jumlah Wawancara yang Dihadiri</label>
          <div class="input-group input-group-sm">
            <input type="number" min="0" name="kuesioner[jumlah_wawancara]" class="form-control" placeholder="Contoh: 2" value="<?= htmlspecialchars($tkAnswers['jumlah_wawancara'] ?? '') ?>">
            <span class="input-group-text">kali</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Q19. Status Pencarian Kerja -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-3 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">19</span>
        <span>Status Pencarian Kerja Saat Ini</span>
      </div>

      <?php
      $ansQ19 = $tkAnswers['status_pencarian_kerja'] ?? '';
      $optsQ19 = [
        'Tidak',
        'Menunggu hasil lamaran',
        'Akan mulai bekerja dalam 2 minggu',
        'Belum pasti bekerja dalam 2 minggu',
        'Lainnya'
      ];
      ?>
      <div class="d-flex flex-column gap-2 ms-1">
        <?php foreach ($optsQ19 as $opt): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="kuesioner[status_pencarian_kerja]" id="q19_<?= md5($opt) ?>" value="<?= $opt ?>" <?= ($ansQ19 === $opt) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="q19_<?= md5($opt) ?>"><?= $opt ?></label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Q20. Alasan Mengambil Pekerjaan Tidak Sesuai -->
    <div class="card border border-light-subtle shadow-sm p-3 p-md-4 mb-4 rounded-3 bg-white q-card">
      <div class="fw-bold mb-1 text-admin-primary d-flex align-items-center gap-2">
        <span class="q-badge-num">20</span>
        <span>Jika pekerjaan Anda saat ini tidak sesuai dengan pendidikan Anda, mengapa Anda mengambil pekerjaan tersebut?</span>
      </div>
      <p class="text-muted small mb-3"><em>Jawaban dapat dipilih lebih dari satu.</em></p>

      <?php
      $optsQ20 = [
        'Pekerjaan saya sebenarnya sudah sesuai dengan pendidikan.',
        'Belum mendapatkan pekerjaan yang lebih sesuai.',
        'Memiliki prospek karir yang baik.',
        'Lebih menyukai bidang pekerjaan lain.',
        'Dipromosikan ke posisi yang berbeda dari bidang pendidikan.',
        'Pendapatan lebih tinggi.',
        'Pekerjaan lebih aman dan terjamin.',
        'Pekerjaan lebih menarik.',
        'Jam kerja lebih fleksibel atau memungkinkan pekerjaan tambahan.',
        'Lokasi pekerjaan lebih dekat dengan rumah.',
        'Lebih menjamin kebutuhan keluarga.',
        'Sebagai langkah awal dalam meniti karir.'
      ];
      $savedAlasan = (array)($tkAnswers['alasan_tidak_sesuai'] ?? []);
      ?>
      <div class="row g-2 mb-3">
        <?php foreach ($optsQ20 as $opt): ?>
          <div class="col-12 col-md-6">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="kuesioner[alasan_tidak_sesuai][]" id="q20_<?= md5($opt) ?>" value="<?= $opt ?>" <?= in_array($opt, $savedAlasan) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="q20_<?= md5($opt) ?>"><?= $opt ?></label>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-3 pt-3 border-top border-light-subtle">
        <label class="form-label small fw-semibold text-muted">Alasan Lainnya (Tuliskan alasan lainnya jika ada)</label>
        <textarea name="kuesioner[alasan_lainnya]" rows="2" class="form-control" placeholder="Tuliskan alasan lain bila ada..."><?= htmlspecialchars($tkAnswers['alasan_lainnya'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- Submit Action Bar -->
    <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h6 class="fw-bold mb-1 text-admin-primary d-inline-flex align-items-center gap-1.5">
            <i class="bi bi-shield-check text-success fs-5"></i>
            <span>Penyimpanan Data Terenkripsi</span>
          </h6>
          <p class="text-muted small mb-0">Pastikan seluruh data yang Anda masukkan sudah benar sebelum menekan tombol simpan.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button type="submit" id="btn-save-kuesioner" class="btn btn-primary px-4 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3 fw-semibold" style="height:44px; background:#0f2460; border-color:#0f2460; font-size:14px;">
            <span id="btn-save-kuesioner-text" class="d-inline-flex align-items-center gap-2">
              <i class="bi bi-check2-circle fs-5"></i>
              <span>Simpan Kuesioner Tracer Study</span>
            </span>
            <span id="btn-save-kuesioner-spinner" class="d-none d-inline-flex align-items-center gap-2">
              <span class="spinner-border spinner-border-sm"></span>
              <span>Menyimpan...</span>
            </span>
          </button>
        </div>
      </div>

      <div id="questionnaire-error" class="alert alert-danger py-2 px-3 small d-none mt-3 mb-0" style="border-radius:8px;"></div>
      <div id="questionnaire-success" class="alert alert-success py-2 px-3 small d-none mt-3 mb-0" style="border-radius:8px;"></div>
    </div>

  </form>
</section>
