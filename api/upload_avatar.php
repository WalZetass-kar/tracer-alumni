<?php
/**
 * API - Avatar Photo Upload Handler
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

if (!isset($_FILES['avatar'])) {
    echo json_encode(['success' => false, 'message' => 'File gambar tidak ditemukan.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/controllers/ProfileController.php';

use Controllers\ProfileController;

$userId = $_SESSION['user_id'];
$profile = new ProfileController();
$result = $profile->uploadAvatar($userId, $_FILES['avatar']);

echo json_encode($result);
exit;
