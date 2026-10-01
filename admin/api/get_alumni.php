<?php
/**
 * Admin API - Get Alumni Detail
 */

require_once dirname(__DIR__, 2) . '/config/session.php';
startAppSession();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized: Admin role required']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__, 2) . '/config/Database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$db = \Config\Database::getConnection();
$stmt = $db->prepare("SELECT u.*, 
       t.status AS tracer_status, 
       t.perusahaan, 
       t.posisi, 
       t.gaji, 
       t.mulai_kerja, 
       t.universitas, 
       t.program_studi AS tracer_prodi, 
       t.jenjang, 
       t.nama_usaha, 
       t.bidang_usaha, 
       t.updated_at AS tracer_updated_at 
FROM `users` u 
LEFT JOIN `tracer_study` t ON u.id = t.user_id 
WHERE u.`id` = :id 
LIMIT 1");
$stmt->execute(['id' => $id]);
$alumni = $stmt->fetch();

if ($alumni) {
    echo json_encode(['success' => true, 'data' => $alumni]);
} else {
    echo json_encode(['success' => false, 'message' => 'Alumni not found']);
}
exit;
