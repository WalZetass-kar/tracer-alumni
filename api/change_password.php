<?php
/**
 * API - Change Password Handler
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
$oldPass = trim($_POST['old_password'] ?? '');
$newPass = trim($_POST['new_password'] ?? '');
$confirmPass = trim($_POST['confirm_password'] ?? '');

if (empty($oldPass) || empty($newPass) || empty($confirmPass)) {
    echo json_encode(['success' => false, 'message' => 'Semua kolom password wajib diisi.']);
    exit;
}

if (strlen($newPass) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password baru minimal 8 karakter.']);
    exit;
}

if ($newPass !== $confirmPass) {
    echo json_encode(['success' => false, 'message' => 'Konfirmasi password baru tidak cocok.']);
    exit;
}

$userModel = new UserModel();
$result = $userModel->changePassword($userId, $oldPass, $newPass);

if ($result['success']) {
    writeSystemLog("Ganti Password", "User mengganti password akun", $userId);
}

echo json_encode($result);
exit;
