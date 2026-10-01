<?php
/**
 * API - Do Reset Password (Alumni side)
 * Proses penggantian password setelah admin approve.
 */
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

$token       = trim($_POST['token'] ?? '');
$newPassword = $_POST['new_password'] ?? '';
$confirm     = $_POST['confirm_password'] ?? '';

if ($token === '' || $newPassword === '') {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
    exit;
}

if (strlen($newPassword) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password minimal 8 karakter.']);
    exit;
}

if ($newPassword !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Password dan konfirmasi tidak cocok.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';

try {
    $db = \Config\Database::getConnection();

    // Cari request yang approved dengan token ini
    $stmt = $db->prepare("SELECT `id`, `user_id` FROM `password_reset_requests` WHERE `token` = :token AND `status` = 'approved' LIMIT 1");
    $stmt->execute(['token' => $token]);
    $req = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$req) {
        echo json_encode(['success' => false, 'message' => 'Token tidak valid atau sudah digunakan.']);
        exit;
    }

    $db->beginTransaction();

    // Update password user
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    $db->prepare("UPDATE `users` SET `password` = :pwd WHERE `id` = :id")
       ->execute(['pwd' => $hashed, 'id' => $req['user_id']]);

    // Tandai request sebagai used
    $db->prepare("UPDATE `password_reset_requests` SET `status` = 'used', `resolved_at` = NOW() WHERE `id` = :id")
       ->execute(['id' => $req['id']]);

    $db->commit();

    echo json_encode(['success' => true, 'message' => 'Password berhasil diubah! Anda akan diarahkan ke halaman login.']);
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem.']);
}
