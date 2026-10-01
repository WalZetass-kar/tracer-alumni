<?php
/**
 * Admin API - Reset Alumni Password
 */
require_once dirname(__DIR__, 2) . '/config/session.php';
startAppSession();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

require_once dirname(__DIR__, 2) . '/config/Database.php';

try {
    $db = \Config\Database::getConnection();

    $id = $_POST['id'] ?? null;
    $newPassword = $_POST['new_password'] ?? '';

    if (!$id || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
        exit;
    }

    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $db->prepare("UPDATE `users` SET `password` = :password WHERE `id` = :id");
    $result = $stmt->execute([
        'password' => $hashedPassword,
        'id' => $id
    ]);

    if ($result) {
        // Log action
        require_once '../check_auth.php'; // For writeSystemLog
        writeSystemLog("Reset Password", "Admin mem-reset password alumni ID: $id", $id);
        
        echo json_encode(['success' => true, 'message' => 'Password berhasil direset.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mereset password.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
}
