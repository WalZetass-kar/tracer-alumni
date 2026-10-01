<?php
/**
 * Admin API - Save Campus & Document Settings
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(dirname(__DIR__)) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

// 1. Verify admin role
if (empty($_SESSION['admin_logged_in']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Hanya administrator yang dapat mengubah pengaturan ini.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(dirname(__DIR__)) . '/config/Settings.php';

try {
    $keys = [
        'campus_name',
        'campus_short_name',
        'system_title',
        'system_sub_title',
        'campus_address',
        'campus_city',
        'campus_website',
        'campus_email',
        'campus_phone',
        'officer_name',
        'officer_position',
        'officer_nip'
    ];

    $updates = [];
    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $updates[$k] = trim($_POST[$k]);
        }
    }

    // Handle Logo Upload if provided
    if (!empty($_FILES['campus_logo_file']['name']) && $_FILES['campus_logo_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['campus_logo_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['png', 'jpg', 'jpeg', 'svg', 'webp'];

        if (!in_array($ext, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Format file logo tidak didukung. Gunakan PNG, JPG, SVG, atau WEBP.']);
            exit;
        }

        if ($file['size'] > 3 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Ukuran logo maksimal 3 MB.']);
            exit;
        }

        $assetsDir = dirname(dirname(__DIR__)) . '/assets';
        if (!is_dir($assetsDir)) {
            mkdir($assetsDir, 0755, true);
        }

        $fileName = 'logo_' . time() . '.' . $ext;
        $targetPath = $assetsDir . '/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $updates['campus_logo'] = 'assets/' . $fileName;
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengunggah logo ke server. Periksa izin direktori assets.']);
            exit;
        }
    }

    if (!empty($updates)) {
        SettingsManager::setMultiple($updates);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Pengaturan kampus dan dokumen berhasil disimpan!',
        'updated_logo' => $updates['campus_logo'] ?? null
    ]);
    exit;

} catch (\Throwable $e) {
    error_log("save_settings error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem saat menyimpan pengaturan: ' . $e->getMessage()]);
    exit;
}
