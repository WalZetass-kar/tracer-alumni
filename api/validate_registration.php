<?php
/**
 * API - Registration Field Real-time Validator
 */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';

$type  = $_REQUEST['type']  ?? '';
$value = trim($_REQUEST['value'] ?? '');

if (empty($type) || empty($value)) {
    echo json_encode(['success' => false, 'message' => 'Tipe dan nilai validasi wajib disertakan.']);
    exit;
}

if ($type !== 'username' && $type !== 'email') {
    echo json_encode(['success' => false, 'message' => 'Tipe validasi tidak dikenal.']);
    exit;
}

try {
    $db = \Config\Database::getConnection();
    
    if ($type === 'username') {
        $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = :value");
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :value");
    }
    
    $stmt->execute(['value' => $value]);
    $count = (int)$stmt->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'available' => ($count === 0)
    ]);
} catch (\PDOException $e) {
    error_log("Validation API database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem internal.']);
}
exit;
