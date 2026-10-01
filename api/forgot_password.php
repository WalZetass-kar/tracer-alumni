<?php
/**
 * API - Forgot Password (Fixed)
 * Fungsionalitas utama ada di api/reset_request.php
 * File ini diperbaiki agar kompatibel dengan skema tabel yang aktual.
 */

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/session.php';
startAppSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

$email    = trim($_POST['email']    ?? '');
$username = trim($_POST['username'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';

try {
    $db = \Config\Database::getConnection();

    // Cari user berdasarkan email (dan username jika disertakan)
    if ($username !== '') {
        $stmt = $db->prepare("SELECT `id` FROM `users` WHERE `username` = :username AND `email` = :email AND `role` = 'alumni' LIMIT 1");
        $stmt->execute(['username' => $username, 'email' => $email]);
    } else {
        $stmt = $db->prepare("SELECT `id` FROM `users` WHERE `email` = :email AND `role` = 'alumni' LIMIT 1");
        $stmt->execute(['email' => $email]);
    }
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Pesan ambigu untuk keamanan (tidak bocorkan apakah email terdaftar)
        echo json_encode([
            'success'  => true,
            'approved' => false,
            'message'  => 'Jika email terdaftar, permintaan reset password Anda telah dikirim. Silakan tunggu persetujuan admin.'
        ]);
        exit;
    }

    // Cek apakah sudah ada request pending/approved (gunakan kolom yang sesuai skema)
    $stmtCheck = $db->prepare("SELECT `id`, `status` FROM `password_reset_requests` WHERE `user_id` = :uid AND `status` IN ('pending','approved') ORDER BY `created_at` DESC LIMIT 1");
    $stmtCheck->execute(['uid' => $user['id']]);
    $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $isApproved = $existing['status'] === 'approved';
        echo json_encode([
            'success'  => true,
            'approved' => $isApproved,
            'message'  => $isApproved
                ? 'Permintaan Anda sudah disetujui admin! Silakan buat password baru.'
                : 'Permintaan reset password Anda sedang menunggu persetujuan admin.'
        ]);
        exit;
    }

    // Buat request baru (hanya kolom yang ada di skema: user_id, status)
    $db->prepare("INSERT INTO `password_reset_requests` (`user_id`, `status`) VALUES (:uid, 'pending')")
       ->execute(['uid' => $user['id']]);

    echo json_encode([
        'success'  => true,
        'approved' => false,
        'message'  => 'Permintaan reset password berhasil dikirim! Admin akan segera memverifikasi. Masukkan kembali username dan email Anda setelah mendapat konfirmasi dari admin.'
    ]);

} catch (Throwable $e) {
    error_log("forgot_password API error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Gagal memproses permintaan. Silakan coba lagi.']);
}
