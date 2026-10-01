<?php
/**
 * Mobile API - Profile (Get & Update)
 * Endpoint khusus untuk aplikasi Mobile
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once dirname(__DIR__, 2) . '/config/Database.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle JSON input for POST
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() === JSON_ERROR_NONE) {
    $_POST = array_merge($_POST, $input);
}

try {
    $db = \Config\Database::getConnection();

    // GET / Read Profile
    if ($method === 'GET') {
        $userId = (int)($_GET['user_id'] ?? 0);
        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'Parameter user_id diperlukan.']);
            exit;
        }

        $stmt = $db->prepare("SELECT * FROM `users` WHERE `id` = :id AND `role` = 'alumni' LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Pengguna tidak ditemukan.']);
            exit;
        }

        // Hide sensitive info
        unset($user['password']);

        echo json_encode(['success' => true, 'data' => $user]);
        exit;
    }

    // POST / Update Profile
    if ($method === 'POST') {
        $userId = (int)($_POST['user_id'] ?? 0);
        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'Parameter user_id diperlukan.']);
            exit;
        }

        // Cek user exists
        $stmt = $db->prepare("SELECT `id` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Pengguna tidak ditemukan.']);
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
        $linkedin = trim($_POST['linkedin'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
        $instagram = trim($_POST['instagram'] ?? '');
        $facebook = trim($_POST['facebook'] ?? '');
        $asal_sekolah = trim($_POST['asal_sekolah'] ?? '');

        if (empty($name) || empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Nama lengkap dan email wajib diisi.']);
            exit;
        }

        // Cek unique email
        $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :email AND `id` != :id");
        $stmt->execute(['email' => $email, 'id' => $userId]);
        if ($stmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Email sudah digunakan oleh alumni lain.']);
            exit;
        }

        $sql = "UPDATE `users` SET 
                `name` = :name, 
                `email` = :email, 
                `phone` = :phone, 
                `address` = :address, 
                `tanggal_lahir` = :tanggal_lahir, 
                `linkedin` = :linkedin, 
                `website` = :website,
                `tempat_lahir` = :tempat_lahir,
                `instagram` = :instagram,
                `facebook` = :facebook,
                `asal_sekolah` = :asal_sekolah
                WHERE `id` = :id";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'tanggal_lahir' => empty($tanggal_lahir) ? null : $tanggal_lahir,
            'linkedin' => $linkedin,
            'website' => $website,
            'tempat_lahir' => $tempat_lahir,
            'instagram' => $instagram,
            'facebook' => $facebook,
            'asal_sekolah' => $asal_sekolah,
            'id' => $userId
        ]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profil.']);
        }
        exit;
    }

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
