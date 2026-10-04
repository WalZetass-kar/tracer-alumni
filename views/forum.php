<?php 
$currentUserId = (int)($_SESSION['user_id'] ?? 0); 
$currentUserName = htmlspecialchars($_SESSION['user_name'] ?? $currentUser['name'] ?? 'Alumni'); 
?>
<script>
  window.currentUserId = <?= $currentUserId ?>;
  window.currentUserName = <?= json_encode($currentUserName) ?>;
</script>

<!-- ══ Forum Diskusi Alumni ══ -->
<section class="page-section" id="page-forum">

  <!-- Header Banner: Institutional Modern Theme -->
  <div class="rounded-4 p-4 mb-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent));">
    <!-- SVG background decoration -->
    <svg viewBox="0 0 24 24" fill="currentColor" class="position-absolute" style="right:20px; bottom:-20px; width:140px; height:140px; opacity:0.08; color:#ffffff; pointer-events:none;">
      <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM4 12C4 7.58 7.58 4 12 4C16.42 4 20 7.58 20 12C20 16.42 16.42 20 12 20C7.58 20 4 16.42 4 12ZM16 11H13V8C13 7.45 12.55 7 12 7C11.45 7 11 7.45 11 8V11H8C7.45 11 7 11.45 7 12C7 12.55 7.45 13 8 13H11V16C11 16.55 11.45 17 12 17C12.55 17 13 16.55 13 16V13H16C16.55 13 17 12.55 17 12C17 11.45 16.55 11 16 11Z"/>
    </svg>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index:2;">
      <div>
        <div class="d-inline-flex align-items-center rounded-pill px-3 py-1 mb-2 shadow-sm forum-header-pill" style="background: rgba(255, 255, 255, 0.95); color: #0f2460; font-size: 12px; font-weight: 700; gap: 8px;">
          <i class="bi bi-chat-square-quote-fill text-primary" style="font-size: 14px;"></i>
          <span style="color: #0f2460;">Ruang Komunikasi &amp; Kolaborasi Alumni</span>
        </div>
        <h4 class="fw-bold mb-1 text-white">Forum Diskusi Alumni</h4>
        <p class="mb-0 opacity-75 small text-white">Diskusikan peluang karir, pengalaman kerja, riset akademik, dan perkuat jejaring alumni <?= htmlspecialchars(getSetting('campus_short_name', 'LP3I')) ?>.</p>
        
        <!-- Live Counters: High-Contrast Solid Pills -->
        <div class="d-flex flex-wrap gap-2 mt-3" style="font-size: 12px;">
          <div class="forum-stat-pill d-inline-flex align-items-center rounded-pill shadow-sm px-3 py-1.5" style="background: #ffffff; color: #0f2460; gap: 8px; font-weight: 600;">
            <i class="bi bi-chat-quote-fill text-primary" style="font-size: 14px;"></i>
            <span style="color: #0f2460;"><strong id="forum-stat-threads" style="color: #0f2460; font-weight: 800;"><?= number_format($forumStats['total_threads'] ?? 0) ?></strong> Topik Diskusi</span>
          </div>
          <div class="forum-stat-pill d-inline-flex align-items-center rounded-pill shadow-sm px-3 py-1.5" style="background: #ffffff; color: #0f2460; gap: 8px; font-weight: 600;">
            <i class="bi bi-chat-left-dots-fill text-primary" style="font-size: 14px;"></i>
            <span style="color: #0f2460;"><strong id="forum-stat-replies" style="color: #0f2460; font-weight: 800;"><?= number_format($forumStats['total_replies'] ?? 0) ?></strong> Balasan Komunitas</span>
          </div>
          <div class="forum-stat-pill d-inline-flex align-items-center rounded-pill shadow-sm px-3 py-1.5" style="background: #ffffff; color: #0f2460; gap: 8px; font-weight: 600;">
            <i class="bi bi-people-fill text-success" style="font-size: 14px;"></i>
            <span style="color: #0f2460;"><strong id="forum-stat-contributors" style="color: #0f2460; font-weight: 800;"><?= number_format($forumStats['total_contributors'] ?? 0) ?></strong> Alumni Terhubung</span>
          </div>
        </div>
      </div>

      <div class="flex-shrink-0">
        <button class="btn btn-light fw-bold px-3 py-2 shadow-sm text-primary d-inline-flex align-items-center justify-content-center gap-2 rounded-3" id="btn-new-thread" onclick="showNewThreadForm()" style="height:40px; font-size:13.5px;">
          <i class="bi bi-pencil-square text-warning fs-6"></i>
          <span>Mulai Diskusi Baru</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Category Tabs, Search & Sort Bar -->
  <div class="card border border-light-subtle shadow-sm p-3 mb-4 rounded-3 bg-white" id="forum-filter-bar">
    <div class="row g-2 align-items-center justify-content-between">
      <!-- Category Pills Scrollable -->
      <div class="col-12 col-lg-7">
        <div class="filter-pill-scroll no-scrollbar py-1 d-flex align-items-center gap-2" id="forum-category-tabs">
          <?php
          $cats = [
            'semua'   => ['label' => 'Semua',          'icon' => 'bi-grid-fill'],
            'umum'    => ['label' => 'Umum',           'icon' => 'bi-chat-dots-fill'],
            'karir'   => ['label' => 'Karir & Loker',  'icon' => 'bi-briefcase-fill'],
            'akademik'=> ['label' => 'Akademik',       'icon' => 'bi-mortarboard-fill'],
            'alumni'  => ['label' => 'Jejaring Alumni','icon' => 'bi-people-fill'],
            'lainnya' => ['label' => 'Lainnya',        'icon' => 'bi-tag-fill']
          ];
          foreach ($cats as $k => $v):
          ?>
          <button type="button" class="btn btn-sm <?= $k==='semua' ? 'btn-primary active' : 'btn-outline-secondary' ?> rounded-pill forum-cat-btn flex-shrink-0 d-inline-flex align-items-center justify-content-center" data-cat="<?= $k ?>">
            <i class="bi <?= $v['icon'] ?>"></i>
            <span><?= $v['label'] ?></span>
          </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Search & Sort Controls -->
      <div class="col-12 col-lg-5">
        <div class="d-flex gap-2 align-items-center justify-content-lg-end">
          <!-- Sort Dropdown -->
          <select id="forum-sort-select" class="form-select form-select-sm" onchange="changeForumSort(this.value)">
            <option value="latest">Terbaru &amp; Aktif</option>
            <option value="popular">Paling Ramai</option>
            <option value="liked">Paling Disukai</option>
          </select>

          <!-- Search Input with Clear Button -->
          <div class="input-group input-group-sm flex-grow-1 forum-search-group" style="max-width: 260px;">
            <span class="input-group-text bg-white border-end-0 text-muted d-inline-flex align-items-center justify-content-center">
              <i class="bi bi-search" style="font-size:12px;"></i>
            </span>
            <input type="text" id="forum-search-input" class="form-control border-start-0 border-end-0 ps-1" placeholder="Cari topik diskusi..." style="font-size:12.5px;">
            <button class="btn btn-outline-secondary border-start-0 d-none d-inline-flex align-items-center justify-content-center p-0" type="button" id="forum-clear-search" onclick="clearForumSearch()" title="Hapus pencarian" style="width:34px;">
              <i class="bi bi-x-lg" style="font-size:11px;"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Thread List View -->
  <div id="forum-list-view">
    <div id="forum-thread-list">
      <div class="text-center py-5 text-muted">
        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Memuat diskusi alumni...
      </div>
    </div>
    <!-- Pagination -->
    <div id="forum-pagination" class="d-flex justify-content-center gap-2 mt-4"></div>
  </div>

  <!-- ══ UPGRADED: Modern Chat Room / Discussion View ══ -->
  <div id="forum-detail-view" class="d-none">
    <div class="forum-chat-wrapper shadow-sm rounded-4 bg-white border border-light-subtle overflow-hidden">
      <!-- Chat Room Header (Sticky Top Bar) -->
      <div class="forum-chat-header px-3 px-md-4 py-2.5 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white sticky-top" style="z-index: 10;">
        <div class="d-flex align-items-center gap-2.5 min-w-0">
          <button class="btn btn-outline-secondary btn-sm px-3 rounded-pill d-inline-flex align-items-center justify-content-center gap-1.5 flex-shrink-0" onclick="backToForumList()" title="Kembali ke Daftar" style="height:34px; font-size:12px;">
            <i class="bi bi-arrow-left fs-6"></i>
            <span class="d-none d-sm-inline">Kembali</span>
          </button>
          <div class="min-w-0">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span id="chat-header-category-badge" class="badge rounded-pill d-inline-flex align-items-center gap-1.5 px-2.5" style="font-size:11px; height:26px;"></span>
              <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill d-inline-flex align-items-center gap-1.5" style="font-size:10.5px; height:26px; padding: 0 10px;">
                <span class="chat-live-dot"></span>
                <span>Live Diskusi</span>
              </span>
            </div>
            <h6 class="fw-bold mb-0 text-admin-primary text-truncate mt-1" id="chat-header-title" style="font-size: 14.5px; max-width: 480px; line-height: 1.35;"></h6>
          </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
          <div id="chat-header-actions" class="d-flex align-items-center gap-2">
            <!-- Dynamic Actions (Like, Share, Delete) injected here -->
          </div>
        </div>
      </div>

      <!-- Chat Room Body: Pinned Starter Topic & Conversation Stream -->
      <div class="forum-chat-body p-3 p-md-4" style="background:#f8fafc; min-height: 480px;">
        
        <!-- Pinned Starter Topic (Original Post) -->
        <div id="chat-topic-starter-card" class="mb-4">
          <!-- Injected dynamically by renderThreadDetail -->
        </div>

        <!-- Chat Timeline Divider -->
        <div class="chat-timeline-divider my-4">
          <span class="px-3 py-1 rounded-pill bg-white border border-light-subtle text-muted fw-semibold small shadow-sm d-inline-flex align-items-center gap-1.5" style="font-size: 11.5px;">
            <i class="bi bi-chat-left-text-fill text-primary"></i>
            <span>Ruang Obrolan &amp; Balasan</span>
            <span class="badge bg-primary text-white rounded-pill px-1.5" id="chat-message-count-badge">0</span>
          </span>
        </div>

        <!-- Conversational Chat Stream -->
        <div id="chat-messages-container" class="d-flex flex-column gap-3">
          <!-- Injected dynamically by renderThreadDetail & poll -->
        </div>

        <!-- Anchor for auto-scroll -->
        <div id="chat-stream-anchor"></div>
      </div>

      <!-- Docked Sticky Bottom Chat Composer -->
      <div class="forum-chat-composer p-3 p-md-3 bg-white border-top sticky-bottom" style="z-index: 10;">
        <!-- Quoting Indicator Bar -->
        <div id="chat-quote-bar" class="d-none mb-2">
          <div class="p-2 px-3 rounded-3 bg-primary-subtle border border-primary-subtle d-flex align-items-center justify-content-between" style="font-size:12px;">
            <div class="d-flex align-items-center gap-2 min-w-0">
              <i class="bi bi-reply-fill text-primary fs-6 flex-shrink-0"></i>
              <span class="text-truncate">Membalas ke <strong class="text-primary" id="chat-quote-author"></strong>: <span class="text-muted" id="chat-quote-text"></span></span>
            </div>
            <button type="button" class="btn-close ms-2" style="font-size: 10px;" onclick="cancelReplyParent()" title="Batal Membalas"></button>
          </div>
        </div>

        <div id="chat-composer-wrap">
          <!-- Form will be injected by renderThreadDetail or handled -->
          <form id="chat-message-form" onsubmit="submitReply(event)">
            <input type="hidden" id="chat-thread-id" value="">
            <div id="chat-input-error" class="alert alert-danger py-1.5 px-3 small d-none mb-2" style="border-radius:8px;"></div>
            
            <div class="d-flex align-items-end gap-2">
              <div class="flex-grow-1 position-relative">
                <textarea id="chat-input-text" class="form-control chat-textarea" rows="2" placeholder="Tulis tanggapan atau pesan Anda... (Tekan Enter untuk kirim, Shift+Enter untuk baris baru)" required style="border-radius: 14px; font-size: 13.5px; resize: none; padding: 10px 14px;"></textarea>
              </div>

              <button type="submit" class="btn btn-primary d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0 chat-send-btn" id="chat-send-btn" style="border-radius: 12px; width: 44px; height: 44px; background: #0f2460; border-color: #0f2460;" title="Kirim Pesan">
                <span id="chat-send-icon"><i class="bi bi-send-fill" style="font-size: 15px;"></i></span>
                <span id="chat-send-spinner" class="d-none"><span class="spinner-border spinner-border-sm"></span></span>
              </button>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2 px-1 text-muted" style="font-size: 11px;">
              <span><i class="bi bi-shield-check text-success me-1"></i>Percakapan santun &amp; profesional</span>
              <span class="d-none d-sm-inline opacity-75">Enter untuk kirim • Shift+Enter baris baru</span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</section>

<!-- ══ Modal: Buat Diskusi Baru ══ -->
<div class="modal fade" id="new-thread-modal" tabindex="-1" aria-labelledby="newThreadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px; overflow:hidden;">
      <div class="modal-header border-bottom py-3 px-4 justify-content-between align-items-center bg-white">
        <h5 class="modal-title fw-bold text-admin-primary d-flex align-items-center gap-2" id="newThreadModalLabel">
          <i class="bi bi-pencil-square text-primary"></i> Mulai Topik Diskusi Baru
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body p-4">
        <!-- Guidelines Banner -->
        <div class="p-3 mb-3 rounded-3" style="background:#eff6ff; border:1px solid #bfdbfe; font-size:12px; color:#1e40af;">
          <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill text-primary fs-6 flex-shrink-0 mt-0.5"></i>
            <div>
              <strong>Etika Forum Komunitas Alumni:</strong> Sampaikan pertanyaan, pengalaman karir, maupun diskusi akademik dengan bahasa yang santun, profesional, dan saling membangun.
            </div>
          </div>
        </div>

        <form id="new-thread-form">
          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
          
          <div class="row g-3">
            <div class="col-12 col-md-5">
              <label class="form-label fw-semibold small text-admin-primary">Kategori Topik</label>
              <select name="category" id="nt-category" class="form-select form-select-sm py-2" style="border-radius:10px;">
                <option value="umum">💬 Umum &amp; Diskusi Bebas</option>
                <option value="karir">💼 Karir, Lowongan &amp; Industri</option>
                <option value="akademik">🎓 Akademik, Riset &amp; Studi Lanjut</option>
                <option value="alumni">🤝 Jejaring &amp; Komunitas Alumni</option>
                <option value="lainnya">📌 Lain-lain</option>
              </select>
            </div>

            <div class="col-12 col-md-7">
              <label class="form-label fw-semibold small text-admin-primary">Judul Diskusi</label>
              <input type="text" name="title" id="nt-title" class="form-control form-control-sm py-2" placeholder="Tuliskan judul yang jelas &amp; ringkas..." required maxlength="150" style="border-radius:10px;">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-admin-primary d-flex justify-content-between">
                <span>Isi &amp; Uraian Diskusi</span>
                <span class="text-muted fw-normal" style="font-size:11px;">Mendukung format paragraf</span>
              </label>
              <textarea name="content" id="nt-content" class="form-control" rows="6" placeholder="Uraikan pertanyaan, informasi, atau topik yang ingin Anda bagikan dengan sesama alumni..." required style="font-size:13.5px; border-radius:10px;"></textarea>
            </div>
          </div>

          <div id="nt-error" class="alert alert-danger d-none py-2 px-3 small mt-3 mb-0" style="border-radius:10px;"></div>

          <div class="d-flex gap-2 justify-content-end mt-4 pt-2 border-top">
            <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal" style="font-size:13px; border-radius:10px;">
              Batal
            </button>
            <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-1.5 shadow-sm" id="nt-submit-btn" style="font-size:13px; border-radius:10px; background:#0f2460; border-color:#0f2460;">
              <span id="nt-submit-text"><i class="bi bi-send-fill me-1"></i>Publikasikan Topik</span>
              <span id="nt-submit-spinner" class="d-none"><span class="spinner-border spinner-border-sm me-1"></span>Memproses...</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  /* ══ Precise Icon & Element Alignment ══ */
  .bi, i.bi {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    vertical-align: middle !important;
    line-height: 1 !important;
    flex-shrink: 0;
  }

  /* ══ Category Filter Buttons & Controls ══ */
  .forum-cat-btn {
    height: 38px !important;
    min-height: 38px !important;
    padding: 0 16px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    gap: 8px !important;
    border-radius: 9999px !important;
    line-height: 1 !important;
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  }
  .forum-cat-btn i.bi {
    font-size: 14px !important;
    line-height: 1 !important;
  }
  .forum-cat-btn.active {
    background-color: #0f2460 !important;
    border-color: #0f2460 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(15, 36, 96, 0.2) !important;
  }

  #forum-sort-select {
    height: 38px !important;
    min-height: 38px !important;
    border-radius: 10px !important;
    border-color: #cbd5e1 !important;
    font-size: 13px !important;
    color: #1e293b !important;
    font-weight: 500 !important;
    padding: 0 32px 0 12px !important;
  }

  .forum-search-group {
    height: 38px !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    border: 1px solid #cbd5e1 !important;
  }
  .forum-search-group .input-group-text {
    height: 36px !important;
    width: 36px !important;
    padding: 0 !important;
    border: none !important;
    background: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #64748b !important;
  }
  .forum-search-group .form-control {
    height: 36px !important;
    border: none !important;
    font-size: 13px !important;
    padding: 0 8px !important;
    box-shadow: none !important;
  }
  .forum-search-group .btn {
    height: 36px !important;
    border: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
  }

  /* ══ Thread Card Styling ══ */
  .forum-thread-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background-color: #ffffff;
    transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease !important;
  }
  .forum-thread-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15, 36, 96, 0.08) !important;
    border-color: #93c5fd !important;
  }
  .forum-thread-card:active {
    transform: translateY(0);
  }
  .forum-author-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
  }

  /* ══ Live Chat Room Styles ══ */
  .forum-chat-wrapper {
    position: relative;
    border-radius: 16px;
    background-color: #ffffff;
  }
  .chat-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #10b981;
    display: inline-block;
    flex-shrink: 0;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: chatPulse 2s infinite;
  }
  @keyframes chatPulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
  }

  .chat-timeline-divider {
    text-align: center;
    position: relative;
  }
  .chat-timeline-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e2e8f0;
    z-index: 1;
  }
  .chat-timeline-divider > span {
    position: relative;
    z-index: 2;
  }

  /* Chat Message Bubbles */
  .chat-row {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    width: 100%;
  }
  .chat-row.mine {
    justify-content: flex-end;
  }
  .chat-row.other {
    justify-content: flex-start;
  }

  .chat-bubble {
    max-width: 82%;
    border-radius: 16px;
    padding: 12px 16px;
    position: relative;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    font-size: 13.5px;
    line-height: 1.6;
    word-break: break-word;
  @media (max-width: 576px) {
    #btn-new-thread {
      width: 100% !important;
    }
    .forum-stat-pill {
      font-size: 11px !important;
      padding: 4px 10px !important;
    }
    .chat-bubble {
      max-width: 92%;
      font-size: 13px !important;
    }
    .forum-search-group {
      max-width: 100% !important;
    }
    .chat-textarea {
      font-size: 16px !important;
    }
  }

  /* Other User's Message */
  .chat-bubble.other-bubble {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-top-left-radius: 4px;
    color: #1e293b;
  }

  /* My Message */
  .chat-bubble.my-bubble {
    background-color: #eff6ff;
    border: 1px solid #bfdbfe;
    border-top-right-radius: 4px;
    color: #0f2460;
  }

  .chat-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 1.5px solid #dbeafe;
    flex-shrink: 0;
  }

  .chat-quote-box {
    background: rgba(15, 36, 96, 0.05);
    border-left: 3px solid #3b82f6;
    border-radius: 6px;
    padding: 6px 10px;
    margin-bottom: 8px;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .chat-send-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 !important;
  }
  #chat-send-icon, #chat-send-spinner {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
  }

  .chat-textarea:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
  }
</style>
