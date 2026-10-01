<?php
// User Settings data
$recoveryEmail  = htmlspecialchars($currentUser['recovery_email'] ?? '');
$privacyPhone   = (int)($currentUser['privacy_phone'] ?? 1);
$privacyEmail   = (int)($currentUser['privacy_email'] ?? 1);
$privacySocial  = (int)($currentUser['privacy_social'] ?? 1);
$notifJob       = (int)($currentUser['notif_email_job'] ?? 1);
$notifForum     = (int)($currentUser['notif_email_forum'] ?? 1);
$notifSound     = (int)($currentUser['notif_system_sound'] ?? 1);
?>
    <!-- Halaman Pengaturan Akun -->
    <section class="page-section" id="page-akun">

      <!-- Header Banner -->
      <div class="rounded-4 p-4 mb-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent));">
        <!-- SVG background watermark -->
        <svg viewBox="0 0 24 24" fill="currentColor" class="position-absolute" style="right:20px; bottom:-20px; width:130px; height:130px; opacity:0.08; color:#ffffff; pointer-events:none;">
          <path d="M12 1L3 5V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V5L12 1ZM12 7C13.66 7 15 8.34 15 10C15 11.66 13.66 13 12 13C10.34 13 9 11.66 9 10C9 8.34 10.34 7 12 7ZM16.5 17.5C15.22 18.43 13.67 19 12 19C10.33 19 8.78 18.43 7.5 17.5C7.22 16.71 7.82 15.86 8.66 15.86H15.34C16.18 15.86 16.78 16.71 16.5 17.5Z"/>
        </svg>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative" style="z-index:2;">
          <div>
            <div class="d-inline-flex align-items-center rounded-pill px-3 py-1 mb-2 shadow-sm" style="background:#ffffff; color:#0f2460; font-size:12px; font-weight:700; gap:8px;">
              <i class="bi bi-gear-wide-connected text-primary" style="font-size:14px;"></i>
              <span style="color:#0f2460;">Pusat Konfigurasi Akun</span>
            </div>
            <h4 class="fw-bold mb-1 text-white">Pengaturan Akun Alumni</h4>
            <p class="mb-0 opacity-75 small text-white">Kelola kata sandi, tema antarmuka visual, proteksi privasi, dan preferensi notifikasi Anda.</p>
          </div>
        </div>
      </div>

      <!-- ===== SUB-TAB NAVIGATION BAR ===== -->
      <div class="card border border-light-subtle shadow-sm p-2 mb-4 rounded-3 bg-white">
        <div class="filter-pill-scroll no-scrollbar py-1 d-flex align-items-center gap-2" id="settings-tab-list">
          <button type="button" class="btn btn-sm btn-primary active rounded-pill settings-tab-btn flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold" data-target="sec-keamanan" onclick="switchSettingsTab('sec-keamanan', this)">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Keamanan &amp; Sandi</span>
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill settings-tab-btn flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold" data-target="sec-tampilan" onclick="switchSettingsTab('sec-tampilan', this)">
            <i class="bi bi-palette-fill"></i>
            <span>Tampilan &amp; Tema</span>
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill settings-tab-btn flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold" data-target="sec-privasi" onclick="switchSettingsTab('sec-privasi', this)">
            <i class="bi bi-eye-slash-fill"></i>
            <span>Kendali Privasi</span>
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill settings-tab-btn flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold" data-target="sec-notifikasi" onclick="switchSettingsTab('sec-notifikasi', this)">
            <i class="bi bi-bell-fill"></i>
            <span>Notifikasi &amp; Alert</span>
          </button>
        </div>
      </div>

      <!-- ===== 1. AKUN & KEAMANAN (SECURITY) ===== -->
      <div class="content-card p-4 mb-4" id="sec-keamanan">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
          <h5 class="fw-bold mb-0 text-admin-primary"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Akun &amp; Keamanan (Security)</h5>
          <span class="rounded-pill px-3 py-1 fw-bold" style="background:#e0f2fe; color:#0369a1; font-size:12px;">Perlindungan Akun</span>
        </div>
        <p class="text-muted small mb-4">Kelola kata sandi, email pemulihan cadangan, dan opsi keamanan akun Anda.</p>

        <div class="row g-4">
          <!-- Ganti Password -->
          <div class="col-md-6 border-end-md">
            <h6 class="fw-bold mb-3" style="color:#1e3a8a;"><i class="bi bi-key-fill me-2"></i>Ganti Kata Sandi</h6>
            <form id="profil-change-pass-form">
              <div class="mb-3">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Password Saat Ini</label>
                <div class="input-group">
                  <input type="password" id="input-old-pass" name="old_password" class="form-control" placeholder="Masukkan password lama Anda" required>
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassVisibility('input-old-pass', this)"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Password Baru</label>
                <div class="input-group">
                  <input type="password" id="input-new-pass" name="new_password" class="form-control" placeholder="Minimal 8 karakter" required>
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassVisibility('input-new-pass', this)"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Konfirmasi Password Baru</label>
                <div class="input-group">
                  <input type="password" id="input-confirm-pass" name="confirm_password" class="form-control" placeholder="Ulangi password baru" required>
                  <button class="btn btn-outline-secondary" type="button" onclick="togglePassVisibility('input-confirm-pass', this)"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <button type="submit" class="btn btn-primary px-4"><i class="bi bi-shield-check me-1"></i>Perbarui Password</button>
              <p id="profil-pass-error" class="text-danger fw-medium small mt-2 mb-0 d-none"></p>
              <p id="profil-pass-success" class="text-success fw-medium small mt-2 mb-0 d-none"></p>
            </form>
          </div>

          <!-- Opsi Pemulihan Akun & Email Cadangan -->
          <div class="col-md-6">
            <h6 class="fw-bold mb-3" style="color:#1e3a8a;"><i class="bi bi-envelope-at-fill me-2"></i>Opsi Pemulihan Akun</h6>
            <form id="profil-recovery-form">
              <div class="mb-3">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Email Pemulihan Cadangan</label>
                <input type="email" id="inp-recovery-email" name="recovery_email" class="form-control" value="<?= $recoveryEmail ?>" placeholder="contoh: email.cadangan@gmail.com">
                <div class="form-text small text-muted">Email pemulihan digunakan untuk bantuan reset sandi jika sewaktu-waktu Anda lupa kata sandi utama.</div>
              </div>
              <div class="p-3 bg-light rounded-3 border mb-3">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-shield-fill-check text-success fs-5"></i>
                  <div>
                    <div class="fw-bold small" style="color:#1e3a8a;">Status Keamanan Sesi</div>
                    <div class="text-muted small">Terlindungi dengan Enkripsi Sesi & Fitur Anti-Fixation Sesi.</div>
                  </div>
                </div>
              </div>
              <button type="submit" class="btn btn-outline-primary px-4"><i class="bi bi-save me-1"></i>Simpan Email Pemulihan</button>
              <p id="profil-recovery-error" class="text-danger fw-medium small mt-2 mb-0 d-none"></p>
              <p id="profil-recovery-success" class="text-success fw-medium small mt-2 mb-0 d-none"></p>
            </form>
          </div>
        </div>
      </div>

      <!-- ===== 2. TAMPILAN & TEMA (APPEARANCE) ===== -->
      <div class="content-card p-4 mb-4 d-none" id="sec-tampilan">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
          <h5 class="fw-bold mb-0 text-admin-primary"><i class="bi bi-palette-fill me-2 text-warning"></i>Pusat Pengaturan Tampilan &amp; Tema (Appearance)</h5>
          <span class="rounded-pill px-3 py-1 fw-bold" style="background:#fef3c7; color:#92400e; font-size:12px;">Pilih Tema Favorit</span>
        </div>
        <p class="text-muted small mb-4">Pilih tema favorit Anda untuk mengubah seluruh nuansa warna, latar belakang, dan gaya visual portal alumni secara instan.</p>

        <!-- Gallery Grid Tema -->
        <div class="row g-3">
          <!-- 1. Default LP3I Theme -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between bg-white shadow-sm position-relative" id="akun-theme-card-default">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge bg-primary px-2.5 py-1"><i class="bi bi-palette-fill me-1"></i> <?= htmlspecialchars(getSetting('campus_short_name', 'Campus')) ?> Default</span>
                  <span class="badge rounded-pill bg-light text-dark border">Klasik</span>
                </div>
                <div class="p-2 mb-2 rounded border bg-light">
                  <div class="fw-bold text-primary small"><?= htmlspecialchars(getSetting('campus_short_name', 'Campus')) ?> Royal Blue</div>
                  <div class="text-muted" style="font-size:10px;">Nuansa biru resmi profesional</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('default')" class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2 theme-btn-choice" data-theme-name="default">
                <i class="bi bi-check-circle me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>

          <!-- 2. Dark Mode Pure Black -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between bg-dark text-white shadow-sm position-relative" id="akun-theme-card-dark">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge bg-secondary px-2.5 py-1"><i class="bi bi-moon-stars-fill me-1"></i> Dark Pure Black</span>
                  <span class="badge rounded-pill bg-dark border text-info">OLED</span>
                </div>
                <div class="p-2 mb-2 rounded border border-secondary" style="background:#0a0a0a;">
                  <div class="fw-bold text-info small">Pure OLED Black</div>
                  <div class="text-secondary" style="font-size:10px;">Hitam pekat & kontras cyan</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('dark')" class="btn btn-outline-info btn-sm w-100 rounded-pill mt-2 theme-btn-choice" data-theme-name="dark">
                <i class="bi bi-moon-stars me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>

          <!-- 3. Purple Elegan (Arpin Studio) -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between shadow-sm position-relative" id="akun-theme-card-purple" style="background:#F6F0E6;">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge text-dark px-2.5 py-1" style="background:#FCD60F;border:1px solid #3B2A70;"><i class="bi bi-brush-fill me-1"></i> Purple Creative</span>
                  <span class="badge rounded-pill bg-light text-dark border">Arpin</span>
                </div>
                <div class="p-2 mb-2 rounded border bg-white">
                  <div class="fw-bold small" style="color:#3B2A70;">Arpin Creative Studio</div>
                  <div style="color:#736394;font-size:10px;">Warm Cream & Deep Violet</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('purple')" class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2 theme-btn-choice" data-theme-name="purple" style="border-color:#3B2A70;color:#3B2A70;">
                <i class="bi bi-palette-fill me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>

          <!-- 4. Sage Green -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between shadow-sm position-relative" id="akun-theme-card-sage" style="background:#f4f8f6;">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge text-white px-2.5 py-1" style="background:#436e4f;"><i class="bi bi-flower1 me-1"></i> Sage Green</span>
                  <span class="badge rounded-pill bg-light text-dark border">Natural</span>
                </div>
                <div class="p-2 mb-2 rounded border bg-white">
                  <div class="fw-bold small" style="color:#436e4f;">Sage Green Natural</div>
                  <div style="color:#648e72;font-size:10px;">Hijau alami rileks & tenang</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('sage')" class="btn btn-outline-success btn-sm w-100 rounded-pill mt-2 theme-btn-choice" data-theme-name="sage">
                <i class="bi bi-tree me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>

          <!-- 5. Pixel Retro -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between shadow-sm position-relative" id="akun-theme-card-pixel" style="background:#F5EBE0;border:2px solid #1c1917 !important;">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge text-dark px-2.5 py-1" style="background:#FFE500;border:1px solid #1c1917;"><i class="bi bi-controller me-1"></i> Pixel Retro</span>
                  <span class="badge rounded-pill bg-warning text-dark border border-dark">Arcade</span>
                </div>
                <div class="p-2 mb-2 rounded border bg-white" style="border:1.5px solid #1c1917 !important;">
                  <div class="fw-bold small" style="color:#1c1917;">Warm Arcade Vintage</div>
                  <div style="color:#57534e;font-size:10px;">Warm Beige & Coral Orange</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('pixel')" class="btn btn-outline-dark btn-sm w-100 rounded-pill mt-2 theme-btn-choice" data-theme-name="pixel">
                <i class="bi bi-controller me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>

          <!-- 6. Pop Notebook Grid -->
          <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between shadow-sm position-relative" id="akun-theme-card-pop" style="background:#1d6cdb;background-image:linear-gradient(rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.2) 1px, transparent 1px);background-size:16px 16px;">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge text-white px-2.5 py-1" style="background:#ff007a;border:1px solid #0f172a;"><i class="bi bi-journal-richtext me-1"></i> Pop Notebook</span>
                  <span class="badge rounded-pill bg-warning text-dark border border-dark">Grid Blueprint</span>
                </div>
                <div class="p-2 mb-2 rounded border bg-white" style="border:1.5px solid #0f172a !important;">
                  <div class="fw-bold small" style="color:#0f172a;">Blueprint Grid Paper</div>
                  <div style="color:#475569;font-size:10px;">Kertas binder & catatan ceria</div>
                </div>
              </div>
              <button onclick="changeThemeAndHighlight('pop')" class="btn btn-light btn-sm w-100 rounded-pill mt-2 fw-bold theme-btn-choice" data-theme-name="pop" style="border:2px solid #0f172a;">
                <i class="bi bi-journal-bookmark-fill me-1"></i>Gunakan Tema Ini
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== 3. KENDALI PRIVASI (PRIVACY) ===== -->
      <div class="content-card p-4 mb-4 d-none" id="sec-privasi">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
          <h5 class="fw-bold mb-0 text-admin-primary"><i class="bi bi-eye-slash-fill me-2 text-success"></i>Kendali Privasi (Privacy Settings)</h5>
          <span class="rounded-pill px-3 py-1 fw-bold" style="background:#dcfce7; color:#166534; font-size:12px;">Proteksi Data Profil</span>
        </div>
        <p class="text-muted small mb-4">Fitur penting keamanan informasi: Anda memiliki kendali penuh untuk menyembunyikan kontak pribadi dari direktori alumni publik.</p>

        <form id="profil-privacy-form">
          <div class="vstack gap-3 mb-4">
            <!-- Toggle No. HP -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-phone-vibrate me-1"></i>Tampilkan Nomor HP ke Alumni Lain</div>
                <div class="text-muted small">Jika dinonaktifkan, nomor HP Anda disembunyikan dan murni hanya dapat dilihat oleh Administrator kampus.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="privacy_phone" name="privacy_phone" <?= $privacyPhone ? 'checked' : '' ?>>
              </div>
            </div>

            <!-- Toggle Email -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-envelope-check me-1"></i>Tampilkan Alamat Email di Direktori Publik</div>
                <div class="text-muted small">Jika dinonaktifkan, alamat email utama Anda disembunyikan dari pencarian direktori alumni.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="privacy_email" name="privacy_email" <?= $privacyEmail ? 'checked' : '' ?>>
              </div>
            </div>

            <!-- Toggle Medsos -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-share me-1"></i>Tampilkan Tautan Media Sosial (LinkedIn, IG, FB)</div>
                <div class="text-muted small">Matikan jika Anda tidak ingin akun sosial media Anda ditampilkan di kartu direktori publik alumni.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="privacy_social" name="privacy_social" <?= $privacySocial ? 'checked' : '' ?>>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-shield-check me-1"></i>Simpan Pengaturan Privasi</button>
          <p id="profil-privacy-error" class="text-danger fw-medium small mt-2 mb-0 d-none"></p>
          <p id="profil-privacy-success" class="text-success fw-medium small mt-2 mb-0 d-none"></p>
        </form>
      </div>

      <!-- ===== 4. NOTIFIKASI (NOTIFICATIONS) ===== -->
      <div class="content-card p-4 mb-4 d-none" id="sec-notifikasi">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
          <h5 class="fw-bold mb-0 text-admin-primary"><i class="bi bi-bell-fill me-2 text-primary"></i>Pengaturan Notifikasi (Notifications)</h5>
          <span class="rounded-pill px-3 py-1 fw-bold" style="background:#ede9fe; color:#5b21b6; font-size:12px;">Preferensi Alert</span>
        </div>
        <p class="text-muted small mb-4">Pilihan untuk mengaktifkan atau menonaktifkan pemberitahuan email dan suara notifikasi sistem sesuai kebutuhan Anda.</p>

        <form id="profil-notif-form">
          <div class="vstack gap-3 mb-4">
            <!-- Toggle Notif Email Lowongan -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-briefcase me-1"></i>Pemberitahuan Email Lowongan Kerja Baru</div>
                <div class="text-muted small">Kirimkan pesan email otomatis saat ada lowongan karir terbaru yang dipublikasikan oleh mitra atau admin.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="notif_email_job" name="notif_email_job" <?= $notifJob ? 'checked' : '' ?>>
              </div>
            </div>

            <!-- Toggle Notif Email Balasan Forum -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-chat-left-text me-1"></i>Pemberitahuan Email Balasan Diskusi Forum</div>
                <div class="text-muted small">Kirimkan pesan email saat alumni lain membalas atau memberikan tanggapan pada postingan forum Anda.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="notif_email_forum" name="notif_email_forum" <?= $notifForum ? 'checked' : '' ?>>
              </div>
            </div>

            <!-- Toggle Suara Alert System -->
            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div>
                <div class="fw-bold small" style="color:#1e3a8a;"><i class="bi bi-volume-up me-1"></i>Suara & Alert Pemberitahuan Dashboard</div>
                <div class="text-muted small">Bunyikan nada alert halus saat ada pemberitahuan baru di dashboard alumni.</div>
              </div>
              <div class="form-check form-switch fs-5 mb-0">
                <input class="form-check-input" type="checkbox" role="switch" id="notif_system_sound" name="notif_system_sound" <?= $notifSound ? 'checked' : '' ?>>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-bell-slash me-1"></i>Simpan Pengaturan Notifikasi</button>
          <p id="profil-notif-error" class="text-danger fw-medium small mt-2 mb-0 d-none"></p>
          <p id="profil-notif-success" class="text-success fw-medium small mt-2 mb-0 d-none"></p>
        </form>
      </div>

    </section>

    <script>
    // Sub-tab Switcher for Settings Sections
    function switchSettingsTab(targetId, btnEl) {
      // Update button active states
      document.querySelectorAll('.settings-tab-btn').forEach(btn => {
        btn.classList.remove('btn-primary', 'active');
        btn.classList.add('btn-outline-secondary');
      });
      if (btnEl) {
        btnEl.classList.remove('btn-outline-secondary');
        btnEl.classList.add('btn-primary', 'active');
      }

      // Toggle tab sections
      const sections = ['sec-keamanan', 'sec-tampilan', 'sec-privasi', 'sec-notifikasi'];
      sections.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
          if (id === targetId) {
            el.classList.remove('d-none');
          } else {
            el.classList.add('d-none');
          }
        }
      });

      // Save user tab choice
      try {
        sessionStorage.setItem('active_settings_tab', targetId);
      } catch (e) {}
    }

    // Toggle Password Visibility
    function togglePassVisibility(inputId, btn) {
      const inp = document.getElementById(inputId);
      if (!inp) return;
      const isPass = inp.type === 'password';
      inp.type = isPass ? 'text' : 'password';
      btn.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    }

    // Change Theme & Update Button States
    function changeThemeAndHighlight(theme) {
      if (typeof setAppTheme === 'function') {
        setAppTheme(theme);
      } else {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('app-theme', theme);
      }
      updateThemeButtons(theme);
    }

    function updateThemeButtons(currentTheme) {
      document.querySelectorAll('.theme-btn-choice').forEach(btn => {
        const t = btn.getAttribute('data-theme-name');
        if (t === currentTheme) {
          btn.classList.remove('btn-outline-primary', 'btn-outline-info', 'btn-outline-success', 'btn-outline-dark', 'btn-light');
          btn.classList.add('btn-primary');
          btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Sedang Digunakan';
        } else {
          btn.classList.remove('btn-primary');
          if (t === 'dark') btn.classList.add('btn-outline-info');
          else if (t === 'sage') btn.classList.add('btn-outline-success');
          else if (t === 'pixel') btn.classList.add('btn-outline-dark');
          else if (t === 'pop') btn.classList.add('btn-light');
          else btn.classList.add('btn-outline-primary');
          btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Gunakan Tema Ini';
        }
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      const activeTheme = localStorage.getItem('app-theme') || 'default';
      updateThemeButtons(activeTheme);

      // Restore active settings tab (from URL hash or sessionStorage)
      let initialTab = 'sec-keamanan';
      const hash = window.location.hash ? window.location.hash.replace('#', '') : '';
      if (['sec-keamanan', 'sec-tampilan', 'sec-privasi', 'sec-notifikasi'].includes(hash)) {
        initialTab = hash;
      } else {
        const savedTab = sessionStorage.getItem('active_settings_tab');
        if (savedTab && ['sec-keamanan', 'sec-tampilan', 'sec-privasi', 'sec-notifikasi'].includes(savedTab)) {
          initialTab = savedTab;
        }
      }

      const targetBtn = document.querySelector(`.settings-tab-btn[data-target="${initialTab}"]`);
      if (targetBtn) {
        switchSettingsTab(initialTab, targetBtn);
      }
    });
    </script>
