<?php
$isTracerComplete = ((int)$tracerProgress >= 100);
$isQuestionnaireComplete = ((int)$questionnaireProgress >= 100);
?>
    <!-- Dashboard -->
    <section class="page-section active" id="page-dashboard">
      <!-- Welcome Banner with Graduation Cap Silhouette -->
      <div class="rounded-4 p-4 mb-4 text-white position-relative overflow-hidden d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent));">
        <!-- SVG background cap decoration -->
        <svg viewBox="0 0 24 24" fill="currentColor" class="position-absolute" style="right:20px; bottom:-15px; width:125px; height:125px; opacity:0.09; color:#ffffff; pointer-events:none; z-index:1;">
          <path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z"/>
        </svg>
        <div style="position:relative; z-index:2;">
          <h4 class="fw-bold mb-1"><span id="banner-greeting">Selamat pagi</span>, <?= htmlspecialchars($currentUser['name']) ?> <span id="banner-emoji"><i class="bi bi-sun-fill text-warning ms-1"></i></span></h4>
          <p class="mb-0 opacity-75">Selamat datang kembali di <?= htmlspecialchars(getSetting('system_title', 'Alumni Portal')) ?> <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?></p>
        </div>
      </div>

      <?php if (!empty($appliedJobsMap)): ?>
      <div class="card border border-primary-subtle bg-primary-subtle bg-opacity-10 p-3 mb-4 rounded-3 shadow-sm">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2.5">
            <div class="rounded-circle p-2 bg-white text-primary shadow-sm d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:40px; height:40px;">
              <i class="bi bi-send-check-fill fs-5"></i>
            </div>
            <div>
              <div class="fw-bold text-admin-primary" style="font-size:13.5px;">Status Pelacakan Lamaran Kerja</div>
              <p class="text-muted small mb-0" style="font-size:11.5px;">Anda memiliki <strong><?= count($appliedJobsMap) ?> berkas lamaran</strong> yang sedang diproses. Pantau status review secara real-time.</p>
            </div>
          </div>
          <button type="button" class="btn btn-primary btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center justify-content-center gap-1.5 shadow-sm" style="font-size:12px; border-radius:8px; height:34px;" onclick="document.querySelector('.nav-item[data-page=\'profil\']')?.click(); setTimeout(() => document.getElementById('sec-lamaran')?.scrollIntoView({behavior:'smooth'}), 300);">
            <i class="bi bi-clock-history"></i>
            <span>Cek Status Lamaran</span>
          </button>
        </div>
      </div>
      <?php endif; ?>

      <!-- Stats Row -->
      <div class="row g-3 mb-4">
        <div class="col-6">
          <div class="stat-card card p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 gap-md-3">
              <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:46px; height:46px; background:#eff6ff;"><i class="bi bi-people-fill fs-5 fs-md-4" style="color:#1e3a8a;"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold" style="color:#1e3a8a;" id="dash-alumni-count"><?= number_format($alumniCount) ?></div>
                <div class="text-muted" style="font-size:11px;">Alumni Terdaftar</div>
                <div class="small fw-semibold" style="color:#16a34a;font-size:11px;">+<?= $newAlumniCount ?> bulan ini</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-6">
          <div class="stat-card card p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 gap-md-3">
              <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:46px; height:46px; background:#fef3c7;"><i class="bi bi-briefcase-fill fs-5 fs-md-4" style="color:#d97706;"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold" style="color:#1e3a8a;" id="dash-jobs-count"><?= number_format($jobsCount) ?></div>
                <div class="text-muted" style="font-size:11px;">Lowongan Aktif</div>
                <div class="small fw-semibold" style="color:#16a34a;font-size:11px;"><?= $newJobsCount ?> minggu ini</div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- Lowongan Row -->
      <div class="row g-3 mb-4">
        <div class="col-lg-12">
          <div class="content-card p-3 p-md-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="fw-bold mb-0 d-inline-flex align-items-center gap-2" style="color:#1e3a8a;"><i class="bi bi-briefcase-fill"></i><span>Lowongan Terbaru</span></h6>
              <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size:12px; height:32px;" onclick="document.querySelector('.nav-item[data-page=\'lowongan\']').click()">
                <span>Lihat Semua</span>
                <i class="bi bi-arrow-right"></i>
              </button>
            </div>
            <?php if (empty($recentJobs)): ?>
              <p class="text-muted small">Belum ada lowongan terbaru.</p>
            <?php else: ?>
              <?php $jobIcons = ['bi-building', 'bi-bank', 'bi-rocket-takeoff-fill', 'bi-briefcase-fill', 'bi-shop']; ?>
              <div class="row g-3">
              <?php foreach ($recentJobs as $index => $job): ?>
                <div class="col-md-6 col-lg-4">
                  <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 job-item border" style="cursor:pointer;" onclick="openJobModal(<?= $job['id'] ?>)">
                    <span class="fs-5 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:36px; height:36px;"><i class="bi <?= $jobIcons[$index % count($jobIcons)] ?>"></i></span>
                    <div class="min-w-0">
                      <div class="fw-semibold small text-truncate" style="color:#1e3a8a;"><?= htmlspecialchars($job['title']) ?></div>
                      <div class="text-muted" style="font-size:12px;"><?= htmlspecialchars($job['company']) ?></div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Progress Bars -->
      <div class="row g-3">
        <div class="col-lg-6">
          <div class="content-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <h6 class="fw-bold mb-0" style="color:#1e3a8a;"><i class="bi bi-bar-chart-fill me-2"></i>Progress Tracer Study</h6>
              <?php if (!$isTracerComplete): ?>
                <button class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold" style="font-size:12px; color:#1e3a8a;" onclick="document.querySelector('.nav-item[data-page=\'profil\']').click()">
                  Lanjutkan <i class="bi bi-arrow-right-short"></i>
                </button>
              <?php endif; ?>
            </div>
            <div id="dash-tracer-desc" class="mb-3">
              <?php if ($isTracerComplete): ?>
                <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Terima kasih, data Anda sudah lengkap!</span>
              <?php else: ?>
                <span class="text-muted small">Bantu kami melengkapi data alumni dengan mengisi tracer study.</span>
              <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-3">
              <div class="flex-grow-1">
                <div class="progress">
                  <div id="dash-tracer-progress-bar" class="progress-bar <?= $isTracerComplete ? 'bg-success' : '' ?>" style="width:<?= $tracerProgress ?>%;<?= !$isTracerComplete ? 'background:#1e3a8a;' : '' ?>"></div>
                </div>
              </div>
              <span class="fw-bold small" id="dash-tracer-progress-text"><?= $tracerProgress ?>%</span>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="content-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <h6 class="fw-bold mb-0" style="color:#1e3a8a;"><i class="bi bi-clipboard2-check-fill me-2"></i>Progress Kuesioner</h6>
              <?php if (!$isQuestionnaireComplete): ?>
                <button class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold" style="font-size:12px; color:#059669;" onclick="document.querySelector('.nav-item[data-page=\'kuesioner\']').click()">
                  Lanjutkan <i class="bi bi-arrow-right-short"></i>
                </button>
              <?php endif; ?>
            </div>
            <div id="dash-questionnaire-desc" class="mb-3">
              <?php if ($isQuestionnaireComplete): ?>
                <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Terima kasih, data Anda sudah lengkap!</span>
              <?php else: ?>
                <span class="text-muted small">Isi kuesioner alumni untuk membantu evaluasi kampus.</span>
              <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-3">
              <div class="flex-grow-1">
                <div class="progress">
                  <div id="dash-questionnaire-progress-bar" class="progress-bar <?= $isQuestionnaireComplete ? 'bg-success' : '' ?>" style="width:<?= $questionnaireProgress ?>%;<?= !$isQuestionnaireComplete ? 'background:#059669;' : '' ?>"></div>
                </div>
              </div>
              <span class="fw-bold small" id="dash-questionnaire-progress-text"><?= $questionnaireProgress ?>%</span>
            </div>
          </div>
        </div>
      </div>

      <style>
        .job-item {
          transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .job-item:hover {
          transform: translateY(-2px);
          box-shadow: 0 6px 12px rgba(30, 58, 138, 0.08);
          border-color: #3b82f6 !important;
        }
        @media (max-width: 576px) {
          .stat-card {
            padding: 12px 10px !important;
          }
          .stat-card .rounded-3 {
            width: 38px !important;
            height: 38px !important;
          }
          .stat-card .fs-5 {
            font-size: 1.15rem !important;
          }
        }
      </style>
    </section>
