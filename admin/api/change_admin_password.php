<?php
/**
 * Admin API - Change Admin Password
 * Updates password for currently logged-in administrator in `tbl_admin`
 */

require_once dirname(__DIR__, 2) . '/config/session.php';
startAppSession();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(__DIR__, 2) . '/config/Database.php';

try {
    $adminId     = (int)($_SESSION['admin_id'] ?? 0);
    $oldPassword = trim($_POST['old_password'] ?? '');
    $newPassword = trim($_POST['new_password'] ?? '');

    if (!$adminId) {
        echo json_encode(['success' => false, 'message' => 'Sesi admin tidak valid.']);
        exit;
    }

    if (empty($oldPassword) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'Password lama dan password baru wajib diisi.']);
        exit;
    }

    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter.']);
        exit;
    }

    $db = \Config\Database::getConnection();

    $stmt = $db->prepare("SELECT * FROM `tbl_admin` WHERE `id` = :id LIMIT 1");
    $stmt->execute(['id' => $adminId]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($oldPassword, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password lama salah.']);
        exit;
    }

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmtUpdate = $db->prepare("UPDATE `tbl_admin` SET `password` = :hash WHERE `id` = :id");
    $stmtUpdate->execute(['hash' => $newHash, 'id' => $adminId]);

    writeSystemLog("Admin Password Changed", "Administrator ID: $adminId successfully updated password.");

    echo json_encode(['success' => true, 'message' => 'Password administrator berhasil diperbarui.']);

} catch (\Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
