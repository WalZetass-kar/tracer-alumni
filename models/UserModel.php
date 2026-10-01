<?php
namespace Models;

use Config\Database;
use PDO;

class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function authenticate(string $username, string $password): ?array {
        $sql = "SELECT * FROM `users` WHERE `username` = :username LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function register(string $username, string $password, string $name, string $email, string $program, int $angkatan = 0, int $tahun_lulus = 0, string $phone = '', string $tempat_lahir = '', string $tanggal_lahir = '', string $address = '', string $status_alumni = '', string $asal_sekolah = '', string $avatarUrl = ''): bool {
        $sql = "INSERT INTO `users` (`username`, `password`, `password_plain`, `name`, `email`, `phone`, `tempat_lahir`, `tanggal_lahir`, `address`, `program`, `angkatan`, `tahun_lulus`, `status_alumni`, `asal_sekolah`, `avatar`) 
                VALUES (:username, :password, :password_plain, :name, :email, :phone, :tempat_lahir, :tanggal_lahir, :address, :program, :angkatan, :tahun_lulus, :status_alumni, :asal_sekolah, :avatar)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'username'       => $username,
            'password'       => password_hash($password, PASSWORD_DEFAULT),
            'password_plain' => $password,
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone !== '' ? $phone : null,
            'tempat_lahir'   => $tempat_lahir !== '' ? $tempat_lahir : null,
            'tanggal_lahir'  => $tanggal_lahir !== '' ? $tanggal_lahir : null,
            'address'        => $address !== '' ? $address : null,
            'program'        => $program,
            'angkatan'       => $angkatan > 0 ? $angkatan : null,
            'tahun_lulus'    => $tahun_lulus > 0 ? $tahun_lulus : null,
            'status_alumni'  => $status_alumni !== '' ? $status_alumni : null,
            'asal_sekolah'   => $asal_sekolah !== '' ? $asal_sekolah : null,
            'avatar'         => $avatarUrl !== '' ? $avatarUrl : null,
        ]);
    }

    public function getUserById(int $id): ?array {
        $sql = "SELECT * FROM `users` WHERE `id` = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updateProfile(int $id, string $name, string $email, string $phone, string $address, string $tanggal_lahir, string $linkedin, string $website, string $tempat_lahir = '', string $instagram = '', string $facebook = '', string $asal_sekolah = ''): bool {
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
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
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
            'id' => $id
        ]);
    }

    public function updateAvatar(int $id, string $avatarUrl): bool {
        $sql = "UPDATE `users` SET `avatar` = :avatar WHERE `id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'avatar' => $avatarUrl,
            'id' => $id
        ]);
    }

    public function updateAlumniStatus(int $id, string $status): bool {
        $sql = "UPDATE `users` SET `status_alumni` = :status WHERE `id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }

    public function getAlumniCount(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM `users`");
        return (int) $stmt->fetchColumn();
    }

    public function changePassword(int $id, string $oldPassword, string $newPassword): array {
        $user = $this->getUserById($id);
        if (!$user) {
            return ['success' => false, 'message' => 'Pengguna tidak ditemukan.'];
        }

        if (!password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Password lama Anda salah.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE `users` SET `password` = :hash, `password_plain` = :plain WHERE `id` = :id");
        $success = $stmt->execute(['hash' => $newHash, 'plain' => $newPassword, 'id' => $id]);

        if ($success) {
            return ['success' => true, 'message' => 'Password berhasil diperbarui.'];
        }
        return ['success' => false, 'message' => 'Gagal mengubah password. Silakan coba lagi.'];
    }

    public function updateUserSettings(int $id, array $settings): bool {
        $sql = "UPDATE `users` SET 
                `recovery_email` = :recovery_email,
                `privacy_phone` = :privacy_phone,
                `privacy_email` = :privacy_email,
                `privacy_social` = :privacy_social,
                `notif_email_job` = :notif_email_job,
                `notif_email_forum` = :notif_email_forum,
                `notif_system_sound` = :notif_system_sound
                WHERE `id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'recovery_email'    => !empty($settings['recovery_email']) ? trim($settings['recovery_email']) : null,
            'privacy_phone'     => isset($settings['privacy_phone']) ? (int)$settings['privacy_phone'] : 1,
            'privacy_email'     => isset($settings['privacy_email']) ? (int)$settings['privacy_email'] : 1,
            'privacy_social'    => isset($settings['privacy_social']) ? (int)$settings['privacy_social'] : 1,
            'notif_email_job'   => isset($settings['notif_email_job']) ? (int)$settings['notif_email_job'] : 1,
            'notif_email_forum' => isset($settings['notif_email_forum']) ? (int)$settings['notif_email_forum'] : 1,
            'notif_system_sound'=> isset($settings['notif_system_sound']) ? (int)$settings['notif_system_sound'] : 1,
            'id'                => $id
        ]);
    }
}
