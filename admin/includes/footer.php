    </div><!-- end p-4 -->
  </div><!-- end admin-main -->

  <!-- ══ Logout Confirmation Modal ══ -->
  <div class="modal fade" id="admin-logout-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius:16px;">
        <div class="mb-3">
          <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:64px;height:64px;">
            <i class="bi bi-box-arrow-right text-danger fs-2"></i>
          </div>
        </div>
        <h5 class="fw-bold mb-2">Konfirmasi Logout</h5>
        <p class="text-muted mb-4">Apakah Anda yakin ingin keluar dari Admin Panel?</p>
        <div class="d-flex gap-3 justify-content-center">
          <button onclick="cancelAdminLogout()" class="btn btn-secondary px-4">Batal</button>
          <button onclick="confirmAdminLogout()" class="btn btn-danger px-4">Ya, Logout</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ Database Backup Single-Click Modal ══ -->
  <div class="modal fade" id="admin-backup-modal" tabindex="-1" aria-labelledby="adminBackupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
      <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius:18px;">
        <!-- Modal Header with gradient / institutional tone -->
        <div class="px-4 pt-4 pb-2 text-center">
          <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width:68px; height:68px; background:linear-gradient(135deg, #0f2460 0%, #1e3a8a 100%); color:#fbbf24;">
            <i class="bi bi-database-fill-down fs-2"></i>
          </div>
          <h5 class="fw-bold mb-1 text-admin-primary" id="adminBackupModalLabel">Cadangan Database Sistem</h5>
          <p class="text-muted small mb-0">Unduh snapshot data SQL penuh untuk keamanan &amp; pemulihan institusi.</p>
        </div>

        <div class="modal-body px-4 py-3">
          <!-- Information Summary Card -->
          <div class="p-3 rounded-3 mb-3" style="background:#f8fafc; border:1px solid #e2e8f0; font-size:12.5px;">
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light-subtle">
              <span class="text-muted"><i class="bi bi-hdd-network me-1.5 text-primary"></i>Database Target:</span>
              <span class="fw-bold text-dark font-monospace">alumni_db</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light-subtle">
              <span class="text-muted"><i class="bi bi-filetype-sql me-1.5 text-warning"></i>Format Berkas:</span>
              <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">.SQL Dump</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light-subtle">
              <span class="text-muted"><i class="bi bi-layers-half me-1.5 text-info"></i>Cakupan Data:</span>
              <span class="text-dark fw-semibold">Struktur Tabel &amp; Record Data</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-1">
              <span class="text-muted"><i class="bi bi-check-circle-fill me-1.5 text-success"></i>Kompatibilitas:</span>
              <span class="text-success fw-semibold">XAMPP, phpMyAdmin, MySQL</span>
            </div>
          </div>

          <!-- Status Indicator while downloading -->
          <div id="backup-progress-indicator" class="d-none text-center py-2">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            <span class="small fw-semibold text-primary">Sedang menyiapkan dan mengunduh berkas SQL...</span>
          </div>

          <div id="backup-success-alert" class="d-none alert alert-success py-2 px-3 small d-flex align-items-center gap-2 mb-0" style="border-radius:10px;">
            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
            <div><strong>Berhasil!</strong> Berkas cadangan SQL telah mulai diunduh ke perangkat Anda.</div>
          </div>
        </div>

        <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex gap-2">
          <button type="button" class="btn btn-outline-secondary px-3 py-2 flex-grow-1" data-bs-dismiss="modal" id="btn-cancel-backup" style="border-radius:10px; font-size:13px;">
            Tutup
          </button>
          <button type="button" onclick="executeDatabaseBackup()" id="btn-start-backup" class="btn btn-primary px-3 py-2 flex-grow-1 d-flex align-items-center justify-content-center gap-2 fw-semibold shadow-sm" style="border-radius:10px; font-size:13px; background:#0f2460; border-color:#0f2460;">
            <i class="bi bi-cloud-arrow-down-fill"></i>
            <span>Unduh Sekarang</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Bootstrap logout modal
    const bsAdminLogoutModal = new bootstrap.Modal(document.getElementById('admin-logout-modal'));

    function showAdminLogoutModal() {
      bsAdminLogoutModal.show();
    }
    function cancelAdminLogout() {
      bsAdminLogoutModal.hide();
    }
    function confirmAdminLogout() {
      window.location.href = 'logout.php';
    }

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

    // Toggle Admin Sidebar
    const adminSidebarToggleBtn = document.getElementById('admin-sidebar-toggle-btn');
    if (adminSidebarToggleBtn) {
      adminSidebarToggleBtn.addEventListener('click', function() {
        document.body.classList.toggle('admin-sidebar-collapsed');
        localStorage.setItem('admin-sidebar-collapsed', document.body.classList.contains('admin-sidebar-collapsed'));
      });
    }
  </script>
</body>
</html>
