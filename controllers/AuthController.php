<?php
namespace Controllers;

require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

use Models\UserModel;
use PDO;

class AuthController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login(string $username, string $password, string $portalType = 'alumni'): array {
        $portalType = strtolower(trim($portalType));
        if ($portalType === 'admin') {
            return $this->loginAdmin($username, $password);
        }
        return $this->loginAlumni($username, $password);
    }

    /**
     * Otentikasi Khusus Alumni (Tabel `users`)
     */
    public function loginAlumni(string $username, string $password): array {
        $username = trim($username);
        $password = trim($password);

        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username dan password alumni wajib diisi.'];
        }

        try {
            $db = \Config\Database::getConnection();

            // 1. Cek apakah username ini terdaftar di tabel admin (cegah admin login di portal alumni)
            $stmtAdminCheck = $db->prepare("SELECT 1 FROM `tbl_admin` WHERE `username` = :u LIMIT 1");
            $stmtAdminCheck->execute(['u' => $username]);
            if ($stmtAdminCheck->fetchColumn()) {
                writeSystemLog("Login Refused", "Admin attempted login via alumni portal: $username");
                return [
                    'success' => false,
                    'message' => 'Akun Administrator tidak diizinkan masuk melalui portal alumni. Silakan gunakan halaman login admin.'
                ];
            }

            // 2. Fetch alumni dari tabel `users`
            $stmt = $db->prepare("SELECT * FROM `users` WHERE `username` = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if (!$user) {
                writeSystemLog("Login Failed", "Alumni username not found: $username");
                return ['success' => false, 'message' => 'Username atau password alumni salah.'];
            }

            // 3. Cek penguncian akun (Brute-force protection)
            if ($user['locked_until'] !== null) {
                $lockedTime = strtotime($user['locked_until']);
                $now = time();

                if ($lockedTime > $now) {
                    $remaining = ceil(($lockedTime - $now) / 60);
                    writeSystemLog("Login Refused", "Attempted login to locked alumni account: " . $user['username']);
                    return [
                        'success' => false,
                        'message' => "Akun Anda dikunci sementara karena 5 kali percobaan gagal. Coba lagi dalam $remaining menit."
                    ];
                } else {
                    $resetStmt = $db->prepare("UPDATE `users` SET `login_attempts` = 0, `locked_until` = NULL WHERE `id` = :id");
                    $resetStmt->execute(['id' => $user['id']]);
                    $user['login_attempts'] = 0;
                    $user['locked_until'] = null;
                }
            }

            // 4. Verifikasi kata sandi
            if (password_verify($password, $user['password'])) {
                // Reset attempt counter
                $resetStmt = $db->prepare("UPDATE `users` SET `login_attempts` = 0, `locked_until` = NULL WHERE `id` = :id");
                $resetStmt->execute(['id' => $user['id']]);

                if (session_status() === PHP_SESSION_NONE) {
                    require_once dirname(__DIR__) . '/config/session.php';
                    \startAppSession();
                }

                if (!headers_sent()) {
                    @session_regenerate_id(true);
                }

                // ISOLASI SESI: Bersihkan sisa sesi admin agar tidak bocor
                unset($_SESSION['admin_logged_in'], $_SESSION['admin_username'], $_SESSION['admin_name'], $_SESSION['admin_id']);

                // Pasang sesi alumni resmi
                $_SESSION['role']     = 'alumni';
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['name']     = $user['name'];
                $_SESSION['email']    = $user['email'];

                writeSystemLog("Login Success", "Alumni successfully logged in: " . $user['username'], $user['id']);

                return [
                    'success'  => true,
                    'message'  => 'Login alumni berhasil. Selamat datang!',
                    'redirect' => 'index.php'
                ];
            } else {
                $attempts = (int)$user['login_attempts'] + 1;
                $lockedUntil = null;
                $message = 'Username atau password alumni salah.';

                if ($attempts >= 5) {
                    $lockedUntil = date('Y-m-d H:i:s', time() + 600);
                    $message = 'Akun alumni Anda dikunci selama 10 menit karena 5 kali gagal login.';
                    writeSystemLog("Account Locked", "Alumni account locked: " . $user['username'], $user['id']);
                } else {
                    $remainingAttempts = 5 - $attempts;
                    $message .= " Sisa percobaan: $remainingAttempts kali.";
                }

                $updateStmt = $db->prepare("UPDATE `users` SET `login_attempts` = :attempts, `locked_until` = :locked_until WHERE `id` = :id");
                $updateStmt->execute([
                    'attempts'     => $attempts,
                    'locked_until' => $lockedUntil,
                    'id'           => $user['id']
                ]);

                writeSystemLog("Login Failed", "Incorrect password for alumni: " . $user['username'], $user['id']);
                return ['success' => false, 'message' => $message];
            }
        } catch (\PDOException $e) {
            error_log("Alumni login system error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem internal. Silakan coba lagi.'];
        }
    }

    /**
     * Otentikasi Khusus Administrator (Tabel `tbl_admin`)
     */
    public function loginAdmin(string $username, string $password): array {
        $username = trim($username);
        $password = trim($password);

        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username dan password admin wajib diisi.'];
        }

        try {
            $db = \Config\Database::getConnection();

            // 1. Cek apakah ini akun alumni (cegah alumni login di panel admin)
            $stmtUserCheck = $db->prepare("SELECT 1 FROM `users` WHERE `username` = :u LIMIT 1");
            $stmtUserCheck->execute(['u' => $username]);
            if ($stmtUserCheck->fetchColumn()) {
                writeSystemLog("Login Refused", "Alumni attempted login via admin panel: $username");
                return [
                    'success' => false,
                    'message' => 'Akses ditolak. Akun alumni tidak memiliki izin masuk ke panel administrator.'
                ];
            }

            // 2. Fetch admin dari tabel `tbl_admin`
            $stmt = $db->prepare("SELECT * FROM `tbl_admin` WHERE `username` = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $admin = $stmt->fetch();

            if (!$admin) {
                writeSystemLog("Admin Login Failed", "Admin username not found: $username");
                return ['success' => false, 'message' => 'Username atau password admin salah.'];
            }

            // 3. Cek penguncian akun admin
            if (!empty($admin['locked_until'])) {
                $lockedTime = strtotime($admin['locked_until']);
                $now = time();

                if ($lockedTime > $now) {
                    $remaining = ceil(($lockedTime - $now) / 60);
                    writeSystemLog("Admin Login Refused", "Attempted login to locked admin account: " . $admin['username']);
                    return [
                        'success' => false,
                        'message' => "Akun admin dikunci sementara karena 5 kali percobaan gagal. Coba lagi dalam $remaining menit."
                    ];
                } else {
                    $resetStmt = $db->prepare("UPDATE `tbl_admin` SET `login_attempts` = 0, `locked_until` = NULL WHERE `id` = :id");
                    $resetStmt->execute(['id' => $admin['id']]);
                    $admin['login_attempts'] = 0;
                    $admin['locked_until'] = null;
                }
            }

            // 4. Verifikasi kata sandi admin
            if (password_verify($password, $admin['password'])) {
                $resetStmt = $db->prepare("UPDATE `tbl_admin` SET `login_attempts` = 0, `locked_until` = NULL WHERE `id` = :id");
                $resetStmt->execute(['id' => $admin['id']]);

                if (session_status() === PHP_SESSION_NONE) {
                    require_once dirname(__DIR__) . '/config/session.php';
                    \startAppSession();
                }

                if (!headers_sent()) {
                    @session_regenerate_id(true);
                }

                // ISOLASI SESI: Bersihkan seluruh variabel sesi alumni
                unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['name'], $_SESSION['email']);

                // Pasang sesi admin resmi
                $_SESSION['role']             = 'admin';
                $_SESSION['admin_logged_in']  = true;
                $_SESSION['admin_id']         = $admin['id'];
                $_SESSION['admin_username']   = $admin['username'];
                $_SESSION['admin_name']       = $admin['name'] ?? 'Administrator';

                writeSystemLog("Admin Login Success", "Admin successfully logged in: " . $admin['username'], $admin['id']);

                return [
                    'success'  => true,
                    'message'  => 'Login administrator berhasil. Mengalihkan ke panel...',
                    'redirect' => 'index.php'
                ];
            } else {
                $attempts = (int)($admin['login_attempts'] ?? 0) + 1;
                $lockedUntil = null;
                $message = 'Username atau password admin salah.';

                if ($attempts >= 5) {
                    $lockedUntil = date('Y-m-d H:i:s', time() + 600);
                    $message = 'Akun admin dikunci selama 10 menit karena 5 kali gagal login.';
                    writeSystemLog("Admin Account Locked", "Admin account locked: " . $admin['username'], $admin['id']);
                } else {
                    $remainingAttempts = 5 - $attempts;
                    $message .= " Sisa percobaan: $remainingAttempts kali.";
                }

                $updateStmt = $db->prepare("UPDATE `tbl_admin` SET `login_attempts` = :attempts, `locked_until` = :locked_until WHERE `id` = :id");
                $updateStmt->execute([
                    'attempts'     => $attempts,
                    'locked_until' => $lockedUntil,
                    'id'           => $admin['id']
                ]);

                writeSystemLog("Admin Login Failed", "Incorrect password for admin: " . $admin['username'], $admin['id']);
                return ['success' => false, 'message' => $message];
            }
        } catch (\PDOException $e) {
            error_log("Admin login system error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem internal. Silakan coba lagi.'];
        }
    }

    public function register(string $username, string $password, string $name, string $email, string $program, int $angkatan = 0, int $tahun_lulus = 0, string $phone = '', string $tempat_lahir = '', string $tanggal_lahir = '', string $address = '', string $status_alumni = '', string $asal_sekolah = '', string $avatarUrl = '', array $statusDetail = []): array {
        $username = trim($username);
        $password = trim($password);
        $name = trim($name);
        $email = trim($email);
        $program = trim($program);
        $status_alumni = trim($status_alumni);
        $asal_sekolah = trim($asal_sekolah);

        if (empty($username) || empty($password) || empty($name) || empty($email) || empty($program) || $angkatan === 0 || $tahun_lulus === 0) {
            return ['success' => false, 'message' => 'Semua kolom pendaftaran wajib diisi, termasuk angkatan dan tahun lulus.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid.'];
        }

        // Menerapkan Password Policy: Min 8 chars, 1 uppercase, 1 number, 1 special character
        if (strlen($password) < 8 || 
            !preg_match('/[A-Z]/', $password) || 
            !preg_match('/[0-9]/', $password) || 
            !preg_match('/[^a-zA-Z0-9]/', $password)) {
            return [
                'success' => false, 
                'message' => 'Password minimal 8 karakter, harus mengandung huruf besar, angka, dan simbol/karakter khusus.'
            ];
        }

        // Check unique username/email in database
        try {
            $db = \Config\Database::getConnection();
            $stmt = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = :username OR `email` = :email");
            $stmt->execute(['username' => $username, 'email' => $email]);
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Username atau Email sudah terdaftar.'];
            }
        } catch (\PDOException $e) {
            error_log("Registration check database error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem internal.'];
        }

        $result = $this->userModel->register($username, $password, $name, $email, $program, $angkatan, $tahun_lulus, $phone, $tempat_lahir, $tanggal_lahir, $address, $status_alumni, $asal_sekolah, $avatarUrl);
        if ($result) {
            // Get last insert ID for logging
            $newUserId = (int)$db->lastInsertId();

            // If status_alumni was set during registration, create initial tracer_study record
            if (!empty($status_alumni)) {
                $statusKey = 'bekerja';
                if ($status_alumni === 'Kuliah Lanjut') $statusKey = 'kuliah';
                elseif ($status_alumni === 'Wirausaha') $statusKey = 'wirausaha';
                elseif ($status_alumni === 'Belum Bekerja') $statusKey = 'belum_bekerja';

                // Build tracer detail from registration detail fields
                $tracerData = [];
                if ($statusKey === 'bekerja') {
                    $tracerData['perusahaan']      = $statusDetail['nama_perusahaan']  ?? '';
                    $tracerData['posisi']           = $statusDetail['posisi_pekerjaan'] ?? '';
                    $tracerData['alamat_pekerjaan'] = $statusDetail['alamat_pekerjaan'] ?? '';
                } elseif ($statusKey === 'kuliah') {
                    $tracerData['universitas']   = $statusDetail['nama_universitas'] ?? '';
                    $tracerData['program_studi'] = $statusDetail['prodi_kuliah']     ?? '';
                    $tracerData['jenjang']       = $statusDetail['jenjang_kuliah']   ?? '';
                } elseif ($statusKey === 'wirausaha') {
                    $tracerData['nama_usaha']   = $statusDetail['nama_usaha']   ?? '';
                    $tracerData['bidang_usaha'] = $statusDetail['bidang_usaha'] ?? '';
                    $tracerData['alamat_usaha'] = $statusDetail['alamat_usaha'] ?? '';
                }

                $tracerModel = new \Models\TracerModel();
                $tracerModel->saveTracer($newUserId, $statusKey, $tracerData);
            }

            if (function_exists('writeSystemLog')) {
                writeSystemLog("User Registered", "New alumni account created for: $username", $newUserId);
            }

            // Instantly start session and login the user
            if (session_status() === PHP_SESSION_NONE) {
                require_once dirname(__DIR__) . '/config/session.php';
                \startAppSession();
            }
            session_regenerate_id(true);
            $_SESSION['role'] = 'alumni';
            $_SESSION['user_id'] = $newUserId;
            $_SESSION['username'] = $username;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;

            return ['success' => true, 'message' => 'Pendaftaran berhasil.', 'redirect' => 'index.php'];
        }

        return ['success' => false, 'message' => 'Gagal mendaftar. Silakan coba lagi.'];
    }

    public static function checkSessionOrRedirect(): void {
        if (session_status() === PHP_SESSION_NONE) {
            require_once dirname(__DIR__) . '/config/session.php';
            \startAppSession();
        }
        // If logged in as admin, redirect to admin dashboard
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && ($_SESSION['role'] ?? '') === 'admin') {
            header("Location: admin/index.php");
            exit;
        }
        // Enforce user role validation as 'alumni'
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'alumni') {
            writeSystemLog("Unauthorized Access", "Alumni redirect triggered");
            header("Location: home.php");
            exit;
        }
    }

    public static function isLoggedIn(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            require_once dirname(__DIR__) . '/config/session.php';
            \startAppSession();
        }
        return isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'alumni';
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            require_once dirname(__DIR__) . '/config/session.php';
            \startAppSession();
        }
        
        writeSystemLog("Logout", "User logged out");

        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}
