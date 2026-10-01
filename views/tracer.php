  <?php
  $status = $tracerData['status'] ?? '';
  $bekerjaClass = ($status === 'bekerja') ? '' : 'd-none';
  $kuliahClass = ($status === 'kuliah') ? '' : 'd-none';
  $wirausahaClass = ($status === 'wirausaha') ? '' : 'd-none';
  $gajiVal = $tracerData['gaji'] ?? '';
  $jenjangVal = $tracerData['jenjang'] ?? '';
  ?>
      <!-- Tracer Study -->
      <section class="page-section" id="page-tracer">
        <h4 class="fw-bold mb-4" style="color:#1e3a8a;"><i class="bi bi-file-earmark-text-fill me-2"></i>Tracer Study</h4>
        <div class="content-card p-4">
          <form id="tracer-form">
            <div class="mb-4">
              <label class="form-label fw-semibold" style="color:#1e3a8a;">Status Anda Saat Ini</label>
              <div class="d-flex gap-3 flex-wrap">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="tracer-status" value="bekerja" id="status-bekerja" <?= ($status === 'bekerja') ? 'checked' : '' ?>>
                  <label class="form-check-label" for="status-bekerja">Bekerja</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="tracer-status" value="kuliah" id="status-kuliah" <?= ($status === 'kuliah') ? 'checked' : '' ?>>
                  <label class="form-check-label" for="status-kuliah">Kuliah Lanjut</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="tracer-status" value="wirausaha" id="status-wirausaha" <?= ($status === 'wirausaha') ? 'checked' : '' ?>>
                  <label class="form-check-label" for="status-wirausaha">Wirausaha</label>
                </div>
              </div>
            </div>

            <!-- Conditional: Bekerja -->
            <div id="tracer-bekerja" class="<?= $bekerjaClass ?> row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Nama Perusahaan</label>
                <input id="inp-perusahaan" name="perusahaan" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['perusahaan'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Posisi / Jabatan</label>
                <input id="inp-posisi" name="posisi" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['posisi'] ?? '') ?>">
              </div>
              <div class="col-md-12">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Alamat Perusahaan</label>
                <textarea id="inp-alamat-pekerjaan" name="alamat_pekerjaan" class="form-control" rows="2"><?= htmlspecialchars($tracerData['alamat_pekerjaan'] ?? '') ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Rentang Gaji</label>
                <select id="inp-gaji" name="gaji" class="form-select">
                  <option value="< Rp 3.000.000" <?= ($gajiVal === '< Rp 3.000.000') ? 'selected' : '' ?>>&lt; Rp 3.000.000</option>
                  <option value="Rp 3.000.000 - 5.000.000" <?= ($gajiVal === 'Rp 3.000.000 - 5.000.000') ? 'selected' : '' ?>>Rp 3.000.000 - 5.000.000</option>
                  <option value="Rp 5.000.000 - 10.000.000" <?= ($gajiVal === 'Rp 5.000.000 - 10.000.000') ? 'selected' : '' ?>>Rp 5.000.000 - 10.000.000</option>
                  <option value="> Rp 10.000.000" <?= ($gajiVal === '> Rp 10.000.000') ? 'selected' : '' ?>>&gt; Rp 10.000.000</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Mulai Bekerja</label>
                <input id="inp-mulai-kerja" name="mulai_kerja" type="date" class="form-control" value="<?= htmlspecialchars($tracerData['mulai_kerja'] ?? '') ?>">
              </div>
            </div>

            <!-- Conditional: Kuliah -->
            <div id="tracer-kuliah" class="<?= $kuliahClass ?> row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Universitas</label>
                <input id="inp-universitas" name="universitas" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['universitas'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Program Studi</label>
                <input id="inp-program-studi" name="program_studi" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['program_studi'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Jenjang</label>
                <select id="inp-jenjang" name="jenjang" class="form-select">
                  <option value="D3" <?= ($jenjangVal === 'D3') ? 'selected' : '' ?>>D3</option>
                  <option value="D4" <?= ($jenjangVal === 'D4') ? 'selected' : '' ?>>D4</option>
                  <option value="S1" <?= ($jenjangVal === 'S1') ? 'selected' : '' ?>>S1 / Sarjana</option>
                  <option value="S2" <?= ($jenjangVal === 'S2') ? 'selected' : '' ?>>S2 / Magister</option>
                  <option value="S3" <?= ($jenjangVal === 'S3') ? 'selected' : '' ?>>S3 / Doktor</option>
                  <option value="Profesi" <?= ($jenjangVal === 'Profesi') ? 'selected' : '' ?>>Profesi</option>
                </select>

              </div>
            </div>

            <!-- Conditional: Wirausaha -->
            <div id="tracer-wirausaha" class="<?= $wirausahaClass ?> row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Nama Usaha</label>
                <input id="inp-nama-usaha" name="nama_usaha" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['nama_usaha'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Bidang Usaha</label>
                <input id="inp-bidang-usaha" name="bidang_usaha" type="text" class="form-control" value="<?= htmlspecialchars($tracerData['bidang_usaha'] ?? '') ?>">
              </div>
              <div class="col-md-12">
                <label class="form-label fw-semibold small" style="color:#1e3a8a;">Alamat Tempat Usaha</label>
                <textarea id="inp-alamat-usaha" name="alamat_usaha" class="form-control" rows="2"><?= htmlspecialchars($tracerData['alamat_usaha'] ?? '') ?></textarea>
              </div>
            </div>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap pt-2">
              <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-1"></i>Kirim Data</button>
              <p id="tracer-error" class="text-danger fw-medium small mb-0 d-none"></p>
              <p id="tracer-success" class="text-success fw-medium small mb-0 d-none">Tracer study berhasil dikirim!</p>
            </div>
          </form>
        </div>
      </section>
