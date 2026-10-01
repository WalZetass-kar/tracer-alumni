    <!-- Edit Profil -->
    <section class="page-section" id="page-edit-profil">
      <h4 class="fw-bold mb-4" style="color:#1e3a8a;"><i class="bi bi-pencil-square me-2"></i>Edit Profil</h4>
      <div class="content-card p-4" style="max-width:640px;">
        <form id="edit-form">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-nama">Nama Lengkap</label>
              <input id="inp-nama" name="name" type="text" value="<?= htmlspecialchars($currentUser['name']) ?>" required class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-email">Email</label>
              <input id="inp-email" name="email" type="email" value="<?= htmlspecialchars($currentUser['email']) ?>" required class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-telp"><i class="bi bi-phone me-1"></i>No. HP</label>
              <input id="inp-telp" name="phone" type="tel" value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-alamat"><i class="bi bi-geo-alt me-1"></i>Alamat</label>
              <input id="inp-alamat" name="address" type="text" value="<?= htmlspecialchars($currentUser['address'] ?? '') ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-tgl-lahir"><i class="bi bi-calendar-heart me-1"></i>Tanggal Lahir</label>
              <input id="inp-tgl-lahir" name="tanggal_lahir" type="date" value="<?= htmlspecialchars($currentUser['tanggal_lahir'] ?? '') ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-linkedin"><i class="bi bi-linkedin me-1"></i>LinkedIn</label>
              <input id="inp-linkedin" name="linkedin" type="url" value="<?= htmlspecialchars($currentUser['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/..." class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small" style="color:#1e3a8a;" for="inp-website"><i class="bi bi-globe me-1"></i>Website</label>
              <input id="inp-website" name="website" type="url" value="<?= htmlspecialchars($currentUser['website'] ?? '') ?>" class="form-control">
            </div>
            <div class="col-12">
              <button class="btn btn-primary px-5" type="submit"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
              <p id="edit-error" class="text-danger fw-medium small mt-2 d-none"></p>
              <p id="edit-success" class="text-success fw-medium small mt-2 d-none">Profil berhasil disimpan!</p>
            </div>
          </div>
        </form>
      </div>
    </section>
