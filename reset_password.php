<?php
/**
 * Alumni Portal - Reset Password Page
 * Validasi token SHA-256 dari URL, cek expired_at dan is_used.
 */
require_once __DIR__ . '/config/session.php';
startAppSession();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/config/Database.php';

$rawToken = trim($_GET['token'] ?? '');
$error    = '';
$valid    = false;
$req      = null;

if ($rawToken === '') {
    $error = 'Token tidak ditemukan. Silakan ajukan permintaan reset password kembali.';
} else {
    try {
        $db          = \Config\Database::getConnection();
        $hashedToken = hash('sha256', $rawToken);

        $stmt = $db->prepare("
            SELECT pr.id, pr.user_id, pr.expired_at, pr.is_used
            FROM `password_resets` pr
            WHERE pr.token = :token
            LIMIT 1
        ");
        $stmt->execute(['token' => $hashedToken]);
        $req = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$req) {
            $error = 'Link reset password tidak valid.';
        } elseif ((int) $req['is_used'] === 1) {
            $error = 'Link ini sudah pernah digunakan. Silakan ajukan permintaan reset password baru.';
        } elseif (new DateTime() > new DateTime($req['expired_at'])) {
            $error = 'Link reset password sudah kedaluwarsa (berlaku 15 menit). Silakan ajukan permintaan baru.';
        } else {
            $valid = true;
        }
    } catch (Throwable $e) {
        $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
    }
}

// Process form submission (password baru)
$formError   = '';
$formSuccess = '';
if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirm     = $_POST['confirm_password'] ?? '';

    if (strlen($newPassword) < 8) {
        $formError = 'Password minimal 8 karakter.';
    } elseif ($newPassword !== $confirm) {
        $formError = 'Password dan konfirmasi tidak cocok.';
    } else {
        try {
            $db          = \Config\Database::getConnection();
            $hashedToken = hash('sha256', $rawToken);

            // Double-check token masih valid sebelum simpan
            $stmtCheck = $db->prepare("SELECT id FROM `password_resets` WHERE token = :token AND is_used = 0 AND expired_at > NOW() LIMIT 1");
            $stmtCheck->execute(['token' => $hashedToken]);
            if (!$stmtCheck->fetch()) {
                $formError = 'Token sudah tidak valid. Silakan ajukan permintaan baru.';
            } else {
                $db->beginTransaction();

                // Update password user
                $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
                $db->prepare("UPDATE `users` SET `password` = :pwd WHERE `id` = :id")
                   ->execute(['pwd' => $hashed, 'id' => $req['user_id']]);

                // Tandai token sebagai is_used = 1
                $db->prepare("UPDATE `password_resets` SET `is_used` = 1 WHERE `token` = :token")
                   ->execute(['token' => $hashedToken]);

                $db->commit();

                // Redirect ke login dengan pesan sukses
                $_SESSION['reset_success'] = 'Password berhasil diubah! Silakan login dengan password baru Anda.';
                header('Location: login.php?reset=success');
                exit;
            }
        } catch (Throwable $e) {
            if (isset($db) && $db->inTransaction()) $db->rollBack();
            $formError = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - Alumni LP3I</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --primary: #1e3a8a; }
    body {
      font-family: 'Outfit', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      background: radial-gradient(circle at 10% 20%, rgb(15,23,42) 0%, rgb(30,58,138) 90%);
    }
    .card-reset { background:#fff; border-radius:24px; padding:44px 40px; width:100%; max-width:460px; box-shadow:0 20px 50px rgba(0,0,0,.3); }
    @media (max-width:480px) { .card-reset { padding:32px 24px; } }
    .input-wrapper { position:relative; }
    .input-wrapper .icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:16px; pointer-events:none; }
    .input-wrapper input { padding-left:42px; padding-right:44px; height:48px; border-radius:12px; font-size:14px; border:1px solid #cbd5e1; transition:all .2s; }
    .input-wrapper input:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(30,58,138,.08); outline:none; }
    .eye-btn { position:absolute; right:14px; top:50%; transform:translateY(-50%); border:none; background:transparent; color:#94a3b8; cursor:pointer; font-size:16px; padding:0; }
    .eye-btn:hover { color:var(--primary); }
    .btn-primary-custom { height:48px; border-radius:24px; background:var(--primary); border:none; color:#fff; font-weight:700; font-size:15px; transition:all .3s; }
    .btn-primary-custom:hover { background:#1d4ed8; transform:translateY(-1px); box-shadow:0 10px 25px rgba(30,58,138,.25); }
    .btn-primary-custom:disabled { background:#94a3b8; transform:none; box-shadow:none; }
    .strength-bar { height:4px; border-radius:4px; transition:width .3s, background .3s; }
  </style>
</head>
<body>
  <div class="card-reset">
    <!-- Logo & Heading -->
    <div class="text-center mb-4">
      <img src="assets/Logo.png" alt="LP3I" width="60" height="60" style="object-fit:contain;">
      <h4 class="fw-bold mt-3 mb-1" style="color:#1e3a8a;">
        <?= $valid ? 'Buat Password Baru' : 'Link Tidak Valid' ?>
      </h4>
      <p class="text-muted small mb-0">Portal Alumni LP3I Pekanbaru</p>
    </div>

    <?php if (!$valid): ?>
    <!-- Error State -->
    <div class="p-4 rounded-3 text-center mb-4" style="background:#fef2f2;border:1px solid #fecaca;">
      <i class="bi bi-shield-x-fill fs-2 text-danger d-block mb-2"></i>
      <p class="fw-semibold mb-1 text-danger">Akses Ditolak</p>
      <p class="text-muted small mb-0"><?= htmlspecialchars($error) ?></p>
    </div>
    <a href="forgot_password.php" class="btn btn-primary-custom w-100 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
      <i class="bi bi-arrow-repeat"></i> Ajukan Permintaan Baru
    </a>
    <div class="text-center mt-3">
      <a href="login.php" class="text-muted small" style="text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
      </a>
    </div>

    <?php else: ?>
    <!-- Form State -->
    <div class="alert mb-4" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;color:#1e3a8a;font-size:13px;">
      <i class="bi bi-clock-fill me-2"></i>
      Link ini berlaku hingga <strong><?= date('H:i', strtotime($req['expired_at'])) ?> WIB</strong>.
      Segera buat password baru Anda.
    </div>

    <?php if ($formError): ?>
    <div class="alert mb-4" style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;color:#dc2626;font-size:13.5px;">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($formError) ?>
    </div>
    <?php endif; ?>

    <form method="POST" id="reset-form">
      <input type="hidden" name="token" value="<?= htmlspecialchars($rawToken) ?>">

      <!-- Password Baru -->
      <div class="mb-3">
        <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Password Baru</label>
        <div class="input-wrapper">
          <i class="bi bi-lock-fill icon"></i>
          <input type="password" id="new-password" name="new_password" placeholder="Minimal 8 karakter" required minlength="8">
          <button type="button" class="eye-btn" onclick="toggleEye('new-password','eye1')">
            <i class="bi bi-eye-slash" id="eye1"></i>
          </button>
        </div>
        <!-- Strength bar -->
        <div class="mt-2" style="background:#e5e7eb;border-radius:4px;overflow:hidden;height:4px;">
          <div id="strength-bar" class="strength-bar" style="width:0%;background:#dc2626;"></div>
        </div>
        <div id="strength-text" class="mt-1" style="font-size:11px;"></div>
      </div>

      <!-- Konfirmasi Password -->
      <div class="mb-4">
        <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Konfirmasi Password</label>
        <div class="input-wrapper">
          <i class="bi bi-lock icon"></i>
          <input type="password" id="confirm-password" name="confirm_password" placeholder="Ulangi password baru" required>
          <button type="button" class="eye-btn" onclick="toggleEye('confirm-password','eye2')">
            <i class="bi bi-eye-slash" id="eye2"></i>
          </button>
        </div>
        <div id="match-text" class="mt-1" style="font-size:11px;"></div>
      </div>

      <button type="submit" id="submit-btn" class="btn btn-primary-custom w-100 d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        <span id="btn-text">Simpan Password Baru</span>
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="login.php" class="text-muted small" style="text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
      </a>
    </div>

    <script>
      function toggleEye(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'text' ? 'bi bi-eye' : 'bi bi-eye-slash';
      }

      const newPass  = document.getElementById('new-password');
      const confPass = document.getElementById('confirm-password');
      const sBar     = document.getElementById('strength-bar');
      const sTxt     = document.getElementById('strength-text');
      const mTxt     = document.getElementById('match-text');

      newPass.addEventListener('input', () => {
        const v = newPass.value;
        let score = 0;
        if (v.length >= 8)           score++;
        if (/[A-Z]/.test(v))         score++;
        if (/[0-9]/.test(v))         score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const lvls = [
          { pct:'25%', color:'#dc2626', label:'Sangat Lemah' },
          { pct:'50%', color:'#f97316', label:'Lemah'        },
          { pct:'75%', color:'#eab308', label:'Sedang'       },
          { pct:'100%',color:'#16a34a', label:'Kuat'         },
        ];
        const l = lvls[score - 1] || { pct:'0%', color:'#dc2626', label:'' };
        sBar.style.width = l.pct; sBar.style.background = l.color;
        sTxt.textContent = l.label ? `Kekuatan: ${l.label}` : '';
        sTxt.style.color = l.color;
        checkMatch();
      });
      confPass.addEventListener('input', checkMatch);

      function checkMatch() {
        if (!confPass.value) { mTxt.innerHTML = ''; return; }
        if (newPass.value === confPass.value) {
          mTxt.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Password cocok'; mTxt.style.color = '#16a34a';
        } else {
          mTxt.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Password tidak cocok'; mTxt.style.color = '#dc2626';
        }
      }

      document.getElementById('reset-form').addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
      });
    </script>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
