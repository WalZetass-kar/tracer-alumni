<?php
/**
 * Mobile API - Login
 * Endpoint khusus untuk integrasi eksternal (misal aplikasi Mobile)
 * Menerima form-data atau JSON payload.
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Gunakan method POST.']);
    exit;
}

require_once dirname(__DIR__, 2) . '/config/Database.php';

// Support both JSON payload and form-data
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() === JSON_ERROR_NONE) {
    $_POST = array_merge($_POST, $input);
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Username dan password wajib diisi.']);
    exit;
}

try {
    $db = \Config\Database::getConnection();
    
    $stmt = $db->prepare("SELECT * FROM `users` WHERE `username` = :username LIMIT 1");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Username atau password salah.']);
        exit;
    }

    if ($user['role'] !== 'alumni') {
        echo json_encode(['success' => false, 'message' => 'Hanya akun alumni yang diizinkan login dari aplikasi ini.']);
        exit;
    }

    // Remove sensitive data before sending
    unset($user['password']);

    echo json_encode([
        'success' => true,
        'message' => 'Login berhasil.',
        'data' => $user
    ]);

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
