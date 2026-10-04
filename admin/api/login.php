<?php
/**
 * Admin Portal - Dedicated Login Authentication Handler
 * Strictly authenticates against `tbl_admin`
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__, 2) . '/config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

require_once dirname(__DIR__, 2) . '/config/Database.php';
require_once dirname(__DIR__, 2) . '/models/UserModel.php';
require_once dirname(__DIR__, 2) . '/controllers/AuthController.php';

use Controllers\AuthController;

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

try {
    $auth = new AuthController();
    $result = $auth->loginAdmin($username, $password);
} catch (\Throwable $e) {
    error_log("Admin Login API fatal error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Login admin gagal diproses karena kendala server.'
    ]);
    exit;
}

if (!empty($result['success'])) {
    $result['redirect'] = 'index.php';
}

echo json_encode($result);
exit;
