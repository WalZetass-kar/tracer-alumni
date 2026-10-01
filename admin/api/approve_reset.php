<?php
/**
 * Admin API - Approve or Reject Password Reset Request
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

verifyCsrfOrDie();

require_once dirname(__DIR__, 2) . '/config/Database.php';

try {
    $db  = \Config\Database::getConnection();
    $id  = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (!$id || !in_array($action, ['approve', 'reject'])) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
        exit;
    }

    if ($action === 'approve') {
        $stmt = $db->prepare("UPDATE `password_reset_requests` SET `status` = 'approved', `approved_at` = NOW() WHERE `id` = :id AND `status` = 'pending'");
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Pengajuan tidak ditemukan atau sudah diproses.']);
            exit;
        }

        writeSystemLog("Approve Reset Password", "Admin menyetujui pengajuan reset password ID: $id");
        echo json_encode(['success' => true, 'message' => 'Pengajuan berhasil disetujui. Alumni sekarang bisa membuat password baru.']);

    } else {
        // reject = delete
        $stmt = $db->prepare("DELETE FROM `password_reset_requests` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);

        writeSystemLog("Reject Reset Password", "Admin menolak pengajuan reset password ID: $id");
        echo json_encode(['success' => true, 'message' => 'Pengajuan berhasil ditolak.']);
    }

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
}
