      <!-- Admin Footer Claim -->
      <footer class="mt-5 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center text-muted" style="font-size: 11.5px;">
        <div>&copy; <?= date('Y') ?> Tracer Study Alumni &bull; Panel Admin</div>
        <div>
          Developed by <a href="https://github.com/WalZetass-Kar" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold text-secondary"><i class="bi bi-github me-1"></i>WalZetass-Kar</a>
        </div>
      </footer>
    </div><!-- end p-4 -->
  </div><!-- end admin-main -->

  <!-- ══ Logout Confirmation Modal ══ -->
  <div class="modal fade app-confirm-dialog" id="admin-logout-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
      <div class="modal-content border-0 shadow-lg">
        <div class="app-confirm-icon-wrap danger mx-auto">
          <i class="bi bi-box-arrow-right"></i>
        </div>
        <h5 class="app-confirm-title">Keluar dari Admin Panel?</h5>
        <p class="app-confirm-text">Sesi pengelolaan administrator akan diakhiri. Pastikan seluruh pekerjaan telah disimpan.</p>
        <div class="app-confirm-actions">
          <button type="button" onclick="cancelAdminLogout()" class="btn btn-outline-secondary">Batal</button>
          <button type="button" onclick="confirmAdminLogout()" class="btn btn-danger">
            <i class="bi bi-box-arrow-right me-1"></i>Ya, Keluar
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ Universal Admin Confirmation Dialog Modal ══ -->
  <div class="modal fade app-confirm-dialog" id="admin-confirm-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
      <div class="modal-content border-0 shadow-lg">
        <div id="admin-confirm-icon-wrap" class="app-confirm-icon-wrap warning mx-auto">
          <i id="admin-confirm-icon" class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="app-confirm-title" id="admin-confirm-title">Konfirmasi Tindakan</h5>
        <p class="app-confirm-text" id="admin-confirm-text">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        <div class="app-confirm-actions">
          <button type="button" class="btn btn-outline-secondary" id="admin-confirm-cancel-btn">Batal</button>
          <button type="button" class="btn btn-danger" id="admin-confirm-submit-btn">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Global Floating Toast Container -->
  <div id="app-toast-container"></div>

  <!-- ══ Database Backup Modal ══ -->
  <div class="modal fade" id="admin-backup-modal" tabindex="-1" aria-labelledby="adminBackupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
      <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
        <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#eff6ff;color:#1e3a8a;border:1px solid #bfdbfe;">
              <i class="bi bi-database-fill-down fs-5"></i>
            </div>
            <div>
              <h5 class="fw-bold mb-0 text-dark" style="font-size:15px;" id="adminBackupModalLabel">Cadangan Database</h5>
              <div class="text-muted small" style="font-size:11.5px;">Unduh snapshot SQL penuh</div>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body p-4">
          <!-- Information Summary Card -->
          <div class="p-3 rounded-3 mb-3 bg-light border" style="font-size:12.5px;">
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><i class="bi bi-hdd-network me-1.5 text-primary"></i>Database Target:</span>
              <span class="fw-bold text-dark font-monospace">alumni_db</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><i class="bi bi-filetype-sql me-1.5 text-warning"></i>Format Berkas:</span>
              <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">.SQL Dump</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
              <span class="text-muted"><i class="bi bi-layers-half me-1.5 text-info"></i>Cakupan Data:</span>
              <span class="text-dark fw-semibold">Struktur Tabel &amp; Record</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1">
              <span class="text-muted"><i class="bi bi-check-circle-fill me-1.5 text-success"></i>Kompatibilitas:</span>
              <span class="text-success fw-semibold">MySQL, MariaDB, phpMyAdmin</span>
            </div>
          </div>

          <!-- Status Indicator while downloading -->
          <div id="backup-progress-indicator" class="d-none text-center py-2">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            <span class="small fw-semibold text-primary">Sedang menyiapkan dan mengunduh berkas SQL...</span>
          </div>

          <div id="backup-success-alert" class="d-none alert alert-success py-2 px-3 small d-flex align-items-center gap-2 mb-0" style="border-radius:10px;">
            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
            <div><strong>Berhasil!</strong> Berkas cadangan SQL telah mulai diunduh.</div>
          </div>
        </div>

        <div class="modal-footer border-top bg-light py-2.5 px-4 d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal" id="btn-cancel-backup" style="border-radius:10px;">
            Batal
          </button>
          <button type="button" onclick="executeDatabaseBackup()" id="btn-start-backup" class="btn btn-primary btn-sm px-3 d-flex align-items-center gap-1.5 fw-semibold shadow-sm" style="border-radius:10px; background:#0f2460; border-color:#0f2460;">
            <i class="bi bi-cloud-arrow-down-fill"></i>
            <span>Unduh Sekarang</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Bootstrap logout modal with safe lazy-init
    function showAdminLogoutModal() {
      const el = document.getElementById('admin-logout-modal');
      if (el && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(el).show();
      }
    }
    function cancelAdminLogout() {
      const el = document.getElementById('admin-logout-modal');
      if (el && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(el).hide();
      }
    }
    function confirmAdminLogout() {
      window.location.href = 'logout.php';
    }

    // Universal Admin Confirmation Modal Helper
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
        const modalEl = document.getElementById('admin-confirm-modal');
        if (!modalEl) { resolve(window.confirm(message)); return; }

        const iconWrap = document.getElementById('admin-confirm-icon-wrap');
        const iconEl = document.getElementById('admin-confirm-icon');
        const titleEl = document.getElementById('admin-confirm-title');
        const textEl = document.getElementById('admin-confirm-text');
        const cancelBtn = document.getElementById('admin-confirm-cancel-btn');
        const submitBtn = document.getElementById('admin-confirm-submit-btn');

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

    // Modern Single-Click Database Backup Modal
    let bsBackupModal = null;

    function confirmDatabaseBackup() {
      openDatabaseBackupModal();
    }

    function openDatabaseBackupModal() {
      if (!bsBackupModal) {
        bsBackupModal = new bootstrap.Modal(document.getElementById('admin-backup-modal'));
      }
      // Reset state
      const progressEl = document.getElementById('backup-progress-indicator');
      const successEl = document.getElementById('backup-success-alert');
      const startBtn = document.getElementById('btn-start-backup');
      if (progressEl) progressEl.classList.add('d-none');
      if (successEl) successEl.classList.add('d-none');
      if (startBtn) {
        startBtn.disabled = false;
        startBtn.innerHTML = '<i class="bi bi-cloud-arrow-down-fill"></i><span>Unduh Sekarang</span>';
      }
      bsBackupModal.show();
    }

    function executeDatabaseBackup() {
      const startBtn = document.getElementById('btn-start-backup');
      const progressEl = document.getElementById('backup-progress-indicator');
      const successEl = document.getElementById('backup-success-alert');

      if (startBtn) {
        startBtn.disabled = true;
        startBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1.5" role="status"></span> Menyiapkan...';
      }
      if (progressEl) progressEl.classList.remove('d-none');
      if (successEl) successEl.classList.add('d-none');

      // Seamless download via hidden iframe without page redirect/freeze
      let downloadIframe = document.getElementById('hidden-backup-iframe');
      if (!downloadIframe) {
        downloadIframe = document.createElement('iframe');
        downloadIframe.id = 'hidden-backup-iframe';
        downloadIframe.style.display = 'none';
        document.body.appendChild(downloadIframe);
      }
      
      const backupUrl = 'api/backup_db.php?t=' + Date.now();
      downloadIframe.src = backupUrl;

      setTimeout(() => {
        if (progressEl) progressEl.classList.add('d-none');
        if (successEl) successEl.classList.remove('d-none');
        if (startBtn) {
          startBtn.disabled = false;
          startBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i><span>Unduh Ulang</span>';
        }
      }, 1500);
    }

    // Toggle Admin Desktop Sidebar
    const adminSidebarToggleBtn = document.getElementById('admin-sidebar-toggle-btn');
    if (adminSidebarToggleBtn) {
      adminSidebarToggleBtn.addEventListener('click', function() {
        document.body.classList.toggle('admin-sidebar-collapsed');
        try {
          localStorage.setItem('admin-sidebar-collapsed', document.body.classList.contains('admin-sidebar-collapsed'));
        } catch(e) {}
      });
    }

    // Explicit Mobile Sidebar Toggle Handler for Android & Touch Devices
    const adminMobileToggleBtn = document.getElementById('admin-mobile-toggle-btn') || document.querySelector('[data-bs-target="#adminMobileSidebar"]');
    if (adminMobileToggleBtn) {
      adminMobileToggleBtn.addEventListener('click', function(e) {
        const offcanvasEl = document.getElementById('adminMobileSidebar');
        if (offcanvasEl && window.bootstrap && typeof window.bootstrap.Offcanvas !== 'undefined') {
          const instance = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
          instance.toggle();
        }
      });
    }
  </script>
</body>
</html>
