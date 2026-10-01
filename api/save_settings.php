<?php
/**
 * API - Save Privacy, Notification, and Recovery Settings
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi kedaluwarsa. Silakan login kembali.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

use Models\UserModel;

$userId = $_SESSION['user_id'];
$userModel = new UserModel();

$data = [
    'recovery_email'    => trim($_POST['recovery_email'] ?? ''),
    'privacy_phone'     => isset($_POST['privacy_phone']) ? 1 : 0,
    'privacy_email'     => isset($_POST['privacy_email']) ? 1 : 0,
    'privacy_social'    => isset($_POST['privacy_social']) ? 1 : 0,
    'notif_email_job'   => isset($_POST['notif_email_job']) ? 1 : 0,
    'notif_email_forum' => isset($_POST['notif_email_forum']) ? 1 : 0,
    'notif_system_sound'=> isset($_POST['notif_system_sound']) ? 1 : 0,
];

if (!empty($data['recovery_email']) && !filter_var($data['recovery_email'], FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format email pemulihan tidak valid.']);
    exit;
}

$success = $userModel->updateUserSettings($userId, $data);

if ($success) {
    writeSystemLog("Update Pengaturan", "User memperbarui pengaturan privasi & notifikasi", $userId);
    echo json_encode(['success' => true, 'message' => 'Pengaturan privasi & notifikasi berhasil disimpan.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pengaturan. Silakan coba lagi.']);
}
exit;
