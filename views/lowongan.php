    <!-- Lowongan -->
    <section class="page-section" id="page-lowongan">
      <!-- Header -->
      <div class="rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent));">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
          <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-briefcase-fill me-2"></i>Lowongan Kerja</h4>
            <p class="mb-0 opacity-75">Temukan peluang karir terbaik untuk alumni <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?></p>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="rounded-pill shadow-sm px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="background:#ffffff; color:#166534; font-size:13px;">
              <i class="bi bi-briefcase-fill text-success" style="font-size:13px;"></i>
              <span><?= number_format($jobsCount) ?> Lowongan Aktif</span>
            </span>
          </div>
        </div>
      </div>

      <!-- Search & Filter Bar (Compact & Mobile-Optimized) -->
      <div class="content-card p-3 mb-4">
        <div class="row g-2 align-items-center mb-2">
          <div class="col-12">
            <div class="input-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" id="lowongan-search" class="form-control border-start-0 ps-0" placeholder="Cari posisi, perusahaan, atau lokasi...">
              <button class="btn btn-outline-secondary d-none" id="lowongan-clear-search" type="button" onclick="clearLowonganSearch()" title="Hapus pencarian">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Horizontal Scrollable Type Pills (Zero clutter on mobile) -->
        <div class="d-flex align-items-center justify-content-between pt-1">
          <div class="filter-pill-scroll no-scrollbar flex-grow-1" id="lowongan-type-pills">
            <button type="button" class="filter-pill-btn active" data-type="" onclick="setLowonganTypeFilter('', this)">
              Semua Tipe
            </button>
            <button type="button" class="filter-pill-btn" data-type="Full Time" onclick="setLowonganTypeFilter('Full Time', this)">
              Full Time
            </button>
            <button type="button" class="filter-pill-btn" data-type="Part Time" onclick="setLowonganTypeFilter('Part Time', this)">
              Part Time
            </button>
            <button type="button" class="filter-pill-btn" data-type="Contract" onclick="setLowonganTypeFilter('Contract', this)">
              Contract
            </button>
            <button type="button" class="filter-pill-btn" data-type="Freelance" onclick="setLowonganTypeFilter('Freelance', this)">
              Freelance
            </button>
            <button type="button" class="filter-pill-btn" data-type="Internship" onclick="setLowonganTypeFilter('Internship', this)">
              Internship
            </button>
          </div>
          <button id="lowongan-reset-btn" class="btn btn-sm btn-link text-danger text-decoration-none d-none flex-shrink-0 ms-2" onclick="resetLowonganFilter()" style="font-size:12px;">
            <i class="bi bi-arrow-counterclockwise"></i> Reset
          </button>
        </div>
        <input type="hidden" id="lowongan-filter-type" value="">
      </div>

      <!-- Results count -->
      <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="text-muted small mb-0" id="lowongan-count-label">
          Menampilkan <strong><?= count($allJobs) ?></strong> lowongan
        </p>
      </div>

      <!-- Job Cards Grid -->
      <div class="row g-3" id="lowongan-grid">
        <?php if (empty($allJobs)): ?>
        <div class="col-12">
          <div class="content-card p-5 text-center">
            <i class="bi bi-briefcase fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold text-muted">Belum ada lowongan tersedia</h5>
            <p class="text-muted small">Pantau terus halaman ini untuk mendapatkan informasi lowongan terbaru.</p>
          </div>
        </div>
        <?php else: ?>
        <?php
          $typeColors = [
            'Full Time'  => ['bg' => '#dcfce7', 'text' => '#16a34a'],
            'Part Time'  => ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
            'Contract'   => ['bg' => '#fef3c7', 'text' => '#d97706'],
            'Freelance'  => ['bg' => '#ede9fe', 'text' => '#7c3aed'],
            'Internship' => ['bg' => '#fee2e2', 'text' => '#dc2626'],
          ];
        ?>
        <?php foreach ($allJobs as $job): ?>
        <?php
          $type = $job['type'];
          $tc = $typeColors[$type] ?? ['bg' => '#f1f5f9', 'text' => '#64748b'];
          $isExpired = !empty($job['deadline']) && strtotime($job['deadline']) < time();
        ?>
        <div class="col-md-6 col-lg-4 lowongan-card-wrapper"
             data-id="<?= $job['id'] ?>"
             data-title="<?= strtolower(htmlspecialchars($job['title'])) ?>"
             data-company="<?= strtolower(htmlspecialchars($job['company'])) ?>"
             data-location="<?= strtolower(htmlspecialchars($job['location'])) ?>"
             data-type="<?= htmlspecialchars($job['type']) ?>">
          <div class="card border-0 shadow-sm h-100 lowongan-job-card" style="border-radius:16px;cursor:pointer;transition:transform .2s,box-shadow .2s;<?= $isExpired ? 'opacity:0.7;' : '' ?>" onclick="openJobModal(<?= $job['id'] ?>)">
            <!-- Thumbnail -->
            <?php if (!empty($job['thumbnail'])): ?>
              <img src="<?= htmlspecialchars($job['thumbnail']) ?>" alt="<?= htmlspecialchars($job['company']) ?>" 
                   style="width:100%;height:140px;object-fit:cover;border-radius:16px 16px 0 0;">
            <?php else: ?>
              <div style="width:100%;height:100px;border-radius:16px 16px 0 0;background:linear-gradient(135deg,var(--theme-primary),var(--theme-accent));display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-briefcase-fill text-white" style="font-size:36px;opacity:0.7;"></i>
              </div>
            <?php endif; ?>

            <div class="card-body p-3">
              <!-- Type Badge + Expired -->
              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background:<?= $tc['bg'] ?>;color:<?= $tc['text'] ?>;font-size:11px;">
                  <?= htmlspecialchars($job['type']) ?>
                </span>
                <?php if ($isExpired): ?>
                  <span class="badge bg-danger-subtle text-danger" style="font-size:10px;">Expired</span>
                <?php elseif (!empty($job['deadline'])): ?>
                  <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size:10px;">
                    <i class="bi bi-clock me-1"></i><?= date('d M', strtotime($job['deadline'])) ?>
                  </span>
                <?php endif; ?>
              </div>

              <!-- Title & Company -->
              <h6 class="fw-bold mb-1" style="color:#1e3a8a;font-size:14px;"><?= htmlspecialchars($job['title']) ?></h6>
              <p class="text-muted small mb-2 d-flex align-items-center gap-1">
                <i class="bi bi-building"></i> <?= htmlspecialchars($job['company']) ?>
              </p>

              <hr class="my-2" style="border-color:#e5e7eb;">

              <div class="d-flex flex-wrap gap-1">
                <span class="badge bg-light text-dark border d-flex align-items-center gap-1" style="font-size:10px;">
                  <i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($job['location']) ?>
                </span>
                <span class="badge bg-light text-dark border d-flex align-items-center gap-1" style="font-size:10px;">
                  <i class="bi bi-cash-stack text-success"></i> <?= htmlspecialchars($job['salary']) ?>
                </span>
              </div>

              <?php 
                $isApplied = isset($appliedJobsMap[$job['id']]);
                $appliedStatus = $isApplied ? $appliedJobsMap[$job['id']]['status'] : null;
              ?>

              <?php if ($isApplied): ?>
                <?php
                  $appStatusBadge = 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
                  $appStatusIcon = 'bi-hourglass-split';
                  if ($appliedStatus === 'Sedang Ditinjau') {
                    $appStatusBadge = 'bg-info-subtle text-primary border border-info-subtle';
                    $appStatusIcon = 'bi-search';
                  } elseif ($appliedStatus === 'Wawancara') {
                    $appStatusBadge = 'bg-primary-subtle text-primary border border-primary-subtle';
                    $appStatusIcon = 'bi-person-video';
                  } elseif ($appliedStatus === 'Diterima') {
                    $appStatusBadge = 'bg-success-subtle text-success-emphasis border border-success-subtle';
                    $appStatusIcon = 'bi-check-circle-fill';
                  } elseif ($appliedStatus === 'Ditolak') {
                    $appStatusBadge = 'bg-danger-subtle text-danger border border-danger-subtle';
                    $appStatusIcon = 'bi-x-circle-fill';
                  }
                ?>
                <div class="mt-2">
                  <span class="badge <?= $appStatusBadge ?> px-2 py-1 d-inline-flex align-items-center gap-1" style="font-size:11px; border-radius:6px;">
                    <i class="bi <?= $appStatusIcon ?>"></i> Sudah Dilamar: <?= htmlspecialchars($appliedStatus) ?>
                  </span>
                </div>
              <?php elseif (!empty($job['apply_url'])): ?>
              <div class="mt-2">
                <span class="badge bg-success-subtle text-success-emphasis" style="font-size:10px;">
                  <i class="bi bi-send-check me-1"></i>Bisa Langsung Lamar
                </span>
              </div>
              <?php endif; ?>

              <p class="text-muted mb-0 mt-2" style="font-size:10px;">
                <i class="bi bi-clock me-1"></i>Diposting <?= date('d M Y', strtotime($job['created_at'])) ?>
              </p>

              <!-- Action Button -->
              <div class="mt-3">
                <?php if ($isApplied): ?>
                <button onclick="openJobModal(<?= $job['id'] ?>); event.stopPropagation();"
                  class="btn btn-outline-primary btn-sm w-100 fw-semibold d-flex align-items-center justify-content-center gap-1"
                  style="border-radius:10px; font-size:12px;">
                  <i class="bi bi-file-earmark-check-fill text-primary"></i> Detail &amp; Status Lamaran
                </button>
                <?php else: ?>
                <button onclick="openJobModal(<?= $job['id'] ?>); event.stopPropagation();"
                  class="btn btn-primary btn-sm w-100 fw-semibold d-flex align-items-center justify-content-center gap-1"
                  style="border-radius:10px; font-size:12px;">
                  <i class="bi bi-send-check-fill"></i> Detail &amp; Kirim Berkas
                </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Empty state after filter -->
      <div id="lowongan-no-result" class="d-none col-12 mt-3">
        <div class="content-card p-5 text-center">
          <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
          <h5 class="fw-bold text-muted">Tidak ada hasil ditemukan</h5>
          <p class="text-muted small">Coba kata kunci atau filter yang berbeda.</p>
          <button class="btn btn-outline-primary btn-sm" onclick="resetLowonganFilter()">Reset Filter</button>
        </div>
      </div>
    </section>

    <style>
      .lowongan-job-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(30,58,138,0.13) !important;
      }
    </style>

    <script>
    function setLowonganTypeFilter(type, btnEl) {
      document.getElementById('lowongan-filter-type').value = type;
      document.querySelectorAll('#lowongan-type-pills .filter-pill-btn').forEach(btn => btn.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      filterLowongan();
    }

    function clearLowonganSearch() {
      const searchInput = document.getElementById('lowongan-search');
      if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
        filterLowongan();
      }
    }

    function filterLowongan() {
      const searchInput  = document.getElementById('lowongan-search');
      const filterSelect = document.getElementById('lowongan-filter-type');
      const noResult     = document.getElementById('lowongan-no-result');
      const countLabel   = document.getElementById('lowongan-count-label');
      const clearBtn     = document.getElementById('lowongan-clear-search');
      const resetBtn     = document.getElementById('lowongan-reset-btn');

      const query = (searchInput?.value || '').trim().toLowerCase();
      const type  = filterSelect?.value || '';

      if (clearBtn) clearBtn.classList.toggle('d-none', query.length === 0);
      if (resetBtn) resetBtn.classList.toggle('d-none', query.length === 0 && type === '');

      const cards = document.querySelectorAll('.lowongan-card-wrapper');
      let visible = 0;
      cards.forEach(card => {
        const matchText = !query ||
          card.dataset.title.includes(query) ||
          card.dataset.company.includes(query) ||
          card.dataset.location.includes(query);
        const matchType = !type || card.dataset.type === type;
        const show = matchText && matchType;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      if (countLabel) countLabel.innerHTML = `Menampilkan <strong>${visible}</strong> lowongan`;
      if (noResult) noResult.classList.toggle('d-none', visible > 0);
    }

    function resetLowonganFilter() {
      const searchInput = document.getElementById('lowongan-search');
      if (searchInput) searchInput.value = '';
      setLowonganTypeFilter('', document.querySelector('#lowongan-type-pills .filter-pill-btn[data-type=""]'));
    }

    document.addEventListener('DOMContentLoaded', function() {
      const searchInput = document.getElementById('lowongan-search');
      if (searchInput) {
        searchInput.addEventListener('input', filterLowongan);
      }
    });
    </script>
