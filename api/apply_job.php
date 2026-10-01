<?php
/**
 * API - Job Application Document Submission Handler
 */

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

// Auth check
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi kedaluwarsa. Silakan login kembali.']);
    exit;
}

// Method check
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

// CSRF check — only if token exists in session (skip if not initialized)
if (!empty($_SESSION['csrf_token'])) {
    $submittedToken = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Token keamanan tidak valid. Muat ulang halaman.']);
        exit;
    }
}

$jobId       = isset($_POST['job_id']) ? (int)$_POST['job_id'] : 0;
$coverLetter = isset($_POST['cover_letter']) ? trim($_POST['cover_letter']) : '';

if ($jobId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID Lowongan tidak valid.']);
    exit;
}

// File check
if (!isset($_FILES['cv_file']) || $_FILES['cv_file']['error'] !== UPLOAD_ERR_OK) {
    $errCode = $_FILES['cv_file']['error'] ?? -1;
    $errMessages = [
        UPLOAD_ERR_INI_SIZE   => 'File terlalu besar (melebihi batas server).',
        UPLOAD_ERR_FORM_SIZE  => 'File terlalu besar.',
        UPLOAD_ERR_PARTIAL    => 'File hanya terupload sebagian. Coba lagi.',
        UPLOAD_ERR_NO_FILE    => 'File CV / resume wajib diunggah.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara server tidak tersedia.',
        UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk server.',
        UPLOAD_ERR_EXTENSION  => 'Upload dibatasi oleh ekstensi PHP.',
    ];
    $msg = $errMessages[$errCode] ?? 'File CV / resume wajib diunggah.';
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

$db = \Config\Database::getConnection();

// Check if job exists
$stmtJob = $db->prepare("SELECT `id`, `title` FROM `jobs` WHERE `id` = :id LIMIT 1");
$stmtJob->execute(['id' => $jobId]);
$job = $stmtJob->fetch();
if (!$job) {
    echo json_encode(['success' => false, 'message' => 'Lowongan tidak ditemukan.']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Check if already applied
$stmtCheck = $db->prepare("SELECT COUNT(*) FROM `job_applications` WHERE `job_id` = :job_id AND `user_id` = :user_id");
$stmtCheck->execute(['job_id' => $jobId, 'user_id' => $userId]);
if ($stmtCheck->fetchColumn() > 0) {
    echo json_encode(['success' => false, 'message' => 'Anda sudah mengirimkan berkas lamaran untuk lowongan ini.']);
    exit;
}

// Validate file
$file          = $_FILES['cv_file'];
$allowedExts   = ['pdf', 'doc', 'docx', 'zip'];
$fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($fileExtension, $allowedExts)) {
    echo json_encode(['success' => false, 'message' => 'Format file tidak diizinkan. Gunakan PDF, DOC, DOCX, atau ZIP.']);
    exit;
}

if ($file['size'] > 10 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 10MB.']);
    exit;
}

// Ensure upload dir exists
$uploadDir = dirname(__DIR__) . '/uploads/applications/';
if (!is_dir($uploadDir)) {
    if (!@mkdir($uploadDir, 0755, true)) {
        echo json_encode(['success' => false, 'message' => 'Folder upload tidak dapat dibuat. Hubungi admin.']);
        exit;
    }
}

// Save file
$newFileName = 'cv_' . $userId . '_' . $jobId . '_' . time() . '.' . $fileExtension;
$destPath    = $uploadDir . $newFileName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['success' => false, 'message' => 'Gagal memindahkan file ke server. Pastikan folder uploads/applications/ dapat ditulis.']);
    exit;
}

$cvPath = 'uploads/applications/' . $newFileName;

// Save to database
try {
    $stmtInsert = $db->prepare(
        "INSERT INTO `job_applications` (`job_id`, `user_id`, `cover_letter`, `cv_file`, `status`, `applied_at`)
         VALUES (:job_id, :user_id, :cover_letter, :cv_file, 'Pending', NOW())"
    );
    $success = $stmtInsert->execute([
        'job_id'       => $jobId,
        'user_id'      => $userId,
        'cover_letter' => $coverLetter ?: null,
        'cv_file'      => $cvPath,
    ]);

    if ($success) {
        if (function_exists('writeSystemLog')) {
            writeSystemLog("Apply Job", "Alumni ID $userId applied for Job ID $jobId.", $jobId);
        }
        echo json_encode(['success' => true, 'message' => 'Berkas lamaran Anda berhasil dikirim! Tim HR akan segera meninjau lamaran Anda.']);
    } else {
        @unlink($destPath);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data lamaran ke database.']);
    }
} catch (\PDOException $e) {
    @unlink($destPath);
    // Tabel belum ada?
    if (strpos($e->getMessage(), "doesn't exist") !== false || strpos($e->getMessage(), "42S02") !== false) {
        echo json_encode(['success' => false, 'message' => 'Tabel lamaran belum tersedia. Minta admin untuk memperbarui database (jalankan SQL tabel job_applications).']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan database: ' . $e->getMessage()]);
    }
}
exit;
