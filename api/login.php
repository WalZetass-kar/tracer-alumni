<?php
/**
 * API - Unified Login Authentication Handler (Alumni & Admin)
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/controllers/AuthController.php';

use Controllers\AuthController;

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$userType = $_POST['user_type'] ?? 'alumni';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

try {
    $auth = new AuthController();
    $result = $auth->login($username, $password, $userType);
} catch (Throwable $e) {
    error_log("Login API fatal error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Login gagal diproses. Periksa konfigurasi server atau database hosting.'
    ]);
    exit;
}

if ($result['success']) {
    $result['redirect'] = 'index.php';
}

echo json_encode($result);
exit;
