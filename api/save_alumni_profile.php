<?php
/**
 * API - Save Unified Alumni Profile (Biodata, Karir, Studi Lanjut)
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi Anda telah kedaluwarsa. Silakan login kembali.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/models/TracerModel.php';

$userId = (int) $_SESSION['user_id'];
$db = \Config\Database::getConnection();

try {
    // 1. Data Diri & Akademik
    $name          = trim($_POST['name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $tempat_lahir  = trim($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $asal_sekolah  = trim($_POST['asal_sekolah'] ?? '');
    $address       = trim($_POST['address'] ?? '');
    $nik           = trim($_POST['nik'] ?? '0');
    $ipk           = trim($_POST['ipk'] ?? '-');
    $linkedin      = trim($_POST['linkedin'] ?? '');
    $instagram     = trim($_POST['instagram'] ?? '');
    $facebook      = trim($_POST['facebook'] ?? '');
    $website       = trim($_POST['website'] ?? '');
    $program       = trim($_POST['program'] ?? '');
    $angkatan      = !empty($_POST['angkatan']) ? (int) $_POST['angkatan'] : null;
    $tahun_lulus   = !empty($_POST['tahun_lulus']) ? (int) $_POST['tahun_lulus'] : null;

    if (empty($name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Nama lengkap dan email wajib diisi.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
        exit;
    }

    // Cek duplikasi email pada user lain
    $stmtCheck = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :email AND `id` != :id");
    $stmtCheck->execute(['email' => $email, 'id' => $userId]);
    if ($stmtCheck->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email ini sudah digunakan oleh akun lain.']);
        exit;
    }

    // 2. Data Karir
    $careerStatus    = trim(strtolower($_POST['career_status'] ?? 'bekerja'));
    $perusahaan      = trim($_POST['perusahaan'] ?? '');
    $posisi          = trim($_POST['posisi'] ?? '');
    $alamatPekerjaan = trim($_POST['alamat_pekerjaan'] ?? '');
    $gaji            = trim($_POST['gaji'] ?? '');
    $mulaiKerja      = !empty($_POST['mulai_kerja']) ? trim($_POST['mulai_kerja']) : null;
    $masaTunggu      = trim($_POST['masa_tunggu'] ?? '- Bulan');
    $namaUsaha       = trim($_POST['nama_usaha'] ?? '');
    $bidangUsaha     = trim($_POST['bidang_usaha'] ?? '');
    $alamatUsaha     = trim($_POST['alamat_usaha'] ?? '');

    // 3. Data Studi Lanjut
    $studiLanjut       = trim(strtolower($_POST['studi_lanjut'] ?? 'tidak'));
    $universitas       = trim($_POST['universitas'] ?? '');
    $programStudi      = trim($_POST['program_studi'] ?? '');
    $jenjang           = trim($_POST['jenjang'] ?? '');
    $tahunMasukStudi   = trim($_POST['tahun_masuk_studi'] ?? '');
    $alasanTidakStudi  = trim($_POST['alasan_tidak_studi'] ?? '');

    // Tentukan label status alumni terpadu
    $statusAlumniLabel = 'Belum Mengisi';
    if ($careerStatus === 'bekerja' && $studiLanjut === 'ya') {
        $statusAlumniLabel = 'Bekerja & Kuliah';
    } elseif ($careerStatus === 'wirausaha' && $studiLanjut === 'ya') {
        $statusAlumniLabel = 'Wirausaha & Kuliah';
    } elseif ($careerStatus === 'bekerja') {
        $statusAlumniLabel = 'Bekerja';
    } elseif ($careerStatus === 'wirausaha') {
        $statusAlumniLabel = 'Wirausaha';
    } elseif ($studiLanjut === 'ya') {
        $statusAlumniLabel = 'Kuliah Lanjut';
    } elseif ($careerStatus === 'mencari_kerja') {
        $statusAlumniLabel = 'Mencari Kerja';
    } else {
        $statusAlumniLabel = 'Belum Bekerja';
    }

    $db->beginTransaction();

    // 4. Update tabel `users`
    $sqlUser = "UPDATE `users` SET 
                `name` = :name,
                `email` = :email,
                `phone` = :phone,
                `tempat_lahir` = :tempat_lahir,
                `tanggal_lahir` = :tanggal_lahir,
                `asal_sekolah` = :asal_sekolah,
                `address` = :address,
                `nik` = :nik,
                `ipk` = :ipk,
                `linkedin` = :linkedin,
                `instagram` = :instagram,
                `facebook` = :facebook,
                `website` = :website,
                `status_alumni` = :status_alumni";

    $userParams = [
        'name'          => $name,
        'email'         => $email,
        'phone'         => $phone ?: null,
        'tempat_lahir'  => $tempat_lahir ?: null,
        'tanggal_lahir' => $tanggal_lahir ?: null,
        'asal_sekolah'  => $asal_sekolah ?: null,
        'address'       => $address ?: null,
        'nik'           => $nik ?: '0',
        'ipk'           => $ipk ?: '-',
        'linkedin'      => $linkedin ?: null,
        'instagram'     => $instagram ?: null,
        'facebook'      => $facebook ?: null,
        'website'       => $website ?: null,
        'status_alumni' => $statusAlumniLabel,
        'id'            => $userId
    ];

    if (!empty($program)) {
        $sqlUser .= ", `program` = :program";
        $userParams['program'] = $program;
    }
    if (!empty($angkatan)) {
        $sqlUser .= ", `angkatan` = :angkatan";
        $userParams['angkatan'] = $angkatan;
    }
    if (!empty($tahun_lulus)) {
        $sqlUser .= ", `tahun_lulus` = :tahun_lulus";
        $userParams['tahun_lulus'] = $tahun_lulus;
    }

    $sqlUser .= " WHERE `id` = :id";
    $stmtUser = $db->prepare($sqlUser);
    $stmtUser->execute($userParams);

    // 5. Update/Insert tabel `tracer_study`
    $stmtTracerCheck = $db->prepare("SELECT id FROM `tracer_study` WHERE `user_id` = :user_id LIMIT 1");
    $stmtTracerCheck->execute(['user_id' => $userId]);
    $existingTracerId = $stmtTracerCheck->fetchColumn();

    $tracerParams = [
        'user_id'            => $userId,
        'status'             => $careerStatus,
        'perusahaan'         => ($careerStatus === 'bekerja') ? ($perusahaan ?: null) : null,
        'posisi'             => ($careerStatus === 'bekerja') ? ($posisi ?: null) : null,
        'alamat_pekerjaan'   => ($careerStatus === 'bekerja') ? ($alamatPekerjaan ?: null) : null,
        'gaji'               => ($careerStatus === 'bekerja') ? ($gaji ?: null) : null,
        'mulai_kerja'        => ($careerStatus === 'bekerja') ? ($mulaiKerja ?: null) : null,
        'masa_tunggu'        => $masaTunggu ?: '- Bulan',
        'nama_usaha'         => ($careerStatus === 'wirausaha') ? ($namaUsaha ?: null) : null,
        'bidang_usaha'       => ($careerStatus === 'wirausaha') ? ($bidangUsaha ?: null) : null,
        'alamat_usaha'       => ($careerStatus === 'wirausaha') ? ($alamatUsaha ?: null) : null,
        'studi_lanjut'       => $studiLanjut,
        'universitas'        => ($studiLanjut === 'ya') ? ($universitas ?: null) : null,
        'program_studi'      => ($studiLanjut === 'ya') ? ($programStudi ?: null) : null,
        'jenjang'            => ($studiLanjut === 'ya') ? ($jenjang ?: null) : null,
        'tahun_masuk_studi'  => ($studiLanjut === 'ya') ? ($tahunMasukStudi ?: null) : null,
        'alasan_tidak_studi' => ($studiLanjut === 'tidak') ? ($alasanTidakStudi ?: null) : null,
    ];

    if ($existingTracerId) {
        $sqlTracer = "UPDATE `tracer_study` SET 
                        `status` = :status,
                        `perusahaan` = :perusahaan,
                        `posisi` = :posisi,
                        `alamat_pekerjaan` = :alamat_pekerjaan,
                        `gaji` = :gaji,
                        `mulai_kerja` = :mulai_kerja,
                        `masa_tunggu` = :masa_tunggu,
                        `nama_usaha` = :nama_usaha,
                        `bidang_usaha` = :bidang_usaha,
                        `alamat_usaha` = :alamat_usaha,
                        `studi_lanjut` = :studi_lanjut,
                        `universitas` = :universitas,
                        `program_studi` = :program_studi,
                        `jenjang` = :jenjang,
                        `tahun_masuk_studi` = :tahun_masuk_studi,
                        `alasan_tidak_studi` = :alasan_tidak_studi,
                        `updated_at` = NOW()
                      WHERE `user_id` = :user_id";
    } else {
        $sqlTracer = "INSERT INTO `tracer_study` (
                        `user_id`, `status`, `perusahaan`, `posisi`, `alamat_pekerjaan`, `gaji`, `mulai_kerja`, `masa_tunggu`,
                        `nama_usaha`, `bidang_usaha`, `alamat_usaha`, `studi_lanjut`, `universitas`, `program_studi`,
                        `jenjang`, `tahun_masuk_studi`, `alasan_tidak_studi`, `updated_at`
                      ) VALUES (
                        :user_id, :status, :perusahaan, :posisi, :alamat_pekerjaan, :gaji, :mulai_kerja, :masa_tunggu,
                        :nama_usaha, :bidang_usaha, :alamat_usaha, :studi_lanjut, :universitas, :program_studi,
                        :jenjang, :tahun_masuk_studi, :alasan_tidak_studi, NOW()
                      )";
    }

    $stmtTracer = $db->prepare($sqlTracer);
    $stmtTracer->execute($tracerParams);

    $db->commit();

    // Perbarui session
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;

    // Catat ke log sistem
    writeSystemLog("Update Profil Alumni", "Alumni $name (ID: $userId) memperbarui profil lengkap, karir & studi lanjut.", $userId);

    echo json_encode([
        'success'      => true,
        'message'      => 'Profil alumni, informasi karir, dan status studi lanjut berhasil disimpan!',
        'status_label' => $statusAlumniLabel,
        'user_name'    => $name
    ]);
    exit;

} catch (\Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log("save_alumni_profile error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
    ]);
    exit;
}
