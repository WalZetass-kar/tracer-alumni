<?php
namespace Models;

require_once __DIR__ . '/UserModel.php';

use Config\Database;
use PDO;

class TracerModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getTracerByUserId(int $userId): ?array {
        $sql = "SELECT * FROM `tracer_study` WHERE `user_id` = :user_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $data = $stmt->fetch();
        return $data ?: null;
    }

    public function saveTracer(int $userId, string $status, array $data): bool {
        // First check if user already has an entry
        $existing = $this->getTracerByUserId($userId);

        $perusahaan = null;
        $posisi = null;
        $alamatPekerjaan = null;
        $gaji = null;
        $mulaiKerja = null;
        $universitas = null;
        $programStudi = null;
        $jenjang = null;
        $namaUsaha = null;
        $bidangUsaha = null;
        $alamatUsaha = null;

        if ($status === 'bekerja') {
            $perusahaan = $data['perusahaan'] ?? null;
            $posisi = $data['posisi'] ?? null;
            $alamatPekerjaan = $data['alamat_pekerjaan'] ?? null;
            $gaji = $data['gaji'] ?? null;
            $mulaiKerja = empty($data['mulai_kerja']) ? null : $data['mulai_kerja'];
        } elseif ($status === 'kuliah') {
            $universitas = $data['universitas'] ?? null;
            $programStudi = $data['program_studi'] ?? null;
            $jenjang = $data['jenjang'] ?? null;
        } elseif ($status === 'wirausaha') {
            $namaUsaha = $data['nama_usaha'] ?? null;
            $bidangUsaha = $data['bidang_usaha'] ?? null;
            $alamatUsaha = $data['alamat_usaha'] ?? null;
        }

        if ($existing) {
            $sql = "UPDATE `tracer_study` SET 
                    `status` = :status,
                    `perusahaan` = :perusahaan,
                    `posisi` = :posisi,
                    `alamat_pekerjaan` = :alamat_pekerjaan,
                    `gaji` = :gaji,
                    `mulai_kerja` = :mulai_kerja,
                    `universitas` = :universitas,
                    `program_studi` = :program_studi,
                    `jenjang` = :jenjang,
                    `nama_usaha` = :nama_usaha,
                    `bidang_usaha` = :bidang_usaha,
                    `alamat_usaha` = :alamat_usaha
                    WHERE `user_id` = :user_id";
        } else {
            $sql = "INSERT INTO `tracer_study` 
                    (`user_id`, `status`, `perusahaan`, `posisi`, `alamat_pekerjaan`, `gaji`, `mulai_kerja`, `universitas`, `program_studi`, `jenjang`, `nama_usaha`, `bidang_usaha`, `alamat_usaha`) 
                    VALUES 
                    (:user_id, :status, :perusahaan, :posisi, :alamat_pekerjaan, :gaji, :mulai_kerja, :universitas, :program_studi, :jenjang, :nama_usaha, :bidang_usaha, :alamat_usaha)";
        }

        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            'user_id' => $userId,
            'status' => $status,
            'perusahaan' => $perusahaan,
            'posisi' => $posisi,
            'alamat_pekerjaan' => $alamatPekerjaan,
            'gaji' => $gaji,
            'mulai_kerja' => $mulaiKerja,
            'universitas' => $universitas,
            'program_studi' => $programStudi,
            'jenjang' => $jenjang,
            'nama_usaha' => $namaUsaha,
            'bidang_usaha' => $bidangUsaha,
            'alamat_usaha' => $alamatUsaha
        ]);

        if ($result) {
            // Also sync the users.status_alumni field for consistency
            $statusLabel = '';
            if ($status === 'bekerja') {
                $statusLabel = 'Bekerja';
            } elseif ($status === 'kuliah') {
                $statusLabel = 'Kuliah Lanjut';
            } elseif ($status === 'wirausaha') {
                $statusLabel = 'Wirausaha';
            } elseif ($status === 'belum_bekerja') {
                $statusLabel = 'Belum Bekerja';
            }
            $userModel = new UserModel();
            $userModel->updateAlumniStatus($userId, $statusLabel);
        }

        return $result;
    }

    public function getCompletionPercentage(): int {
        $stmtUsers = $this->db->query("SELECT COUNT(*) FROM `users`");
        $totalUsers = (int) $stmtUsers->fetchColumn();

        if ($totalUsers === 0) {
            return 0;
        }

        $stmtTracer = $this->db->query("SELECT COUNT(*) FROM `tracer_study`");
        $totalTracer = (int) $stmtTracer->fetchColumn();

        return (int) round(($totalTracer / $totalUsers) * 100);
    }
}
