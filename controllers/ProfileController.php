<?php
namespace Controllers;

require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

use Models\UserModel;

class ProfileController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function updateProfile(int $userId, array $data): array {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');
        $tanggal_lahir = trim($data['tanggal_lahir'] ?? '');
        $linkedin = trim($data['linkedin'] ?? '');
        $website = trim($data['website'] ?? '');
        $tempat_lahir = trim($data['tempat_lahir'] ?? '');
        $instagram = trim($data['instagram'] ?? '');
        $facebook = trim($data['facebook'] ?? '');
        $asal_sekolah = trim($data['asal_sekolah'] ?? '');

        if (empty($name) || empty($email)) {
            return ['success' => false, 'message' => 'Nama lengkap dan email wajib diisi.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid.'];
        }

        // Check if email is already taken by another user
        try {
            $db = \Config\Database::getConnection();
            $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :email AND `id` != :id");
            $stmt->execute(['email' => $email, 'id' => $userId]);
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Email sudah digunakan oleh alumni lain.'];
            }
        } catch (\PDOException $e) {
            error_log("Update profile DB check error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem internal.'];
        }

        $success = $this->userModel->updateProfile($userId, $name, $email, $phone, $address, $tanggal_lahir, $linkedin, $website, $tempat_lahir, $instagram, $facebook, $asal_sekolah);
        if ($success) {
            // Update session values
            if (session_status() === PHP_SESSION_NONE) {
                require_once dirname(__DIR__) . '/config/session.php';
                \startAppSession();
            }
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;

            // Audit Log
            writeSystemLog("Update Profile", "User updated profile information", $userId);

            return ['success' => true, 'message' => 'Profil berhasil diperbarui.'];
        }

        return ['success' => false, 'message' => 'Gagal memperbarui profil. Silakan coba lagi.'];
    }

    public function uploadAvatar(int $userId, array $file): array {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Gagal mengunggah file. Error Code: ' . $file['error']];
        }

        // Validate File Size (Max 2MB)
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'Ukuran file maksimal adalah 2 MB.'];
        }

        // Validate File Extension (JPG, JPEG, PNG)
        $fileInfo = pathinfo($file['name']);
        $extension = strtolower($fileInfo['extension'] ?? '');
        $allowedExtensions = ['jpg', 'jpeg', 'png'];

        if (!in_array($extension, $allowedExtensions)) {
            return ['success' => false, 'message' => 'Format file tidak didukung. Hanya JPG, JPEG, dan PNG yang diperbolehkan.'];
        }

        // Double check MIME type using finfo for security
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($mimeType, $allowedMimes)) {
            return ['success' => false, 'message' => 'File bukan gambar valid (MIME Type mismatch).'];
        }

        // Deep check using getimagesize()
        $imageSize = @getimagesize($file['tmp_name']);
        if ($imageSize === false) {
            return ['success' => false, 'message' => 'File bukan gambar valid (getimagesize check failed).'];
        }

        // Target Upload directory
        $uploadDir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Retrieve current avatar for deletion
        $user = $this->userModel->getUserById($userId);
        $oldAvatar = $user['avatar'] ?? null;

        // Auto rename file
        $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $extension;
        $destPath = $uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            // New avatar URL/path (relative to project root)
            $avatarUrl = 'uploads/' . $newFileName;

            // Update database
            $this->userModel->updateAvatar($userId, $avatarUrl);

            // Jika ada avatar lama dan itu adalah file lokal (bukan URL eksternal)
            if ($oldAvatar && strpos($oldAvatar, 'uploads/') === 0) {
                $oldAvatarPath = dirname(__DIR__) . '/' . $oldAvatar;
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }

            writeSystemLog("Upload Avatar", "User uploaded a new avatar profile image", $userId);

            return [
                'success' => true, 
                'message' => 'Foto profil berhasil diunggah.',
                'avatar_url' => $avatarUrl
            ];
        }

        return ['success' => false, 'message' => 'Gagal menyimpan file di server.'];
    }
}
