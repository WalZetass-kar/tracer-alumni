<?php
/**
 * API - Registration Handler
 */

// Buffer semua output agar PHP notice/warning tidak merusak JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/models/TracerModel.php';
require_once dirname(__DIR__) . '/controllers/AuthController.php';

use Controllers\AuthController;

try {
    $username      = $_POST['username']       ?? '';
    $password      = $_POST['password']       ?? '';
    $name          = $_POST['name']           ?? '';
    $email         = $_POST['email']          ?? '';
    $phone         = trim($_POST['phone']     ?? '');
    $tempat_lahir  = trim($_POST['tempat_lahir']  ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $address       = trim($_POST['address']       ?? '');
    $program       = $_POST['program']        ?? '';
    $angkatan      = (int)($_POST['angkatan']      ?? 0);
    $tahun_lulus   = (int)($_POST['tahun_lulus']   ?? 0);
    $status_alumni = trim($_POST['status_alumni'] ?? '');
    $asal_sekolah  = trim($_POST['asal_sekolah']  ?? '');

    // Detail kondisional sesuai status
    $statusDetail = [
        'nama_perusahaan'  => trim($_POST['nama_perusahaan']  ?? ''),
        'posisi_pekerjaan' => trim($_POST['posisi_pekerjaan'] ?? ''),
        'alamat_pekerjaan' => trim($_POST['alamat_pekerjaan'] ?? ''),
        'nama_universitas' => trim($_POST['nama_universitas'] ?? ''),
        'prodi_kuliah'     => trim($_POST['prodi_kuliah']     ?? ''),
        'jenjang_kuliah'   => trim($_POST['jenjang_kuliah']   ?? ''),
        'nama_usaha'       => trim($_POST['nama_usaha']       ?? ''),
        'bidang_usaha'     => trim($_POST['bidang_usaha']     ?? ''),
        'alamat_usaha'     => trim($_POST['alamat_usaha']     ?? ''),
    ];

    // Handle avatar file upload if provided
    $avatarUrl = '';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['avatar'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (in_array($file['type'], $allowedTypes) && $file['size'] <= 5 * 1024 * 1024) {
            $uploadDir = dirname(__DIR__) . '/uploads/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'avatar_reg_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $avatarUrl = 'uploads/' . $fileName;
            }
        }
    }

    $auth = new AuthController();
    $result = $auth->register($username, $password, $name, $email, $program, $angkatan, $tahun_lulus, $phone, $tempat_lahir, $tanggal_lahir, $address, $status_alumni, $asal_sekolah, $avatarUrl, $statusDetail);

    ob_end_clean(); // Buang semua PHP notice/warning agar JSON bersih
    echo json_encode($result);

} catch (\Throwable $e) {
    error_log("Register API error: " . $e->getMessage());
    ob_end_clean(); // Buang output sebelum error JSON
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
exit;
