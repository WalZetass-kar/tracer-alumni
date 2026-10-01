<?php
/**
 * Admin API - Set Password for Alumni
 * Admin can reset password for any alumni account.
 */
require_once dirname(__DIR__, 2) . '/config/session.php';
startAppSession();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(__DIR__, 2) . '/config/Database.php';

try {
    $id       = (int) ($_POST['id'] ?? 0);
    $newPass  = trim($_POST['new_password'] ?? '');

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID alumni tidak valid.']);
        exit;
    }

    if (strlen($newPass) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        exit;
    }

    $db = \Config\Database::getConnection();

    // Verify it's an alumni account
    $stmt = $db->prepare("SELECT `id`, `name` FROM `users` WHERE `id` = :id AND `role` = 'alumni' LIMIT 1");
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Alumni tidak ditemukan.']);
        exit;
    }

    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
    $db->prepare("UPDATE `users` SET `password` = :pass WHERE `id` = :id")
       ->execute(['pass' => $hashed, 'id' => $id]);

    writeSystemLog("Set Password", "Admin set password for alumni: {$user['name']} (ID: $id)");

    echo json_encode(['success' => true, 'message' => "Password untuk {$user['name']} berhasil diubah."]);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
