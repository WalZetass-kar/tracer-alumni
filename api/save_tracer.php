<?php
/**
 * API - Tracer Study Data Handler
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
require_once dirname(__DIR__) . '/models/TracerModel.php';
require_once dirname(__DIR__) . '/controllers/TracerController.php';

use Controllers\TracerController;

$userId = $_SESSION['user_id'];
$status = $_POST['status'] ?? $_POST['tracer-status'] ?? '';

$tracer = new TracerController();
$result = $tracer->saveTracer($userId, $status, $_POST);

if ($result['success']) {
    writeSystemLog("Fill Tracer Study", "User updated tracer study information to status: $status", $userId);
}

echo json_encode($result);
exit;
