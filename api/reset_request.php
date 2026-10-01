<?php
/**
 * Alumni API - Forgot Password Request
 * Handles: submit request, check status, set new password
 */
require_once dirname(__DIR__) . '/config/session.php';
startAppSession();

header('Content-Type: application/json');

require_once dirname(__DIR__) . '/config/Database.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    $db = \Config\Database::getConnection();

    // ── Action: Submit new reset request ──────────────────────────────
    if ($action === 'submit') {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email']    ?? '');

        if ($username === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Username dan email harus diisi dengan benar.']);
            exit;
        }

        // Find user
        $stmt = $db->prepare("SELECT `id` FROM `users` WHERE `username` = :username AND `email` = :email AND `role` = 'alumni' LIMIT 1");
        $stmt->execute(['username' => $username, 'email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Username dan email tidak cocok atau tidak ditemukan.']);
            exit;
        }

        // Check if there's already a pending/approved request for this user
        $stmt = $db->prepare("SELECT `id`, `status` FROM `password_reset_requests` WHERE `user_id` = :uid AND `status` IN ('pending','approved') LIMIT 1");
        $stmt->execute(['uid' => $user['id']]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $statusLabel = $existing['status'] === 'pending' ? 'sedang menunggu persetujuan Admin' : 'sudah disetujui Admin';
            echo json_encode([
                'success'  => true,
                'already'  => true,
                'status'   => $existing['status'],
                'message'  => "Pengajuan Anda $statusLabel. Silakan cek status pengajuan di bawah."
            ]);
            exit;
        }

        // Insert new request
        $stmt = $db->prepare("INSERT INTO `password_reset_requests` (`user_id`, `status`) VALUES (:uid, 'pending')");
        $stmt->execute(['uid' => $user['id']]);

        echo json_encode([
            'success' => true,
            'already' => false,
            'status'  => 'pending',
            'user_id' => $user['id'],
            'message' => 'Pengajuan berhasil dikirim! Silakan tunggu Admin untuk menyetujui permintaan Anda.'
        ]);
        exit;
    }

    // ── Action: Check status ───────────────────────────────────────────
    if ($action === 'check_status') {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email']    ?? '');

        if ($username === '' || $email === '') {
            echo json_encode(['success' => false, 'message' => 'Username dan email harus diisi.']);
            exit;
        }

        $stmt = $db->prepare("SELECT u.id FROM `users` u WHERE u.username = :username AND u.email = :email AND u.role = 'alumni' LIMIT 1");
        $stmt->execute(['username' => $username, 'email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
            exit;
        }

        $stmt = $db->prepare("SELECT `id`, `status` FROM `password_reset_requests` WHERE `user_id` = :uid AND `status` IN ('pending','approved') ORDER BY `created_at` DESC LIMIT 1");
        $stmt->execute(['uid' => $user['id']]);
        $req = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$req) {
            echo json_encode(['success' => true, 'status' => 'none', 'message' => 'Tidak ada pengajuan aktif.']);
        } else {
            echo json_encode(['success' => true, 'status' => $req['status'], 'request_id' => $req['id']]);
        }
        exit;
    }

    // ── Action: Set new password (only if approved) ────────────────────
    if ($action === 'set_password') {
        $username    = trim($_POST['username']     ?? '');
        $email       = trim($_POST['email']        ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPass = trim($_POST['confirm_pass'] ?? '');

        if ($username === '' || $email === '' || $newPassword === '') {
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
            exit;
        }

        if (strlen($newPassword) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
            exit;
        }

        if ($newPassword !== $confirmPass) {
            echo json_encode(['success' => false, 'message' => 'Konfirmasi password tidak cocok.']);
            exit;
        }

        // Verify user
        $stmt = $db->prepare("SELECT `id` FROM `users` WHERE `username` = :username AND `email` = :email AND `role` = 'alumni' LIMIT 1");
        $stmt->execute(['username' => $username, 'email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
            exit;
        }

        // Check that request is approved
        $stmt = $db->prepare("SELECT `id` FROM `password_reset_requests` WHERE `user_id` = :uid AND `status` = 'approved' LIMIT 1");
        $stmt->execute(['uid' => $user['id']]);
        $req = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$req) {
            echo json_encode(['success' => false, 'message' => 'Pengajuan Anda belum disetujui Admin.']);
            exit;
        }

        // Update password
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $db->prepare("UPDATE `users` SET `password` = :pass WHERE `id` = :uid")->execute(['pass' => $hashed, 'uid' => $user['id']]);

        // Mark request as completed
        $db->prepare("UPDATE `password_reset_requests` SET `status` = 'completed' WHERE `id` = :id")->execute(['id' => $req['id']]);

        echo json_encode(['success' => true, 'message' => 'Password berhasil diubah! Silakan login dengan password baru Anda.']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenali.']);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
}
