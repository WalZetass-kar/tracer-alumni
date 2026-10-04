      <!-- Footer Claim -->
      <footer class="mt-5 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted" style="font-size: 11.5px;">
        <div>&copy; <?= date('Y') ?> Tracer Study Alumni. Hak Cipta Dilindungi.</div>
        <div>
          Developed by <a href="https://github.com/WalZetass-Kar" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-secondary"><i class="bi bi-github me-1"></i>WalZetass-Kar</a>
        </div>
      </footer>
    </div><!-- end p-4 -->
  </div><!-- end main-content -->

  <!-- Search Modal (Modern Spotlight Layout) -->
  <div class="modal fade" id="search-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="p-3 border-bottom d-flex align-items-center gap-2 bg-white">
          <i class="bi bi-search text-muted fs-5 ms-2"></i>
          <input id="search-input" type="text" class="form-control border-0 shadow-none px-2 py-1 fs-6" placeholder="Ketik kata kunci (berita, lowongan, posisi, alumni)..." autocomplete="off">
          <kbd class="bg-light text-muted border px-2 py-1 rounded small d-none d-sm-inline" style="font-size:11px;">ESC</kbd>
          <button type="button" id="search-close" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-3 p-md-4" id="search-results" style="max-height: 400px; overflow-y: auto;">
          <div class="text-center py-4 text-muted">
            <i class="bi bi-search fs-2 d-block mb-2 text-muted opacity-50"></i>
            <p class="mb-0 small">Ketik minimal 2 karakter untuk mulai mencari informasi.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Job Detail Modal (Clean Institutional Layout) -->
  <div class="modal fade" id="job-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg">
        <!-- Clean Institutional Header -->
        <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <div id="job-modal-avatar-box" class="rounded-3 border d-flex align-items-center justify-content-center bg-light flex-shrink-0" style="width:48px;height:48px;overflow:hidden;">
              <img id="job-modal-thumb" src="" alt="" style="width:100%;height:100%;object-fit:contain;display:none;">
              <div id="job-modal-thumb-placeholder" class="text-primary fw-bold fs-5">
                <i class="bi bi-briefcase-fill"></i>
              </div>
            </div>
            <div class="min-w-0">
              <h5 class="modal-title fw-bold mb-0 text-truncate text-dark" id="job-modal-title" style="font-size:16px;"></h5>
              <div class="d-flex align-items-center gap-2 mt-0.5 flex-wrap">
                <span class="text-secondary small fw-semibold" id="job-modal-company"></span>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size:11px;">
                  <i class="bi bi-patch-check-fill me-1"></i>Mitra Terverifikasi
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span id="job-modal-type-badge" class="badge rounded-pill px-2.5 py-1 fw-semibold d-none d-sm-inline" style="font-size:12px;"></span>
            <button type="button" class="btn-close" onclick="closeJobModal()" aria-label="Close"></button>
          </div>
        </div>
        
        <div class="modal-body p-3 p-md-4">
          <!-- Meta badges (Location, Salary, Deadline) -->
          <div class="d-flex flex-wrap gap-2 mb-3" id="job-modal-meta"></div>

          <div id="job-modal-deadline-wrap" class="mb-3 d-none">
            <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center gap-2" style="font-size:13px; border-radius:10px;">
              <i class="bi bi-clock-history text-warning fs-5"></i>
              <div>Batas Akhir Pendaftaran: <strong id="job-modal-deadline"></strong></div>
            </div>
          </div>

          <!-- Deskripsi Pekerjaan -->
          <div class="mb-4">
            <h6 class="fw-bold mb-2 d-flex align-items-center gap-2 text-dark" style="font-size:14px;">
              <i class="bi bi-card-text text-primary"></i>Deskripsi Pekerjaan
            </h6>
            <div id="job-modal-description" class="p-3 bg-light rounded-3 text-secondary" style="font-size:13px;white-space:pre-wrap;line-height:1.65;"></div>
          </div>

          <!-- Kualifikasi / Syarat -->
          <div id="job-modal-req-section" class="mb-4 d-none">
            <h6 class="fw-bold mb-2 d-flex align-items-center gap-2 text-dark" style="font-size:14px;">
              <i class="bi bi-check2-circle text-success"></i>Syarat &amp; Kualifikasi
            </h6>
            <div id="job-modal-req" class="p-3 bg-light rounded-3 text-secondary" style="font-size:13px;white-space:pre-wrap;line-height:1.65;"></div>
          </div>

          <!-- Application Form Area -->
          <div id="job-modal-apply-section" class="pt-3 border-top">
            <!-- If already applied -->
            <div id="job-modal-applied-alert" class="alert alert-success d-flex align-items-center gap-2.5 d-none rounded-3 mb-3">
              <i class="bi bi-check-circle-fill fs-4 text-success"></i>
              <div>
                Berkas lamaran Anda sudah dikirim pada <strong id="job-modal-applied-date"></strong>.<br>
                Status Lamaran Saat Ini: <span class="badge ms-1" id="job-modal-applied-status" style="font-size: 11.5px;"></span>
              </div>
            </div>

            <!-- Form to apply -->
            <form id="job-modal-apply-form" onsubmit="submitJobApplication(event)" method="POST" enctype="multipart/form-data" class="bg-light p-3 p-md-4 rounded-3 border">
              <input type="hidden" name="job_id" id="job-modal-apply-job-id">
              
              <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 text-dark" style="font-size:14px;">
                <i class="bi bi-file-earmark-arrow-up-fill text-primary"></i>Kirim Berkas Lamaran (CV &amp; Dokumen)
              </h6>
              
              <div class="mb-3">
                <label for="job-modal-cv-file" class="form-label fw-semibold small text-muted">Upload CV / Resume <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="job-modal-cv-file" name="cv_file" accept=".pdf,.doc,.docx,.zip" required>
                <div class="form-text mt-1 text-muted" style="font-size:11px;">Format: PDF, Word (DOC/DOCX), atau ZIP. Ukuran maksimal 10MB.</div>
              </div>
              
              <div class="mb-3">
                <label for="job-modal-cover-letter" class="form-label fw-semibold small text-muted">Surat Pengantar / Catatan Tambahan (Opsional)</label>
                <textarea class="form-control" id="job-modal-cover-letter" name="cover_letter" rows="3" placeholder="Tulis pengantar singkat tentang diri Anda, keahlian utama, atau pesan untuk HRD..."></textarea>
              </div>
              
              <div id="job-modal-apply-alert-container"></div>
              
              <button type="submit" id="job-modal-apply-submit-btn" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2 shadow-sm" style="border-radius:8px; background:#0f2460; border-color:#0f2460;">
                <i class="bi bi-send-fill"></i> Kirim Berkas Lamaran Sekarang
              </button>
            </form>
          </div>
        </div>

        <div class="modal-footer border-top bg-light py-2.5 px-3 px-md-4 gap-2 d-flex flex-wrap justify-content-between">
          <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="closeJobModal()" style="border-radius:8px;">Tutup</button>
          <a id="job-modal-apply-btn" href="#" target="_blank" class="btn btn-success btn-sm px-3 d-none" style="border-radius:8px;">
            <i class="bi bi-box-arrow-up-right me-1.5"></i>Lamar di Website Mitra
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Logout Modal (Refined Confirmation) -->
  <div class="modal fade app-confirm-dialog" id="logout-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
      <div class="modal-content border-0 shadow-lg">
        <div class="app-confirm-icon-wrap danger mx-auto">
          <i class="bi bi-box-arrow-right"></i>
        </div>
        <h5 class="app-confirm-title">Keluar dari Sesi?</h5>
        <p class="app-confirm-text">Anda akan keluar dari akun alumni ini. Pastikan seluruh perubahan data telah tersimpan.</p>
        <div class="app-confirm-actions">
          <button type="button" onclick="cancelLogout()" class="btn btn-outline-secondary">Batal</button>
          <button type="button" onclick="confirmLogout()" class="btn btn-danger">
            <i class="bi bi-box-arrow-right me-1"></i>Ya, Keluar
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Universal Confirmation Dialog Modal -->
  <div class="modal fade app-confirm-dialog" id="app-confirm-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
      <div class="modal-content border-0 shadow-lg">
        <div id="app-confirm-icon-wrap" class="app-confirm-icon-wrap warning mx-auto">
          <i id="app-confirm-icon" class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="app-confirm-title" id="app-confirm-title">Konfirmasi Tindakan</h5>
        <p class="app-confirm-text" id="app-confirm-text">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        <div class="app-confirm-actions">
          <button type="button" class="btn btn-outline-secondary" id="app-confirm-cancel-btn">Batal</button>
          <button type="button" class="btn btn-danger" id="app-confirm-submit-btn">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Global Floating Toast Container -->
  <div id="app-toast-container"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Global fetch interceptor to append CSRF token automatically to POST requests
    const originalFetch = window.fetch;
    window.fetch = function(url, options = {}) {
      if (options.method && options.method.toUpperCase() === 'POST') {
        options.headers = options.headers || {};
        options.headers['X-CSRF-Token'] = '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>';
        
        if (options.body && options.body instanceof FormData) {
          options.body.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? generateCsrfToken() ?>');
        }
      }
      return originalFetch(url, options);
    };

    // Embed data
    const jobsData = <?= json_encode(array_values($allJobs)) ?>;
    const _appliedJobsMap = <?= json_encode($appliedJobsMap) ?>;

    // Bootstrap modal instances (safe lazy-getters)
    function getBsModal(id) {
      const el = document.getElementById(id);
      return el && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(el) : null;
    }
    const bsSearchModal = {
      show: () => getBsModal('search-modal')?.show(),
      hide: () => getBsModal('search-modal')?.hide()
    };
    const bsJobModal = {
      show: () => getBsModal('job-modal')?.show(),
      hide: () => getBsModal('job-modal')?.hide()
    };
    const bsLogoutModal = {
      show: () => getBsModal('logout-modal')?.show(),
      hide: () => getBsModal('logout-modal')?.hide()
    };

    // Universal App Confirmation Modal Helper
    window.appConfirm = function({
      title = 'Konfirmasi Tindakan',
      message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
      icon = 'bi-exclamation-triangle-fill',
      type = 'warning',
      confirmText = 'Ya, Lanjutkan',
      cancelText = 'Batal',
      confirmBtnClass = 'btn-danger'
    } = {}) {
      return new Promise((resolve) => {
        const modalEl = document.getElementById('app-confirm-modal');
        if (!modalEl) { resolve(window.confirm(message)); return; }

        const iconWrap = document.getElementById('app-confirm-icon-wrap');
        const iconEl = document.getElementById('app-confirm-icon');
        const titleEl = document.getElementById('app-confirm-title');
        const textEl = document.getElementById('app-confirm-text');
        const cancelBtn = document.getElementById('app-confirm-cancel-btn');
        const submitBtn = document.getElementById('app-confirm-submit-btn');

        iconWrap.className = 'app-confirm-icon-wrap ' + type + ' mx-auto';
        iconEl.className = 'bi ' + icon;
        titleEl.textContent = title;
        textEl.textContent = message;
        cancelBtn.textContent = cancelText;
        submitBtn.textContent = confirmText;
        submitBtn.className = 'btn ' + confirmBtnClass;

        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        let settled = false;

        const onConfirm = () => {
          settled = true;
          bsModal.hide();
          resolve(true);
        };
        const onCancel = () => {
          if (!settled) {
            settled = true;
            resolve(false);
          }
        };

        submitBtn.onclick = onConfirm;
        cancelBtn.onclick = () => { bsModal.hide(); onCancel(); };
        modalEl.addEventListener('hidden.bs.modal', onCancel, { once: true });

        bsModal.show();
      });
    };

    // Modern Floating Toast Notification System
    window.showAppToast = window.showToast = function(message, type = 'info', duration = 3500) {
      let container = document.getElementById('app-toast-container');
      if (!container) {
        container = document.createElement('div');
        container.id = 'app-toast-container';
        document.body.appendChild(container);
      }

      const iconMap = {
        success: 'bi-check-circle-fill',
        error: 'bi-x-circle-fill',
        danger: 'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info: 'bi-info-circle-fill'
      };
      const tType = (type === 'danger' || type === 'error') ? 'error' : type;
      const icon = iconMap[type] || 'bi-info-circle-fill';

      const toast = document.createElement('div');
      toast.className = `app-toast app-toast-${tType}`;
      toast.innerHTML = `
        <div class="app-toast-icon"><i class="bi ${icon}"></i></div>
        <div class="app-toast-msg">${message}</div>
        <button type="button" class="app-toast-close" aria-label="Close"><i class="bi bi-x"></i></button>
      `;

      container.appendChild(toast);
      requestAnimationFrame(() => toast.classList.add('show'));

      let timer = setTimeout(() => dismiss(), duration);

      function dismiss() {
        clearTimeout(timer);
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 350);
      }

      toast.querySelector('.app-toast-close').onclick = dismiss;
    };

    // ── Realtime Greeting ──────────────────────────────────────
    function updateGreeting() {
      const now = new Date();
      const hour = now.getHours();
      let greeting, iconClass;

      if (hour >= 3 && hour < 11) {
        greeting  = 'Selamat pagi';
        iconClass = 'bi-brightness-alt-high-fill text-warning';
      } else if (hour >= 11 && hour < 15) {
        greeting  = 'Selamat siang';
        iconClass = 'bi-sun-fill text-warning';
      } else if (hour >= 15 && hour < 19) {
        greeting  = 'Selamat sore';
        iconClass = 'bi-sunset-fill text-warning';
      } else {
        greeting  = 'Selamat malam';
        iconClass = 'bi-moon-stars-fill text-info';
      }

      const bannerGreeting = document.getElementById('banner-greeting');
      const bannerEmoji    = document.getElementById('banner-emoji');
      const topbarGreeting = document.getElementById('topbar-greeting');

      if (bannerGreeting) bannerGreeting.textContent = greeting;
      if (bannerEmoji)    bannerEmoji.innerHTML      = `<i class="bi ${iconClass} ms-1"></i>`;
      if (topbarGreeting) topbarGreeting.innerHTML   = `${greeting} <i class="bi ${iconClass} ms-1"></i>`;
    }

    // Run immediately and refresh every minute
    updateGreeting();
    // Unified Sidebar Toggle (Mobile Offcanvas & Desktop Collapse)
    const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
    if (sidebarToggleBtn) {
      if (window.innerWidth >= 992) {
        try {
          if (localStorage.getItem('alumni-sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
          }
        } catch(e) {}
      }
      sidebarToggleBtn.addEventListener('click', (e) => {
        if (window.innerWidth < 992) {
          e.preventDefault();
          // Mobile / Tablet: Buka / Tutup drawer Offcanvas
          const mobileDrawerEl = document.getElementById('mobileSidebar');
          if (mobileDrawerEl && typeof bootstrap !== 'undefined') {
            const bsDrawer = bootstrap.Offcanvas.getOrCreateInstance(mobileDrawerEl);
            bsDrawer.toggle();
          }
        } else {
          // Desktop: Collapse / Expand sidebar samping
          document.body.classList.toggle('sidebar-collapsed');
          try {
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('alumni-sidebar-collapsed', isCollapsed);
          } catch(e) {}
        }
      });
    }

    // Page titles
    const pageTitles = {
      dashboard: 'Dashboard Alumni',
      profil: 'Profil Alumni',
      akun: 'Pengaturan Akun',
      lowongan: 'Lowongan Kerja',
      kuesioner: 'Kuesioner Alumni',
      forum: 'Forum Diskusi',
      logout: 'Logout'
    };

    // SPA Navigation
    const navItems = document.querySelectorAll('.nav-item[data-page]');
    const sections = document.querySelectorAll('.page-section');
    const navPageTitle = document.getElementById('navbar-page-title');

    navItems.forEach(btn => {
      btn.addEventListener('click', () => {
        const page = btn.dataset.page;
        if (page === 'logout') {
          showLogoutModal();
          return;
        }
        navItems.forEach(b => b.classList.remove('active'));
        document.querySelectorAll(`.nav-item[data-page="${page}"]`).forEach(item => item.classList.add('active'));
        sections.forEach(s => s.classList.remove('active'));
        const targetSection = document.getElementById('page-' + page);
        if (targetSection) targetSection.classList.add('active');
        if (navPageTitle) navPageTitle.textContent = pageTitles[page] || '';
      });
    });

    // Job modal
    function openJobModal(jobId) {
      const job = jobsData.find(item => item.id == jobId);
      if (!job) return;

      const typeColors = {
        'Full Time':  {bg:'#dcfce7',text:'#16a34a'},
        'Part Time':  {bg:'#dbeafe',text:'#1d4ed8'},
        'Contract':   {bg:'#fef3c7',text:'#d97706'},
        'Freelance':  {bg:'#ede9fe',text:'#7c3aed'},
        'Internship': {bg:'#fee2e2',text:'#dc2626'},
      };
      const tc = typeColors[job.type] || {bg:'#f1f5f9',text:'#64748b'};

      document.getElementById('job-modal-title').textContent = job.title;
      document.getElementById('job-modal-company').textContent = job.company;

      const badge = document.getElementById('job-modal-type-badge');
      if (badge) {
        badge.textContent = job.type;
        badge.style.background = tc.bg;
        badge.style.color = tc.text;
      }

      // Thumbnail
      const thumb = document.getElementById('job-modal-thumb');
      const placeholder = document.getElementById('job-modal-thumb-placeholder');
      if (thumb && placeholder) {
        if (job.thumbnail) {
          thumb.src = job.thumbnail; thumb.style.display = 'block';
          placeholder.style.display = 'none';
        } else {
          thumb.style.display = 'none'; placeholder.style.display = 'flex';
        }
      }

      // Meta
      const meta = document.getElementById('job-modal-meta');
      if (meta) {
        meta.innerHTML = `
          <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i>${job.location}</span>
          <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-cash-stack text-success me-1"></i>${job.salary}</span>
          <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-clock me-1"></i>Diposting ${new Date(job.created_at).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'})}</span>
        `;
      }

      // Deadline
      const dlWrap = document.getElementById('job-modal-deadline-wrap');
      const dlEl = document.getElementById('job-modal-deadline');
      if (dlWrap && dlEl) {
        if (job.deadline) {
          const dl = new Date(job.deadline);
          dlEl.textContent = dl.toLocaleDateString('id-ID',{weekday:'long',day:'2-digit',month:'long',year:'numeric'});
          dlWrap.classList.remove('d-none');
          dlWrap.querySelector('.alert').className = dl < new Date() ? 'alert alert-danger py-2 px-3 mb-0' : 'alert alert-warning py-2 px-3 mb-0';
        } else {
          dlWrap.classList.add('d-none');
        }
      }

      // Deskripsi
      document.getElementById('job-modal-description').textContent = job.description || '-';

      // Syarat
      const reqSection = document.getElementById('job-modal-req-section');
      const reqEl = document.getElementById('job-modal-req');
      if (reqSection && reqEl) {
        if (job.requirements && job.requirements.trim()) {
          reqEl.textContent = job.requirements;
          reqSection.classList.remove('d-none');
        } else {
          reqSection.classList.add('d-none');
        }
      }

      // Tombol lamar eksternal
      const applyBtn = document.getElementById('job-modal-apply-btn');
      if (applyBtn) {
        if (job.apply_url && job.apply_url.trim()) {
          applyBtn.href = job.apply_url;
          applyBtn.classList.remove('d-none');
        } else {
          applyBtn.classList.add('d-none');
        }
      }

      // Form local apply
      const applyJobId = document.getElementById('job-modal-apply-job-id');
      const cvFile = document.getElementById('job-modal-cv-file');
      const coverLetter = document.getElementById('job-modal-cover-letter');
      const alertCont = document.getElementById('job-modal-apply-alert-container');
      const appliedAlert = document.getElementById('job-modal-applied-alert');
      const applyForm = document.getElementById('job-modal-apply-form');
      const submitBtn = document.getElementById('job-modal-apply-submit-btn');

      if (applyJobId) applyJobId.value = job.id;
      if (cvFile) cvFile.value = '';
      if (coverLetter) coverLetter.value = '';
      if (alertCont) alertCont.innerHTML = '';
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-send-fill"></i> Kirim Berkas Sekarang';
      }

      if (appliedAlert && applyForm) {
        const appliedInfo = _appliedJobsMap[job.id];
        if (appliedInfo) {
          appliedAlert.classList.remove('d-none');
          applyForm.classList.add('d-none');
          
          const appDateEl = document.getElementById('job-modal-applied-date');
          if (appDateEl) {
            const appDate = new Date(appliedInfo.applied_at).toLocaleDateString('id-ID', {
              day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
            });
            appDateEl.textContent = appDate;
          }
          
          const statusBadge = document.getElementById('job-modal-applied-status');
          if (statusBadge) {
            statusBadge.textContent = appliedInfo.status;
            if (appliedInfo.status === 'Diterima') {
              statusBadge.className = 'badge bg-success';
            } else if (appliedInfo.status === 'Ditolak') {
              statusBadge.className = 'badge bg-danger';
            } else {
              statusBadge.className = 'badge bg-warning text-dark';
            }
          }
        } else {
          appliedAlert.classList.add('d-none');
          applyForm.classList.remove('d-none');
        }
      }

      bsJobModal.show();
    }
    function closeJobModal() { bsJobModal.hide(); }

    // Submit application CV + Cover Letter via AJAX
    async function submitJobApplication(e) {
      e.preventDefault();
      
      const form = document.getElementById('job-modal-apply-form');
      const submitBtn = document.getElementById('job-modal-apply-submit-btn');
      const alertContainer = document.getElementById('job-modal-apply-alert-container');
      
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim berkas...';
      alertContainer.innerHTML = '';
      
      const fd = new FormData(form);
      
      try {
        const res = await fetch('api/apply_job.php', {
          method: 'POST',
          body: fd
        });
        const data = await res.json();
        
        if (data && data.success) {
          alertContainer.innerHTML = `
            <div class="alert alert-success mt-3 mb-0 py-2">
              <i class="bi bi-check-circle-fill me-2"></i>\${data.message}
            </div>
          `;
          
          // Save to local map
          const jobId = document.getElementById('job-modal-apply-job-id').value;
          _appliedJobsMap[jobId] = {
            status: 'Pending',
            applied_at: new Date().toISOString()
          };
          
          // Update UI immediately
          setTimeout(() => {
            openJobModal(jobId);
          }, 1500);
          
        } else {
          alertContainer.innerHTML = `
            <div class="alert alert-danger mt-3 mb-0 py-2">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>\${data.message || 'Gagal mengirim berkas.'}
            </div>
          `;
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-send-fill"></i> Kirim Berkas Sekarang';
        }
      } catch (err) {
        console.error(err);
        alertContainer.innerHTML = `
          <div class="alert alert-danger mt-3 mb-0 py-2">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan jaringan atau server.
          </div>
        `;
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-send-fill"></i> Kirim Berkas Sekarang';
      }
    }

    // Logout modal
    function showLogoutModal() { bsLogoutModal.show(); }
    function cancelLogout() {
      bsLogoutModal.hide();
      document.querySelectorAll('.nav-item[data-page="dashboard"]').forEach(b => b.click());
    }
    function confirmLogout() { window.location.href = 'logout.php'; }

    // Notification dropdown
    const notifBtn      = document.getElementById('notif-btn');
    const notifDropdown = document.getElementById('notif-dropdown');
    const notifClose    = document.getElementById('notif-close');
    const notifBackdrop = document.getElementById('notif-backdrop');

    function openNotif() {
      notifDropdown.classList.remove('d-none');
      if (notifBackdrop) {
        notifBackdrop.classList.add('active');
        notifBackdrop.style.display = 'block';
      }
      loadNotifications();
    }
    function closeNotif() {
      notifDropdown.classList.add('d-none');
      if (notifBackdrop) {
        notifBackdrop.classList.remove('active');
        notifBackdrop.style.display = 'none';
      }
    }

    if (notifBtn) {
      notifBtn.addEventListener('click', e => {
        e.stopPropagation();
        notifDropdown.classList.contains('d-none') ? openNotif() : closeNotif();
      });
    }
    if (notifClose) notifClose.addEventListener('click', closeNotif);
    if (notifBackdrop) notifBackdrop.addEventListener('click', closeNotif);
    document.addEventListener('click', e => {
      if (notifDropdown && !e.target.closest('.position-relative') && !notifDropdown.classList.contains('d-none')) {
        closeNotif();
      }
    });

    // ── Notifications System ───────────────────────────────────
    function loadNotifications() {
      fetch('api/notifications.php?action=list')
        .then(res => res.json())
        .then(data => {
          if (!data.success) return;
          
          // Update Badge Counter
          const countBadge = document.getElementById('notif-count');
          if (countBadge) {
            if (data.unread_count > 0) {
              countBadge.textContent = data.unread_count;
              countBadge.classList.remove('d-none');
            } else {
              countBadge.classList.add('d-none');
            }
          }

          // Render List Items
          const container = document.getElementById('notif-list-container');
          if (container) {
            if (data.notifications.length === 0) {
              container.innerHTML = '<div class="text-center py-4 text-muted small">Tidak ada notifikasi</div>';
            } else {
              container.innerHTML = data.notifications.map(item => {
                const unreadClass = item.is_read == 0 ? 'unread' : '';
                return `
                  <div class="notif-item ${unreadClass}" onclick="handleNotifClick(${item.id}, '${item.type}', ${item.related_id || 0})">
                    <p class="fw-semibold mb-1" style="font-size:13px;">${escHtml(item.title)}</p>
                    <p class="text-muted mb-0" style="font-size:12px;">${escHtml(item.message)}</p>
                    <span class="text-muted" style="font-size:11px;">${item.time_ago}</span>
                  </div>
                `;
              }).join('');
            }
          }
        });
    }

    function handleNotifClick(id, type, relatedId) {
      // Mark as read
      const fd = new FormData();
      fd.append('id', id);
      fetch('api/notifications.php?action=read', {method: 'POST', body: fd})
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            loadNotifications();
          }
        });

      // Close dropdown + backdrop
      closeNotif();

      // Routing / Action
      if (type === 'forum' && relatedId > 0) {
        document.querySelectorAll('.nav-item[data-page="forum"]').forEach(b => b.click());
        setTimeout(() => openThread(relatedId), 100);
      } else if (type === 'news' && relatedId > 0) {
        document.querySelectorAll('.nav-item[data-page="berita"]').forEach(b => b.click());
        setTimeout(() => openNewsModal(relatedId), 100);
      } else if (type === 'job' && relatedId > 0) {
        document.querySelectorAll('.nav-item[data-page="lowongan"]').forEach(b => b.click());
        setTimeout(() => openJobModal(relatedId), 100);
      } else if (type === 'system') {
        document.querySelectorAll('.nav-item[data-page="profil"]').forEach(b => b.click());
      }
    }

    function markAllNotificationsRead() {
      fetch('api/notifications.php?action=read_all', {method: 'POST'})
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            loadNotifications();
          }
        });
    }

    // Auto-update count on load
    loadNotifications();
    // Poll for updates every 30 seconds
    setInterval(loadNotifications, 30000);
    // ───────────────────────────────────────────────────────────

    // Search modal
    const searchBtn = document.getElementById('search-btn');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    if (searchBtn) {
      searchBtn.addEventListener('click', () => {
        bsSearchModal.show();
        setTimeout(() => searchInput && searchInput.focus(), 300);
      });
    }
    document.getElementById('search-modal').addEventListener('shown.bs.modal', () => {
      if (searchInput) searchInput.focus();
    });
    if (searchInput) {
      searchInput.addEventListener('input', e => {
        const query = e.target.value.trim();
        if (!query) {
          searchResults.innerHTML = '<p class="text-muted text-center">Mulai ketik untuk mencari...</p>';
          return;
        }
        fetch(`api/search.php?query=${encodeURIComponent(query)}`)
          .then(res => res.json())
          .then(data => {
            if (!data.success) {
              searchResults.innerHTML = `<p class="text-danger text-center">${data.message}</p>`;
              return;
            }
            const news = data.results.news || [];
            const jobs = data.results.jobs || [];
            if (news.length === 0 && jobs.length === 0) {
              searchResults.innerHTML = '<p class="text-muted text-center">Tidak ada hasil yang cocok</p>';
              return;
            }
            let html = '';
            news.forEach(item => {
              html += `<div class="d-flex align-items-start gap-3 p-2 rounded mb-2 cursor-pointer" style="cursor:pointer;" onclick="bsSearchModal.hide(); openNewsModal(${item.id})"><span class="fs-5 text-primary"><i class="bi bi-newspaper"></i></span><div><p class="fw-semibold mb-0" style="font-size:13px;">${escapeHTML(item.title)}</p><p class="text-muted mb-0 small">${escapeHTML(item.description)}</p><span class="badge" style="background:#1e3a8a;font-size:10px;">Berita</span></div></div>`;
            });
            jobs.forEach(item => {
              html += `<div class="d-flex align-items-start gap-3 p-2 rounded mb-2" style="cursor:pointer;" onclick="bsSearchModal.hide(); openJobModal(${item.id})"><span class="fs-5 text-success"><i class="bi bi-briefcase-fill"></i></span><div><p class="fw-semibold mb-0" style="font-size:13px;">${escapeHTML(item.title)}</p><p class="text-muted mb-0 small">${escapeHTML(item.company)} - ${escapeHTML(item.location)}</p><span class="badge bg-success" style="font-size:10px;">Lowongan</span></div></div>`;
            });
            searchResults.innerHTML = html;
          })
          .catch(() => { searchResults.innerHTML = '<p class="text-danger text-center">Terjadi kesalahan pencarian.</p>'; });
      });
    }

    function escapeHTML(str) {
      return str.replace(/[&<>'"]/g, tag => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[tag]||tag));
    }

    // Avatar upload
    function uploadAvatar(file) {
      const statusEl = document.getElementById('profil-upload-status');
      if (!statusEl) return;
      const reader = new FileReader();
      reader.onload = ev => {
        const src = ev.target.result;
        document.querySelectorAll('.profile-user-avatar').forEach(img => img.src = src);
        document.querySelectorAll('.navbar-user-avatar').forEach(img => img.src = src);
      };
      reader.readAsDataURL(file);
      statusEl.className = 'small fw-semibold text-center text-primary';
      statusEl.textContent = 'Mengunggah foto...';
      statusEl.classList.remove('d-none');
      const fd = new FormData();
      fd.append('avatar', file);
      fetch('api/upload_avatar.php', {method:'POST',body:fd})
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            statusEl.className = 'small fw-semibold text-center text-success';
            statusEl.textContent = data.message;
            document.querySelectorAll('.profile-user-avatar').forEach(img => img.src = data.avatar_url);
            document.querySelectorAll('.navbar-user-avatar').forEach(img => img.src = data.avatar_url);
          } else {
            statusEl.className = 'small fw-semibold text-center text-danger';
            statusEl.textContent = data.message;
          }
          setTimeout(() => statusEl.classList.add('d-none'), 4000);
        })
        .catch(() => {
          statusEl.className = 'small fw-semibold text-center text-danger';
          statusEl.textContent = 'Gagal mengunggah foto.';
          setTimeout(() => statusEl.classList.add('d-none'), 4000);
        });
    }

    const profilFileInput = document.getElementById('profil-file-input');
    if (profilFileInput) profilFileInput.addEventListener('change', function() { if (this.files[0]) uploadAvatar(this.files[0]); });
    const profilAvatarWrapper = document.getElementById('profil-avatar-wrapper');
    if (profilAvatarWrapper) profilAvatarWrapper.addEventListener('click', () => profilFileInput && profilFileInput.click());
    const profilGantiFotoBtn = document.getElementById('profil-ganti-foto-btn');
    if (profilGantiFotoBtn) profilGantiFotoBtn.addEventListener('click', () => profilFileInput && profilFileInput.click());

    // Profile edit form
    const profilEditForm = document.getElementById('profil-edit-form');
    if (profilEditForm) {
      profilEditForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successEl = document.getElementById('profil-edit-success');
        const errorEl = document.getElementById('profil-edit-error');
        successEl.classList.add('d-none');
        errorEl.classList.add('d-none');
        fetch('api/update_profile.php', {method:'POST', body: new FormData(profilEditForm)})
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              successEl.textContent = data.message;
              successEl.classList.remove('d-none');
              const newName = new FormData(profilEditForm).get('name');
              document.querySelectorAll('.profile-user-name').forEach(el => el.textContent = newName);
              document.querySelectorAll('.navbar-user-name').forEach(el => el.textContent = newName);
              setTimeout(() => successEl.classList.add('d-none'), 3500);
            } else {
              errorEl.textContent = data.message;
              errorEl.classList.remove('d-none');
            }
          })
          .catch(() => { errorEl.textContent = 'Terjadi kesalahan jaringan.'; errorEl.classList.remove('d-none'); });
      });
    }

    // Profile Change Password Form
    const profilChangePassForm = document.getElementById('profil-change-pass-form');
    if (profilChangePassForm) {
      profilChangePassForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successEl = document.getElementById('profil-pass-success');
        const errorEl = document.getElementById('profil-pass-error');
        if (successEl) successEl.classList.add('d-none');
        if (errorEl) errorEl.classList.add('d-none');
        fetch('api/change_password.php', {method:'POST', body: new FormData(profilChangePassForm)})
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              if (successEl) { successEl.textContent = data.message; successEl.classList.remove('d-none'); }
              profilChangePassForm.reset();
              setTimeout(() => successEl && successEl.classList.add('d-none'), 3500);
            } else {
              if (errorEl) { errorEl.textContent = data.message; errorEl.classList.remove('d-none'); }
            }
          })
          .catch(() => { if (errorEl) { errorEl.textContent = 'Terjadi kesalahan jaringan.'; errorEl.classList.remove('d-none'); } });
      });
    }

    // Profile Recovery Email Form
    const profilRecoveryForm = document.getElementById('profil-recovery-form');
    if (profilRecoveryForm) {
      profilRecoveryForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successEl = document.getElementById('profil-recovery-success');
        const errorEl = document.getElementById('profil-recovery-error');
        if (successEl) successEl.classList.add('d-none');
        if (errorEl) errorEl.classList.add('d-none');
        fetch('api/save_settings.php', {method:'POST', body: new FormData(profilRecoveryForm)})
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              if (successEl) { successEl.textContent = data.message; successEl.classList.remove('d-none'); }
              setTimeout(() => successEl && successEl.classList.add('d-none'), 3500);
            } else {
              if (errorEl) { errorEl.textContent = data.message; errorEl.classList.remove('d-none'); }
            }
          })
          .catch(() => { if (errorEl) { errorEl.textContent = 'Terjadi kesalahan jaringan.'; errorEl.classList.remove('d-none'); } });
      });
    }

    // Profile Privacy Form
    const profilPrivacyForm = document.getElementById('profil-privacy-form');
    if (profilPrivacyForm) {
      profilPrivacyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successEl = document.getElementById('profil-privacy-success');
        const errorEl = document.getElementById('profil-privacy-error');
        if (successEl) successEl.classList.add('d-none');
        if (errorEl) errorEl.classList.add('d-none');
        fetch('api/save_settings.php', {method:'POST', body: new FormData(profilPrivacyForm)})
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              if (successEl) { successEl.textContent = data.message; successEl.classList.remove('d-none'); }
              setTimeout(() => successEl && successEl.classList.add('d-none'), 3500);
            } else {
              if (errorEl) { errorEl.textContent = data.message; errorEl.classList.remove('d-none'); }
            }
          })
          .catch(() => { if (errorEl) { errorEl.textContent = 'Terjadi kesalahan jaringan.'; errorEl.classList.remove('d-none'); } });
      });
    }

    // Profile Notification Form
    const profilNotifForm = document.getElementById('profil-notif-form');
    if (profilNotifForm) {
      profilNotifForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successEl = document.getElementById('profil-notif-success');
        const errorEl = document.getElementById('profil-notif-error');
        if (successEl) successEl.classList.add('d-none');
        if (errorEl) errorEl.classList.add('d-none');
        fetch('api/save_settings.php', {method:'POST', body: new FormData(profilNotifForm)})
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              if (successEl) { successEl.textContent = data.message; successEl.classList.remove('d-none'); }
              setTimeout(() => successEl && successEl.classList.add('d-none'), 3500);
            } else {
              if (errorEl) { errorEl.textContent = data.message; errorEl.classList.remove('d-none'); }
            }
          })
          .catch(() => { if (errorEl) { errorEl.textContent = 'Terjadi kesalahan jaringan.'; errorEl.classList.remove('d-none'); } });
      });
    }

    // Tracer form display logic removed since all fields are shown at once

    const tracerForm = document.getElementById('tracer-form');
    if (tracerForm) {
      tracerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successText = document.getElementById('tracer-success');
        const errorText = document.getElementById('tracer-error');
        successText.classList.add('d-none');
        errorText.classList.add('d-none');
        const statusRadio = document.querySelector('input[name="tracer-status"]:checked');
        if (!statusRadio) { errorText.classList.remove('d-none'); errorText.textContent = 'Pilih status Anda saat ini.'; return; }
        const formData = new FormData(tracerForm);
        formData.append('status', statusRadio.value);
        fetch('api/save_tracer.php', {method:'POST', body:formData})
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              successText.classList.remove('d-none');
              successText.textContent = data.message;
              if (data.progress !== undefined) {
                const bar = document.getElementById('dash-tracer-progress-bar');
                const txt = document.getElementById('dash-tracer-progress-text');
                const desc = document.getElementById('dash-tracer-desc');
                if (bar) {
                  bar.style.width = data.progress + '%';
                  if (data.progress >= 100) {
                    bar.className = 'progress-bar bg-success';
                    bar.style.background = '';
                  } else {
                    bar.className = 'progress-bar';
                    bar.style.background = '#1e3a8a';
                  }
                }
                if (txt) txt.textContent = data.progress + '%';
                if (desc) {
                  if (data.progress >= 100) {
                    desc.innerHTML = '<span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Terima kasih, data Anda sudah lengkap!</span>';
                  } else {
                    desc.innerHTML = '<span class="text-muted small">Bantu kami melengkapi data alumni dengan mengisi tracer study.</span>';
                  }
                }
              }
              let statusLabel = 'Bekerja';
              if (statusRadio.value === 'kuliah') statusLabel = 'Kuliah Lanjut';
              else if (statusRadio.value === 'wirausaha') statusLabel = 'Wirausaha';
              document.querySelectorAll('.profile-user-status').forEach(el => el.textContent = statusLabel);
              setTimeout(() => successText.classList.add('d-none'), 3500);
            } else { errorText.classList.remove('d-none'); errorText.textContent = data.message; }
          })
          .catch((err) => { 
            console.error('Tracer error:', err);
            errorText.classList.remove('d-none'); 
            errorText.textContent = 'Gagal mengirim data tracer. Coba periksa koneksi atau hubungi admin.'; 
          });
      });
    }

    // Questionnaire form & real-time progress calculations (Tracer Study Standard)
    const questionnaireForm = document.getElementById('questionnaire-form');
    if (questionnaireForm) {
      const updateQProgress = () => {
        const qCards = questionnaireForm.querySelectorAll('.q-card');
        const total = qCards.length;
        let answered = 0;
        
        qCards.forEach(card => {
          let hasAnswer = false;
          // Check radios
          const radios = card.querySelectorAll('input[type="radio"]');
          if (radios.length > 0) {
            radios.forEach(r => { if (r.checked) hasAnswer = true; });
          }
          // Check checkboxes
          const checks = card.querySelectorAll('input[type="checkbox"]');
          if (checks.length > 0) {
            checks.forEach(c => { if (c.checked) hasAnswer = true; });
          }
          // Check text / number / date / select inputs
          const texts = card.querySelectorAll('input[type="text"], input[type="number"], input[type="date"], select, textarea');
          texts.forEach(t => {
            if (t.value && t.value.trim() !== '') hasAnswer = true;
          });

          if (hasAnswer) answered++;
        });

        // Add identity card calculation
        const nimInput = questionnaireForm.querySelector('input[name="identitas[nim]"]');
        const isIdentityFilled = nimInput && nimInput.value.trim() !== '';
        
        const totalSections = total + (isIdentityFilled ? 1 : 1);
        const answeredSections = answered + (isIdentityFilled ? 1 : 0);
        const pct = totalSections > 0 ? Math.min(100, Math.round((answeredSections / totalSections) * 100)) : 0;

        const bar = document.getElementById('q-progress-bar');
        const txt = document.getElementById('q-progress-text');
        const val = document.getElementById('q-progress-val');
        const counter = document.getElementById('q-progress-counter');
        
        if (bar) bar.style.width = pct + '%';
        if (txt) txt.textContent = `Progress Pengisian Tracer Study: ${pct}%`;
        if (val) val.textContent = `${pct}%`;
        if (counter) counter.textContent = `${answeredSections} dari ${totalSections} bagian terisi`;
      };

      // Listen to inputs
      questionnaireForm.addEventListener('change', updateQProgress);
      questionnaireForm.addEventListener('input', updateQProgress);

      // Initialize on load
      setTimeout(updateQProgress, 300);

      questionnaireForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const successText = document.getElementById('questionnaire-success');
        const errorText = document.getElementById('questionnaire-error');
        const btnText = document.getElementById('btn-save-kuesioner-text');
        const btnSpinner = document.getElementById('btn-save-kuesioner-spinner');
        const submitBtn = document.getElementById('btn-save-kuesioner');

        if (successText) successText.classList.add('d-none');
        if (errorText) errorText.classList.add('d-none');
        if (btnText) btnText.classList.add('d-none');
        if (btnSpinner) btnSpinner.classList.remove('d-none');
        if (submitBtn) submitBtn.disabled = true;

        fetch('api/save_questionnaire.php', {method:'POST', body: new FormData(questionnaireForm)})
          .then(res => res.json())
          .then(data => {
            if (btnText) btnText.classList.remove('d-none');
            if (btnSpinner) btnSpinner.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;

            if (data.success) {
              if (successText) {
                successText.classList.remove('d-none');
                successText.textContent = data.message;
              }
              if (data.progress !== undefined) {
                const bar = document.getElementById('dash-questionnaire-progress-bar');
                const txt = document.getElementById('dash-questionnaire-progress-text');
                const desc = document.getElementById('dash-questionnaire-desc');
                if (bar) {
                  bar.style.width = data.progress + '%';
                  if (data.progress >= 100) {
                    bar.className = 'progress-bar bg-success';
                    bar.style.background = '';
                  } else {
                    bar.className = 'progress-bar';
                    bar.style.background = '#059669';
                  }
                }
                if (txt) txt.textContent = data.progress + '%';
                if (desc) {
                  if (data.progress >= 100) {
                    desc.innerHTML = '<span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Terima kasih, data Anda sudah lengkap!</span>';
                  } else {
                    desc.innerHTML = '<span class="text-muted small">Isi kuesioner alumni untuk membantu evaluasi kampus.</span>';
                  }
                }
                const qVal = document.getElementById('q-progress-val');
                if (qVal) qVal.textContent = data.progress + '%';
                const qBar = document.getElementById('q-progress-bar');
                if (qBar) qBar.style.width = data.progress + '%';
              }
              setTimeout(() => successText && successText.classList.add('d-none'), 5000);
            } else { 
              if (errorText) {
                errorText.classList.remove('d-none');
                errorText.textContent = data.message;
              }
            }
          })
          .catch(() => { 
            if (btnText) btnText.classList.remove('d-none');
            if (btnSpinner) btnSpinner.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            if (errorText) {
              errorText.classList.remove('d-none');
              errorText.textContent = 'Gagal menyimpan kuesioner. Silakan periksa koneksi Anda.';
            }
          });
      });
    }

    // ══════════════════════════════════════════════
    // FORUM DISKUSI — JavaScript Logic (Upgraded)
    // ══════════════════════════════════════════════
    let forumCurrentCat   = 'semua';
    let forumCurrentPage  = 1;
    let forumCurrentSort  = 'latest';
    let forumSearchTimer  = null;
    let bsNewThreadModal  = null;

    const catLabels = {
      umum: 'Umum', karir: 'Karir & Loker', akademik: 'Akademik',
      alumni: 'Jejaring Alumni', lainnya: 'Lainnya'
    };
    const catIcons = {
      umum: 'bi-chat-dots-fill', karir: 'bi-briefcase-fill', akademik: 'bi-mortarboard-fill',
      alumni: 'bi-people-fill', lainnya: 'bi-tag-fill'
    };
    const catColors = {
      umum: '#2563eb', karir: '#16a34a', akademik: '#0284c7',
      alumni: '#7c3aed', lainnya: '#475569'
    };
    const catBg = {
      umum: '#eff6ff', karir: '#f0fdf4', akademik: '#f0f9ff',
      alumni: '#f5f3ff', lainnya: '#f8fafc'
    };

    function changeForumSort(sortVal) {
      forumCurrentSort = sortVal;
      loadForumThreads(1);
    }

    function clearForumSearch() {
      const searchInput = document.getElementById('forum-search-input');
      if (searchInput) {
        searchInput.value = '';
        const clearBtn = document.getElementById('forum-clear-search');
        if (clearBtn) clearBtn.classList.add('d-none');
        loadForumThreads(1);
      }
    }

    function copyCurrentThreadLink() {
      const link = window.location.origin + window.location.pathname + '#forum-' + forumActiveThreadId;
      navigator.clipboard.writeText(link).then(() => {
        alert('Tautan diskusi berhasil disalin ke clipboard!');
      }).catch(() => {
        prompt('Salin tautan diskusi:', link);
      });
    }

    // ── Load thread list ───────────────────────────────────────
    function loadForumThreads(page = 1) {
      forumCurrentPage = page;
      const search = document.getElementById('forum-search-input')?.value.trim() || '';
      const list   = document.getElementById('forum-thread-list');
      const clearBtn = document.getElementById('forum-clear-search');
      if (clearBtn) clearBtn.classList.toggle('d-none', search.length === 0);

      list.innerHTML = '<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat diskusi alumni...</div>';

      fetch(`api/forum.php?action=threads&category=${forumCurrentCat}&search=${encodeURIComponent(search)}&sort=${forumCurrentSort}&page=${page}`)
        .then(r => r.json())
        .then(data => {
          if (!data.success) { 
            list.innerHTML = '<div class="text-center py-5 text-danger"><i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i>Gagal memuat diskusi.</div>'; 
            return; 
          }

          // Update header live counters if present
          if (data.stats) {
            const stThreads = document.getElementById('forum-stat-threads');
            const stReplies = document.getElementById('forum-stat-replies');
            const stContrib = document.getElementById('forum-stat-contributors');
            if (stThreads) stThreads.textContent = Number(data.stats.total_threads || 0).toLocaleString();
            if (stReplies) stReplies.textContent = Number(data.stats.total_replies || 0).toLocaleString();
            if (stContrib) stContrib.textContent = Number(data.stats.total_contributors || 0).toLocaleString();
          }

          if (data.threads.length === 0) {
            list.innerHTML = `
              <div class="card border border-light-subtle shadow-sm p-5 text-center rounded-4 bg-white">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width:72px; height:72px;">
                  <i class="bi bi-chat-square-dots text-muted fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">Belum Ada Topik Diskusi</h5>
                <p class="text-muted small mb-3">Tidak ditemukan diskusi pada filter atau kata kunci ini. Jadilah yang pertama memulai obrolan!</p>
                <div>
                  <button class="btn btn-primary px-4 py-2 fw-semibold rounded-pill shadow-sm" onclick="showNewThreadForm()">
                    <i class="bi bi-pencil-square me-1.5"></i>Mulai Topik Baru
                  </button>
                </div>
              </div>`;
          } else {
            list.innerHTML = data.threads.map(renderThreadCard).join('');
          }
          renderForumPagination(data.page, data.pages);
        })
        .catch(() => { 
          list.innerHTML = '<div class="text-center py-5 text-danger"><i class="bi bi-exclamation-circle fs-3 d-block mb-2"></i>Terjadi kendala jaringan saat memuat forum.</div>'; 
        });
    }

        // ── Thread card HTML ───────────────────────────────────────
    function renderThreadCard(t) {
      const cat     = catLabels[t.category] || t.category;
      const catIcon = catIcons[t.category] || 'bi-tag-fill';
      const col     = catColors[t.category] || '#475569';
      const bg      = catBg[t.category]    || '#f8fafc';
      const pin     = t.is_pinned == 1 ? '<span class="badge d-inline-flex align-items-center gap-1.5 rounded-pill" style="background:#fef3c7;color:#b45309;border:1px solid #fde68a;padding:4px 10px;font-size:11px;line-height:1;"><i class="bi bi-pin-angle-fill"></i><span>Disematkan</span></span>' : '';
      const locked  = t.is_locked == 1 ? '<span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 rounded-pill ms-1 d-inline-flex align-items-center gap-1.5" style="font-size:11px;line-height:1;"><i class="bi bi-lock-fill"></i><span>Dikunci</span></span>' : '';
      
      const prodiPill = t.author_program 
        ? `<span class="badge bg-light text-secondary border px-2 py-0.5 rounded-pill d-inline-flex align-items-center" style="font-size:10.5px;line-height:1;">${escHtml(t.author_program)}${t.author_angkatan ? ' • ' + escHtml(t.author_angkatan) : ''}</span>`
        : '';

      const roleBadge = (t.author_role === 'admin')
        ? `<span class="badge bg-primary text-white px-2 py-0.5 rounded-pill d-inline-flex align-items-center" style="font-size:10px;line-height:1;">Admin</span>`
        : '';

      return `
        <div class="forum-thread-card p-3 p-md-4 mb-3" onclick="openThread(${t.id})" style="cursor:pointer;">
          <div class="d-flex gap-3 align-items-start">
            <img src="${t.avatar_url}" class="forum-author-avatar shadow-sm" alt="${escHtml(t.author_name)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(t.author_name)}&background=0f2460&color=fff&size=42'">
            
            <div class="flex-grow-1 min-w-0">
              <!-- Header Badges -->
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                ${pin}
                <span class="badge d-inline-flex align-items-center gap-1.5 rounded-pill" style="background:${bg};color:${col};font-size:11.5px;font-weight:600;border:1px solid ${col}30;padding:5px 12px;line-height:1;">
                  <i class="bi ${catIcon}"></i><span>${cat}</span>
                </span>
                ${locked}
              </div>

              <!-- Title -->
              <h5 class="fw-bold mb-1 text-truncate" style="color:#0f2460; font-size:16px; letter-spacing:-0.2px;">
                ${escHtml(t.title)}
              </h5>

              <!-- Content snippet -->
              <p class="text-muted small mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.55;color:#475569 !important;">
                ${escHtml(t.content)}
              </p>

              <!-- Footer Metadata Bar -->
              <div class="d-flex flex-wrap gap-3 align-items-center pt-2 border-top border-light-subtle" style="font-size:12px; color:#475569;">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fw-bold text-dark">${escHtml(t.author_name)}</span>
                  ${roleBadge}
                  ${prodiPill}
                </div>

                <div class="d-flex align-items-center gap-3 ms-md-auto flex-wrap">
                  <span class="d-inline-flex align-items-center gap-1.5 text-primary fw-semibold" style="line-height:1;">
                    <i class="bi bi-chat-left-dots-fill"></i><span>${t.reply_count} balasan</span>
                  </span>
                  <span class="d-inline-flex align-items-center gap-1.5 ${t.is_liked ? 'text-danger fw-semibold' : 'text-muted'}" style="line-height:1;">
                    <i class="bi bi-heart${t.is_liked ? '-fill text-danger' : ''}"></i><span>${t.like_count}</span>
                  </span>
                  <span class="d-inline-flex align-items-center gap-1.5 text-muted" style="line-height:1;">
                    <i class="bi bi-eye"></i><span>${t.views}</span>
                  </span>
                  <span class="text-muted small d-inline-flex align-items-center gap-1.5" style="line-height:1;">
                    <i class="bi bi-clock"></i><span>${t.time_ago}</span>
                  </span>
                </div>
              </div>

            </div>
          </div>
        </div>`;
    }

    // ── Pagination ─────────────────────────────────────────────
    function renderForumPagination(current, total) {
      const el = document.getElementById('forum-pagination');
      if (!el || total <= 1) { if(el) el.innerHTML=''; return; }
      let html = '';
      for (let i = 1; i <= total; i++) {
        html += `<button class="btn btn-sm ${i===current ? 'btn-primary shadow-sm' : 'btn-outline-secondary'} rounded-pill px-3" onclick="loadForumThreads(${i})" style="min-width:36px; height:34px;">${i}</button>`;
      }
      el.innerHTML = html;
    }

    // ── Open thread detail (Chat Room View) ─────────────────────
    function openThread(id) {
      const filterBar = document.getElementById('forum-filter-bar');
      if (filterBar) filterBar.classList.add('d-none');
      document.getElementById('forum-list-view').classList.add('d-none');
      const dv = document.getElementById('forum-detail-view');
      dv.classList.remove('d-none');

      const messagesContainer = document.getElementById('chat-messages-container');
      if (messagesContainer) {
        messagesContainer.innerHTML = '<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat obrolan diskusi...</div>';
      }

      fetch(`api/forum.php?action=thread&id=${id}`)
        .then(r => r.json())
        .then(data => {
          if (!data.success) { 
            if (messagesContainer) messagesContainer.innerHTML = '<div class="alert alert-danger">Diskusi tidak ditemukan atau telah dihapus.</div>'; 
            return; 
          }
          renderThreadDetail(data.thread, data.replies);
          startForumPolling(data.thread.id, data.replies);
        })
        .catch(() => { 
          if (messagesContainer) messagesContainer.innerHTML = '<div class="alert alert-danger">Gagal memuat detail diskusi. Silakan periksa jaringan Anda.</div>'; 
        });
    }

    // ── Build Single Chat Bubble HTML ──────────────────────────
    function buildChatBubbleHtml(r, isLocked) {
      const currentUid = window.currentUserId || 0;
      const isMe = (parseInt(r.user_id) === currentUid);
      const isSub = (r.parent_id !== null && r.parent_author_name);
      
      const prodiPill = r.author_program 
        ? `<span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded-pill d-inline-flex align-items-center" style="font-size:10px;line-height:1;">${escHtml(r.author_program)}${r.author_angkatan ? ' • ' + escHtml(r.author_angkatan) : ''}</span>`
        : '';

      const rolePill = (r.author_role === 'admin')
        ? `<span class="badge bg-primary text-white px-1.5 py-0.5 rounded-pill d-inline-flex align-items-center" style="font-size:9.5px;line-height:1;">Admin</span>`
        : '';

      const quoteHtml = isSub 
        ? `<div class="chat-quote-box mb-2"><i class="bi bi-reply-fill text-primary" style="font-size:13px;"></i><span>Membalas ke <strong class="text-primary">@${escHtml(r.parent_author_name)}</strong></span></div>`
        : '';

      const cleanSnippet = escHtml((r.content || '').replace(/\r?\n/g, ' ').substring(0, 45));

      if (isMe) {
        return `
          <div class="chat-row mine" id="reply-${r.id}">
            <div class="chat-bubble my-bubble">
              <div class="d-flex align-items-center justify-content-between gap-2 mb-1" style="font-size: 11px;">
                <div class="d-flex align-items-center gap-1.5">
                  <span class="badge bg-primary text-white rounded-pill px-2 py-0.5" style="font-size:9.5px; height:18px; line-height:1;">Anda</span>
                  <span class="text-muted" style="line-height:1;">${r.time_ago}</span>
                  <i class="bi bi-check2-all text-primary" style="font-size: 14px;" title="Terkirim"></i>
                </div>
                ${r.can_delete ? `<button class="btn btn-sm text-danger p-0 border-0 bg-transparent ms-2 d-inline-flex align-items-center justify-content-center" onclick="deleteReply(${r.id})" title="Hapus pesan" style="font-size: 12px; width:20px; height:20px;"><i class="bi bi-trash"></i></button>` : ''}
              </div>
              ${quoteHtml}
              <div style="font-size: 13.5px; white-space: pre-line; line-height: 1.6; color:#0f2460;">${escHtml(r.content)}</div>
            </div>
          </div>
        `;
      } else {
        return `
          <div class="chat-row other" id="reply-${r.id}">
            <img src="${r.avatar_url}" class="chat-avatar shadow-sm mt-1" alt="${escHtml(r.author_name)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(r.author_name)}&background=0f2460&color=fff&size=36'">
            <div class="chat-bubble other-bubble">
              <div class="d-flex align-items-center justify-content-between gap-2 mb-1" style="font-size: 11px;">
                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                  <strong class="text-admin-primary" style="font-size:12.5px;">${escHtml(r.author_name)}</strong>
                  ${rolePill}
                  ${prodiPill}
                  <span class="text-muted ms-1">• ${r.time_ago}</span>
                </div>
                <div class="d-flex align-items-center gap-1.5">
                  ${!isLocked ? `<button class="btn btn-sm btn-link text-primary p-0 text-decoration-none d-inline-flex align-items-center gap-1" onclick="setReplyParent(${r.id}, '${escHtml(r.author_name)}', '${cleanSnippet}')" style="font-size:11.5px; line-height:1;"><i class="bi bi-reply-fill"></i><span>Balas</span></button>` : ''}
                  ${r.can_delete ? `<button class="btn btn-sm text-danger p-0 border-0 bg-transparent ms-1 d-inline-flex align-items-center justify-content-center" onclick="deleteReply(${r.id})" title="Hapus balasan" style="width:20px; height:20px;"><i class="bi bi-trash"></i></button>` : ''}
                </div>
              </div>
              ${quoteHtml}
              <div style="font-size: 13.5px; white-space: pre-line; line-height: 1.6; color:#1e293b;">${escHtml(r.content)}</div>
            </div>
          </div>
        `;
      }
    }

    // ── Smooth Scroll to Chat Bottom ───────────────────────────
    function scrollChatToBottom(smooth = true) {
      setTimeout(() => {
        const anchor = document.getElementById('chat-stream-anchor');
        if (anchor) {
          anchor.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'end' });
        }
      }, 60);
    }

    // ── Render Thread & Chat Room ──────────────────────────────
    function renderThreadDetail(t, replies) {
      forumActiveThreadId = t.id;
      const cat     = catLabels[t.category] || t.category;
      const catIcon = catIcons[t.category] || 'bi-tag-fill';
      const col     = catColors[t.category] || '#475569';
      const bg      = catBg[t.category]    || '#f8fafc';
      const locked  = t.is_locked == 1;
      const canDel  = t.can_delete;

      // 1. Room Header Setup
      const catBadge = document.getElementById('chat-header-category-badge');
      if (catBadge) {
        catBadge.innerHTML = `<i class="bi ${catIcon}"></i><span>${cat}</span>`;
        catBadge.style.background = bg;
        catBadge.style.color = col;
        catBadge.style.border = `1px solid ${col}30`;
        catBadge.className = 'badge rounded-pill d-inline-flex align-items-center gap-1.5 px-2.5';
      }

      const titleEl = document.getElementById('chat-header-title');
      if (titleEl) titleEl.textContent = t.title;

      const actionsEl = document.getElementById('chat-header-actions');
      if (actionsEl) {
        actionsEl.dataset.locked = locked ? '1' : '0';
        actionsEl.innerHTML = `
          <button class="btn btn-sm ${t.is_liked ? 'btn-danger shadow-sm' : 'btn-outline-danger'} rounded-pill px-3 d-inline-flex align-items-center justify-content-center gap-1.5" id="like-btn-${t.id}" onclick="toggleLike(${t.id})" style="height:34px; font-size:12px;">
            <i class="bi bi-heart${t.is_liked ? '-fill' : ''}"></i>
            <span class="d-none d-sm-inline">Suka</span>
            <span class="badge bg-white text-danger rounded-pill px-1.5 py-0.5" id="like-count-${t.id}" style="font-size:10px; line-height:1;">${t.like_count}</span>
          </button>
          <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center justify-content-center gap-1.5" onclick="copyCurrentThreadLink()" title="Salin Tautan Diskusi" style="height:34px; font-size:12px;">
            <i class="bi bi-link-45deg fs-6"></i>
            <span class="d-none d-md-inline">Salin Tautan</span>
          </button>
          ${canDel ? `<button class="btn btn-sm btn-outline-danger rounded-pill d-inline-flex align-items-center justify-content-center p-0" onclick="deleteThread(${t.id})" title="Hapus Topik" style="width:34px; height:34px;"><i class="bi bi-trash"></i></button>` : ''}
        `;
      }

      // 2. Pinned Starter Topic Setup
      const starterCard = document.getElementById('chat-topic-starter-card');
      if (starterCard) {
        const prodiPill = t.author_program 
          ? `<span class="badge bg-light text-secondary border px-2 py-0.5 rounded-pill" style="font-size:11px;">${escHtml(t.author_program)}${t.author_angkatan ? ' • Angkatan ' + escHtml(t.author_angkatan) : ''}</span>` 
          : '';
        const roleBadge = (t.author_role === 'admin') 
          ? `<span class="badge bg-primary text-white px-2 py-0.5 rounded-pill" style="font-size:10px;">Admin</span>` 
          : '';
        const pinBadge = (t.is_pinned == 1) 
          ? `<span class="badge rounded-pill px-2 py-0.5" style="background:#fef3c7;color:#b45309;border:1px solid #fde68a;"><i class="bi bi-pin-angle-fill me-1"></i>Pinned</span>` 
          : '';
        const lockBadge = (locked) 
          ? `<span class="badge bg-secondary text-white px-2 py-0.5 rounded-pill"><i class="bi bi-lock-fill me-1"></i>Dikunci</span>` 
          : '';

        starterCard.innerHTML = `
          <div class="card border border-light-subtle shadow-sm p-3 p-md-4 rounded-4 bg-white">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-3 mb-3 border-bottom border-light-subtle">
              <div class="d-flex align-items-center gap-2.5">
                <img src="${t.avatar_url}" class="forum-author-avatar shadow-sm" alt="${escHtml(t.author_name)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(t.author_name)}&background=0f2460&color=fff&size=42'">
                <div>
                  <div class="d-flex align-items-center gap-1.5 flex-wrap">
                    <strong class="text-admin-primary" style="font-size:14px;">${escHtml(t.author_name)}</strong>
                    ${roleBadge}
                    ${prodiPill}
                  </div>
                  <div class="text-muted" style="font-size:11px;">
                    <i class="bi bi-clock me-1"></i>Dimulai ${t.time_ago}
                  </div>
                </div>
              </div>
              <div class="d-flex align-items-center gap-1.5">
                ${pinBadge}
                ${lockBadge}
                <span class="badge bg-light text-muted border rounded-pill px-2.5 py-1" style="font-size:11px;">
                  <i class="bi bi-eye me-1"></i>${t.views} dilihat
                </span>
              </div>
            </div>
            <h5 class="fw-bold mb-2 text-admin-primary" style="line-height:1.4;">${escHtml(t.title)}</h5>
            <div class="text-dark" style="font-size:14px; white-space:pre-line; line-height:1.75;">${escHtml(t.content)}</div>
          </div>
        `;
      }

      // 3. Messages Stream Setup
      const countBadge = document.getElementById('chat-message-count-badge');
      if (countBadge) countBadge.textContent = replies.length;

      const messagesContainer = document.getElementById('chat-messages-container');
      if (messagesContainer) {
        if (replies.length === 0) {
          messagesContainer.innerHTML = `
            <div class="text-center py-4 text-muted">
              <div class="rounded-circle bg-white border border-light-subtle d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width:50px;height:50px;">
                <i class="bi bi-chat-dots text-primary fs-5"></i>
              </div>
              <div class="fw-semibold small text-dark">Belum ada obrolan di topik ini</div>
              <div class="text-muted" style="font-size:11.5px;">Jadilah alumni pertama yang menyapa atau membagikan pandangan Anda!</div>
            </div>`;
        } else {
          messagesContainer.innerHTML = replies.map(r => buildChatBubbleHtml(r, locked)).join('');
        }
      }

      // 4. Composer Form Setup
      const threadIdInput = document.getElementById('chat-thread-id');
      if (threadIdInput) threadIdInput.value = t.id;

      const composerWrap = document.getElementById('chat-composer-wrap');
      const chatInputText = document.getElementById('chat-input-text');
      const chatSendBtn = document.getElementById('chat-send-btn');
      
      cancelReplyParent();

      if (locked) {
        if (chatInputText) {
          chatInputText.disabled = true;
          chatInputText.placeholder = 'Topik diskusi ini telah dikunci oleh administrator.';
        }
        if (chatSendBtn) chatSendBtn.disabled = true;
      } else {
        if (chatInputText) {
          chatInputText.disabled = false;
          chatInputText.placeholder = 'Tulis tanggapan atau pesan Anda... (Tekan Enter untuk kirim, Shift+Enter untuk baris baru)';
        }
        if (chatSendBtn) chatSendBtn.disabled = false;
      }

      // 5. Scroll to bottom
      scrollChatToBottom(false);
    }

    // ── Real-Time Forum Polling System (AJAX Polling 4s) ─────────────────
    let forumActiveThreadId = 0;
    let forumMaxReplyId = 0;
    let forumPollTimer = null;

    function startForumPolling(threadId, initialReplies) {
      forumActiveThreadId = parseInt(threadId);
      forumMaxReplyId = 0;

      if (initialReplies && Array.isArray(initialReplies)) {
        initialReplies.forEach(r => {
          const rid = parseInt(r.id);
          if (rid > forumMaxReplyId) forumMaxReplyId = rid;
        });
      }

      stopForumPolling();

      forumPollTimer = setInterval(() => {
        if (!forumActiveThreadId || forumActiveThreadId <= 0) return;

        fetch(`api/forum.php?action=poll&thread_id=${forumActiveThreadId}&last_reply_id=${forumMaxReplyId}`)
          .then(r => r.json())
          .then(data => {
            if (!data.success || !data.new_replies || data.new_replies.length === 0) return;

            const chatContainer = document.getElementById('chat-messages-container');
            if (!chatContainer) return;

            if (chatContainer.innerHTML.includes('Belum ada obrolan')) {
              chatContainer.innerHTML = '';
            }

            let hasNew = false;
            const isLocked = document.getElementById('chat-header-actions')?.dataset.locked === '1';

            data.new_replies.forEach(r => {
              const rid = parseInt(r.id);
              if (rid > forumMaxReplyId) forumMaxReplyId = rid;

              if (document.getElementById(`reply-${r.id}`)) return;

              hasNew = true;
              chatContainer.insertAdjacentHTML('beforeend', buildChatBubbleHtml(r, isLocked));

              const countBadge = document.getElementById('chat-message-count-badge');
              if (countBadge) {
                const cur = parseInt(countBadge.textContent) || 0;
                countBadge.textContent = cur + 1;
              }
            });

            if (hasNew) scrollChatToBottom(true);
          })
          .catch(() => {});
      }, 4000);
    }

    function stopForumPolling() {
      forumActiveThreadId = 0;
      forumMaxReplyId = 0;
      if (forumPollTimer) {
        clearInterval(forumPollTimer);
        forumPollTimer = null;
      }
    }

    let forumParentReplyId = null;

    function setReplyParent(replyId, authorName, snippet = '') {
      forumParentReplyId = replyId;
      const quoteBar = document.getElementById('chat-quote-bar');
      const quoteAuthor = document.getElementById('chat-quote-author');
      const quoteText = document.getElementById('chat-quote-text');

      if (quoteAuthor) quoteAuthor.textContent = authorName;
      if (quoteText) quoteText.textContent = snippet ? `"${snippet}..."` : '';
      if (quoteBar) quoteBar.classList.remove('d-none');

      const textarea = document.getElementById('chat-input-text');
      if (textarea) {
        textarea.focus();
        textarea.placeholder = `Tulis balasan Anda untuk @${authorName}...`;
      }
    }

    function cancelReplyParent() {
      forumParentReplyId = null;
      const quoteBar = document.getElementById('chat-quote-bar');
      if (quoteBar) quoteBar.classList.add('d-none');

      const textarea = document.getElementById('chat-input-text');
      if (textarea) {
        textarea.placeholder = 'Tulis tanggapan atau pesan Anda... (Tekan Enter untuk kirim, Shift+Enter untuk baris baru)';
      }
    }

    function backToForumList() {
      stopForumPolling();
      document.getElementById('forum-detail-view').classList.add('d-none');
      const filterBar = document.getElementById('forum-filter-bar');
      if (filterBar) filterBar.classList.remove('d-none');
      document.getElementById('forum-list-view').classList.remove('d-none');
      cancelReplyParent();
      loadForumThreads(forumCurrentPage);
    }

    // ── Submit reply (Chat Message) ────────────────────────────
    function submitReply(e) {
      if (e) e.preventDefault();
      const threadId = parseInt(document.getElementById('chat-thread-id')?.value || forumActiveThreadId);
      const inputEl  = document.getElementById('chat-input-text');
      const content  = inputEl?.value.trim() || '';
      const errEl    = document.getElementById('chat-input-error');
      const iconEl   = document.getElementById('chat-send-icon');
      const spinEl   = document.getElementById('chat-send-spinner');
      const sendBtn  = document.getElementById('chat-send-btn');

      if (!content || threadId <= 0) return;

      if (errEl) errEl.classList.add('d-none');
      if (iconEl) iconEl.classList.add('d-none');
      if (spinEl) spinEl.classList.remove('d-none');
      if (sendBtn) sendBtn.disabled = true;

      const fd = new FormData();
      fd.append('thread_id', threadId);
      fd.append('content', content);
      if (forumParentReplyId) {
        fd.append('parent_id', forumParentReplyId);
      }
      fd.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? '' ?>');

      fetch('api/forum.php?action=reply', {method:'POST', body:fd})
        .then(r => r.json())
        .then(data => {
          if (iconEl) iconEl.classList.remove('d-none');
          if (spinEl) spinEl.classList.add('d-none');
          if (sendBtn) sendBtn.disabled = false;

          if (data.success) {
            if (inputEl) inputEl.value = '';
            cancelReplyParent();

            if (data.reply) {
              const chatContainer = document.getElementById('chat-messages-container');
              if (chatContainer) {
                if (chatContainer.innerHTML.includes('Belum ada obrolan')) {
                  chatContainer.innerHTML = '';
                }
                if (!document.getElementById(`reply-${data.reply.id}`)) {
                  chatContainer.insertAdjacentHTML('beforeend', buildChatBubbleHtml(data.reply, false));
                  if (parseInt(data.reply.id) > forumMaxReplyId) {
                    forumMaxReplyId = parseInt(data.reply.id);
                  }
                  const countBadge = document.getElementById('chat-message-count-badge');
                  if (countBadge) {
                    const cur = parseInt(countBadge.textContent) || 0;
                    countBadge.textContent = cur + 1;
                  }
                  scrollChatToBottom(true);
                }
              }
            } else {
              openThread(threadId);
            }
          } else {
            if (errEl) {
              errEl.textContent = data.message || 'Gagal mengirim pesan.';
              errEl.classList.remove('d-none');
            }
          }
        })
        .catch(() => {
          if (iconEl) iconEl.classList.remove('d-none');
          if (spinEl) spinEl.classList.add('d-none');
          if (sendBtn) sendBtn.disabled = false;
          if (errEl) {
            errEl.textContent = 'Gagal mengirim pesan. Silakan periksa koneksi Anda.';
            errEl.classList.remove('d-none');
          }
        });
    }

    // ── Listen to Enter key on Chat Textarea ───────────────────
    document.addEventListener('DOMContentLoaded', () => {
      const chatInput = document.getElementById('chat-input-text');
      if (chatInput) {
        chatInput.addEventListener('keydown', function(e) {
          if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            submitReply();
          }
        });
      }
    });

    // ── Like ───────────────────────────────────────────────────
    function toggleLike(threadId) {
      const fd = new FormData();
      fd.append('thread_id', threadId);
      fd.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? '' ?>');

      fetch('api/forum.php?action=like', {method:'POST', body:fd})
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            const btn   = document.getElementById(`like-btn-${threadId}`);
            const count = document.getElementById(`like-count-${threadId}`);
            if (btn) {
              btn.className = `btn btn-sm ${data.liked ? 'btn-danger shadow-sm' : 'btn-outline-danger'} rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5`;
              const icon = btn.querySelector('i');
              if (icon) icon.className = `bi bi-heart${data.liked ? '-fill' : ''}`;
            }
            if (count) count.textContent = data.count;
          }
        });
    }

    // ── Delete thread ──────────────────────────────────────────
    function deleteThread(id) {
      appConfirm({
        title: 'Hapus Topik Diskusi',
        message: 'Apakah Anda yakin ingin menghapus topik diskusi ini? Seluruh percakapan di dalamnya akan terhapus secara permanen.',
        icon: 'bi-trash3-fill',
        type: 'danger',
        confirmText: 'Ya, Hapus Topik',
        confirmBtnClass: 'btn-danger'
      }).then(confirmed => {
        if (!confirmed) return;
        const fd = new FormData();
        fd.append('id', id);
        fd.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? '' ?>');

        fetch('api/forum.php?action=delete_thread', {method:'POST', body:fd})
          .then(r => r.json())
          .then(data => {
            if (data.success) { 
              showAppToast('Topik diskusi berhasil dihapus.', 'success');
              backToForumList(); 
              loadForumThreads(forumCurrentPage); 
            } else {
              showAppToast(data.message || 'Gagal menghapus topik diskusi.', 'error');
            }
          })
          .catch(() => showAppToast('Terjadi kesalahan jaringan.', 'error'));
      });
    }

    // ── Delete reply ───────────────────────────────────────────
    function deleteReply(id) {
      appConfirm({
        title: 'Hapus Pesan',
        message: 'Apakah Anda yakin ingin menghapus pesan ini dari ruang diskusi?',
        icon: 'bi-trash3-fill',
        type: 'danger',
        confirmText: 'Ya, Hapus',
        confirmBtnClass: 'btn-danger'
      }).then(confirmed => {
        if (!confirmed) return;
        const fd = new FormData();
        fd.append('id', id);
        fd.append('csrf_token', '<?= $_SESSION['csrf_token'] ?? '' ?>');

        fetch('api/forum.php?action=delete_reply', {method:'POST', body:fd})
          .then(r => r.json())
          .then(data => {
            if (data.success) { 
              showAppToast('Pesan berhasil dihapus.', 'success');
              document.getElementById(`reply-${id}`)?.remove();
              const countBadge = document.getElementById('chat-message-count-badge');
              if (countBadge) {
                const cur = Math.max(0, (parseInt(countBadge.textContent) || 1) - 1);
                countBadge.textContent = cur;
              }
            } else {
              showAppToast(data.message || 'Gagal menghapus pesan.', 'error');
            }
          })
          .catch(() => showAppToast('Terjadi kesalahan jaringan.', 'error'));
      });
    }

    // ── Create new thread ──────────────────────────────────────
    function showNewThreadForm() { 
      if (!bsNewThreadModal) {
        const modalEl = document.getElementById('new-thread-modal');
        if (modalEl) bsNewThreadModal = new bootstrap.Modal(modalEl);
      }
      if (bsNewThreadModal) bsNewThreadModal.show(); 
    }

    const newThreadForm = document.getElementById('new-thread-form');
    if (newThreadForm) {
      newThreadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const errEl   = document.getElementById('nt-error');
        const btnText = document.getElementById('nt-submit-text');
        const spinner = document.getElementById('nt-submit-spinner');
        errEl.classList.add('d-none');
        btnText.classList.add('d-none');
        spinner.classList.remove('d-none');

        const fd = new FormData(newThreadForm);

        fetch('api/forum.php?action=create_thread', {method:'POST', body: fd})
          .then(r => r.json())
          .then(data => {
            btnText.classList.remove('d-none');
            spinner.classList.add('d-none');
            if (data.success) {
              if (bsNewThreadModal) bsNewThreadModal.hide();
              newThreadForm.reset();
              loadForumThreads(1);
              openThread(data.id);
            } else {
              errEl.textContent = data.message || 'Gagal membuat diskusi.';
              errEl.classList.remove('d-none');
            }
          })
          .catch(() => {
            btnText.classList.remove('d-none');
            spinner.classList.add('d-none');
            errEl.textContent = 'Terjadi kesalahan sistem saat membuat diskusi.';
            errEl.classList.remove('d-none');
          });
      });
    }

    // ── Category filter ────────────────────────────────────────
    document.querySelectorAll('.forum-cat-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        forumCurrentCat = btn.dataset.cat;
        document.querySelectorAll('.forum-cat-btn').forEach(b => {
          b.classList.remove('active', 'btn-primary');
          b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-primary', 'active');
        loadForumThreads(1);
      });
    });

    // ── Search debounce ────────────────────────────────────────
    const forumSearchEl = document.getElementById('forum-search-input');
    if (forumSearchEl) {
      forumSearchEl.addEventListener('input', () => {
        clearTimeout(forumSearchTimer);
        forumSearchTimer = setTimeout(() => loadForumThreads(1), 400);
      });
    }

    // ── Auto-load forum when tab opened ───────────────────────
    document.querySelectorAll('.nav-item[data-page="forum"]').forEach(btn => {
      btn.addEventListener('click', () => {
        document.getElementById('forum-list-view').classList.remove('d-none');
        document.getElementById('forum-detail-view').classList.add('d-none');
        loadForumThreads(1);
      });
    });

    // ── Utility: escape HTML ───────────────────────────────────
    function escHtml(str) {
      if (!str) return '';
      return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
    }
  </script>
</body>
</html>
