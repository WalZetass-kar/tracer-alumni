<?php
/**
 * Mobile API - Register
 * Endpoint khusus untuk registrasi via aplikasi Mobile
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

$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() === JSON_ERROR_NONE) {
    $_POST = array_merge($_POST, $input);
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$program  = trim($_POST['program'] ?? '');
$angkatan = (int)($_POST['angkatan'] ?? 0);
$tahun_lulus = (int)($_POST['tahun_lulus'] ?? 0);

if (empty($username) || empty($password) || empty($name) || empty($email) || empty($program) || $angkatan === 0 || $tahun_lulus === 0) {
    echo json_encode(['success' => false, 'message' => 'Semua kolom wajib diisi.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
    exit;
}

if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Password minimal 8 karakter, harus mengandung huruf besar, angka, dan simbol.']);
    exit;
}

try {
    $db = \Config\Database::getConnection();

    // Cek username / email
    $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = :username OR `email` = :email");
    $stmt->execute(['username' => $username, 'email' => $email]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Username atau Email sudah terdaftar.']);
        exit;
    }

    // Insert
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO `users` (`username`, `password`, `password_plain`, `name`, `email`, `program`, `angkatan`, `tahun_lulus`, `role`) 
            VALUES (:username, :password, :password_plain, :name, :email, :program, :angkatan, :tahun_lulus, 'alumni')";
    $stmt = $db->prepare($sql);
    $result = $stmt->execute([
        'username'       => $username,
        'password'       => $hashed,
        'password_plain' => $password,
        'name'           => $name,
        'email'          => $email,
        'program'        => $program,
        'angkatan'       => $angkatan,
        'tahun_lulus'    => $tahun_lulus,
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Registrasi berhasil. Silakan login.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mendaftar. Silakan coba lagi.']);
    }
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
