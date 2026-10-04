<?php
namespace Config;

use PDO;
use PDOException;

// Load DB credentials if available (environment config simulation)
if (file_exists(__DIR__ . '/db_credentials.php')) {
    require_once __DIR__ . '/db_credentials.php';
}

class Database {
    public static bool $maintenance_mode = false; // Set to true to activate maintenance page
    private static ?PDO $conn = null;
    private static string $host = 'localhost';
    private static string $user = 'root';
    private static string $pass = '';
    private static string $dbname = 'alumni_db';


    public static function getConnection(): PDO {
        if (self::$conn === null) {
            try {
                // Initialize session if not active
                if (session_status() === PHP_SESSION_NONE) {
                    require_once __DIR__ . '/session.php';
                    \startAppSession();
                }

                // Dynamically load config values if constants are defined
                if (defined('DB_HOST')) self::$host = DB_HOST;
                if (defined('DB_USER')) self::$user = DB_USER;
                if (defined('DB_PASS')) self::$pass = DB_PASS;
                if (defined('DB_NAME')) self::$dbname = DB_NAME;

                // 1. Connect directly to the database using configured credentials
                try {
                    self::$conn = new PDO("mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4", self::$user, self::$pass);
                } catch (\PDOException $connEx) {
                    // Check if running on local Windows development machine (XAMPP) where hosting credentials don't exist locally
                    $isWindowsLocal = (PHP_OS_FAMILY === 'Windows' || DIRECTORY_SEPARATOR === '\\' || strpos(__DIR__, 'xampp') !== false);
                    if ($isWindowsLocal && (self::$user !== 'root' || self::$pass !== '')) {
                        // Fallback to local default XAMPP root credentials
                        self::$host = 'localhost';
                        self::$user = 'root';
                        self::$pass = '';
                        self::$dbname = 'alumni_db';

                        // Ensure database exists on local development machine
                        try {
                            $localInit = new PDO("mysql:host=" . self::$host, self::$user, self::$pass);
                            $localInit->exec("CREATE DATABASE IF NOT EXISTS `" . self::$dbname . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                            $localInit = null;
                        } catch (\Throwable $t) {}

                        self::$conn = new PDO("mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4", self::$user, self::$pass);
                    } else {
                        // On production hosting (Linux/cPanel), throw the actual connection error
                        throw $connEx;
                    }
                }
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Set MySQL session timezone to Asia/Jakarta (+07:00)
                self::$conn->exec("SET time_zone = '+07:00'");

                // 2. Auto-provision tables and seed data if tables do not exist
                self::provisionDatabase();
                self::ensureAdminTable();
                self::ensureQuestionnaireTable();
                self::ensureTracerKuesionerTable();
                self::ensureDynamicQuestionnaireTables();
                self::ensureForumTables();
                self::ensureNotificationTable();
                self::ensurePasswordResetRequestsTable();
                self::ensureJobApplicationsTable();
                self::ensureTracerStudyColumns();
                self::ensureSettingsTable();

            } catch (PDOException $e) {
                // Log detailed error and show generic message to user
                error_log("Database connection error: " . $e->getMessage());
                self::failConnection($e->getMessage());
            }
        }
        return self::$conn;
    }

    private static function failConnection(string $debugMsg = ''): void {
        if (self::isApiRequest()) {
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode([
                'success' => false,
                'message' => 'Koneksi database bermasalah. Periksa konfigurasi database hosting.',
                'error'   => $debugMsg
            ]);
            exit;
        }

        http_response_code(500);
        $escapedMsg = htmlspecialchars($debugMsg, ENT_QUOTES, 'UTF-8');
        echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><title>Koneksi Database Bermasalah</title>";
        echo "<style>body{font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#1e293b;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;padding:16px;}";
        echo ".box{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:32px;max-width:520px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,0.06);}";
        echo "h2{color:#0f2460;font-size:18px;margin:0 0 10px;}p{font-size:13.5px;color:#64748b;line-height:1.5;margin:0 0 16px;}";
        echo ".err{font-family:monospace;font-size:11.5px;background:#fef2f2;color:#991b1b;border:1px solid #fee2e2;padding:10px 12px;border-radius:6px;word-break:break-all;margin-top:12px;text-align:left;}";
        echo "</style></head><body><div class='box'>";
        echo "<svg width='44' height='44' viewBox='0 0 24 24' fill='none' stroke='#dc2626' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' style='margin-bottom:12px;'><path d='M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z'></path><line x1='12' y1='9' x2='12' y2='13'></line><line x1='12' y1='17' x2='12.01' y2='17'></line></svg>";
        echo "<h2>Koneksi Database Bermasalah</h2>";
        echo "<p>Sistem tidak dapat terhubung ke database server MySQL. Pastikan database <code>komput27_tracer-alumni</code>, user <code>komput27_admalumni</code>, dan password pada cPanel sudah terhubung dengan hak akses penuh (All Privileges).</p>";
        echo "<div class='err'><strong>Detail Kesalahan:</strong><br>{$escapedMsg}</div>";
        echo "</div></body></html>";
        exit;
    }

    private static function isApiRequest(): bool {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';

        return strpos($script, '/api/') !== false || stripos($accept, 'application/json') !== false;
    }

    private static function provisionDatabase(): void {
        $db = self::$conn;

        // Check if users table exists by doing a simple query
        $tableExists = false;
        try {
            $db->query("SELECT 1 FROM `users` LIMIT 1");
            $tableExists = true;
        } catch (PDOException $e) {
            // Table doesn't exist, we will run the schema
        }

        if (!$tableExists) {
            // Load and execute schema.sql
            $schemaFile = dirname(__DIR__) . '/database/schema.sql';
            if (file_exists($schemaFile)) {
                $sql = file_get_contents($schemaFile);
                $db->exec($sql);
            } else {
                die("Schema file not found at " . $schemaFile);
            }
        }

        // ALTER TABLE users to add role, login_attempts, locked_until if they don't exist
        try {
            $db->query("SELECT `role` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `role` ENUM('admin', 'alumni') DEFAULT 'alumni'");
        }

        try {
            $db->query("SELECT `login_attempts` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `login_attempts` INT DEFAULT 0");
        }

        try {
            $db->query("SELECT `locked_until` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `locked_until` TIMESTAMP NULL DEFAULT NULL");
        }

        // New profile fields
        try {
            $db->query("SELECT `tempat_lahir` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `tempat_lahir` VARCHAR(100) NULL DEFAULT NULL");
        }
        try {
            $db->query("SELECT `instagram` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `instagram` VARCHAR(100) NULL DEFAULT NULL");
        }
        try {
            $db->query("SELECT `facebook` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `facebook` VARCHAR(100) NULL DEFAULT NULL");
        }
        try {
            $db->query("SELECT `asal_sekolah` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `asal_sekolah` VARCHAR(150) NULL DEFAULT NULL");
        }

        // Add alamat_pekerjaan to tracer_study if it doesn't exist
        try {
            $db->query("SELECT `alamat_pekerjaan` FROM `tracer_study` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `alamat_pekerjaan` TEXT NULL DEFAULT NULL AFTER `posisi`");
        }

        // Add alamat_usaha to tracer_study if it doesn't exist
        try {
            $db->query("SELECT `alamat_usaha` FROM `tracer_study` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `alamat_usaha` TEXT NULL DEFAULT NULL AFTER `bidang_usaha`");
        }

        // Add new columns to jobs table
        try {
            $db->query("SELECT `thumbnail` FROM `jobs` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `jobs` ADD COLUMN `thumbnail` VARCHAR(255) NULL DEFAULT NULL AFTER `description`");
        }
        try {
            $db->query("SELECT `requirements` FROM `jobs` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `jobs` ADD COLUMN `requirements` TEXT NULL DEFAULT NULL AFTER `thumbnail`");
        }
        try {
            $db->query("SELECT `deadline` FROM `jobs` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `jobs` ADD COLUMN `deadline` DATE NULL DEFAULT NULL AFTER `requirements`");
        }
        try {
            $db->query("SELECT `apply_url` FROM `jobs` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `jobs` ADD COLUMN `apply_url` VARCHAR(500) NULL DEFAULT NULL AFTER `deadline`");
        }

        // Add user settings columns to users table
        try {
            $db->query("SELECT `recovery_email` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `recovery_email` VARCHAR(255) NULL DEFAULT NULL AFTER `email`");
        }
        try {
            $db->query("SELECT `privacy_phone` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `privacy_phone` TINYINT(1) NOT NULL DEFAULT 1 AFTER `recovery_email`");
        }
        try {
            $db->query("SELECT `privacy_email` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `privacy_email` TINYINT(1) NOT NULL DEFAULT 1 AFTER `privacy_phone`");
        }
        try {
            $db->query("SELECT `privacy_social` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `privacy_social` TINYINT(1) NOT NULL DEFAULT 1 AFTER `privacy_email`");
        }
        try {
            $db->query("SELECT `notif_email_job` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `notif_email_job` TINYINT(1) NOT NULL DEFAULT 1 AFTER `privacy_social`");
        }
        try {
            $db->query("SELECT `notif_email_forum` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `notif_email_forum` TINYINT(1) NOT NULL DEFAULT 1 AFTER `notif_email_job`");
        }
        try {
            $db->query("SELECT `notif_system_sound` FROM `users` LIMIT 1");
        } catch (PDOException $e) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `notif_system_sound` TINYINT(1) NOT NULL DEFAULT 1 AFTER `notif_email_forum`");
        }

        // Clean up any legacy admin rows from users table (Admin is stored exclusively in tbl_admin)
        try {
            $db->exec("DELETE FROM `users` WHERE `role` = 'admin'");
        } catch (\Throwable $e) {}

        // No dummy data seeded - Real application data will be added via Portal/Admin
    }

    private static function ensureAdminTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `tbl_admin` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `name` VARCHAR(100) NOT NULL DEFAULT 'Administrator',
            `email` VARCHAR(100) DEFAULT 'admin@alumni.lp3i.ac.id',
            `login_attempts` INT DEFAULT 0,
            `locked_until` TIMESTAMP NULL DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Ensure missing columns exist in existing tbl_admin table
        try {
            $cols = $db->query("SHOW COLUMNS FROM `tbl_admin`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('name', $cols)) {
                $db->exec("ALTER TABLE `tbl_admin` ADD COLUMN `name` VARCHAR(100) NOT NULL DEFAULT 'Administrator' AFTER `password`");
            }
            if (!in_array('email', $cols)) {
                $db->exec("ALTER TABLE `tbl_admin` ADD COLUMN `email` VARCHAR(100) DEFAULT 'admin@alumni.lp3i.ac.id' AFTER `name`");
            }
            if (!in_array('login_attempts', $cols)) {
                $db->exec("ALTER TABLE `tbl_admin` ADD COLUMN `login_attempts` INT DEFAULT 0 AFTER `email`");
            }
            if (!in_array('locked_until', $cols)) {
                $db->exec("ALTER TABLE `tbl_admin` ADD COLUMN `locked_until` TIMESTAMP NULL DEFAULT NULL AFTER `login_attempts`");
            }
            if (!in_array('created_at', $cols)) {
                $db->exec("ALTER TABLE `tbl_admin` ADD COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `locked_until`");
            }
        } catch (\Throwable $e) {
            error_log("ensureAdminTable columns: " . $e->getMessage());
        }

        // Seed default admin account if table is empty
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM `tbl_admin`");
            if ($stmt->fetchColumn() == 0) {
                $defaultHash = password_hash('admin123', PASSWORD_DEFAULT);
                $stmtInsert = $db->prepare("INSERT INTO `tbl_admin` (`username`, `password`, `name`, `email`) VALUES ('admin', :p, 'Administrator LP3I', 'admin@alumni.lp3i.ac.id')");
                $stmtInsert->execute(['p' => $defaultHash]);
            }
        } catch (\Throwable $e) {
            error_log("ensureAdminTable: " . $e->getMessage());
        }
    }

    private static function ensureQuestionnaireTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `questionnaires` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL UNIQUE,
            `kepuasan_kurikulum` TINYINT NOT NULL,
            `kepuasan_fasilitas` TINYINT NOT NULL,
            `relevansi_pekerjaan` TINYINT NOT NULL,
            `kemudahan_kerja` VARCHAR(50) NOT NULL,
            `saran` TEXT DEFAULT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_questionnaire_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    private static function ensureTracerKuesionerTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `tracer_kuesioner_responses` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL UNIQUE,
            `identitas` LONGTEXT DEFAULT NULL,
            `answers` LONGTEXT DEFAULT NULL,
            `completion_percent` INT DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_tkr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    private static function ensureDynamicQuestionnaireTables(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `questionnaire_questions` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `question_text` VARCHAR(255) NOT NULL,
            `type` VARCHAR(50) DEFAULT 'rating',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `questionnaire_answers` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `question_id` INT NOT NULL,
            `answer_value` TEXT NOT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `idx_user_question` (`user_id`, `question_id`),
            CONSTRAINT `fk_answer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_answer_question` FOREIGN KEY (`question_id`) REFERENCES `questionnaire_questions` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Seed default questions if empty
        $stmt = $db->query("SELECT COUNT(*) FROM `questionnaire_questions`");
        if ($stmt->fetchColumn() == 0) {
            $db->exec("INSERT INTO `questionnaire_questions` (`question_text`, `type`) VALUES 
            ('Seberapa puas Anda dengan kurikulum selama kuliah?', 'rating'),
            ('Seberapa puas Anda dengan fasilitas kampus?', 'rating'),
            ('Seberapa relevan pembelajaran dengan pekerjaan saat ini?', 'rating'),
            ('Bagaimana kemudahan mendapatkan pekerjaan setelah lulus?', 'text'),
            ('Berikan saran untuk pengembangan kampus kedepannya.', 'text')");
        }
    }

    private static function ensureForumTables(): void {
        $db = self::$conn;

        $db->exec("CREATE TABLE IF NOT EXISTS `forum_threads` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `category` ENUM('umum','karir','akademik','alumni','lainnya') DEFAULT 'umum',
            `title` VARCHAR(255) NOT NULL,
            `content` TEXT NOT NULL,
            `views` INT DEFAULT 0,
            `is_pinned` TINYINT(1) DEFAULT 0,
            `is_locked` TINYINT(1) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_thread_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `forum_replies` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `thread_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `parent_id` INT DEFAULT NULL,
            `content` TEXT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_reply_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reply_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reply_parent` FOREIGN KEY (`parent_id`) REFERENCES `forum_replies` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Alter table if parent_id doesn't exist
        try {
            $stmt = $db->query("SHOW COLUMNS FROM `forum_replies` LIKE 'parent_id'");
            if ($stmt->rowCount() === 0) {
                $db->exec("ALTER TABLE `forum_replies` ADD COLUMN `parent_id` INT DEFAULT NULL AFTER `user_id`");
                $db->exec("ALTER TABLE `forum_replies` ADD CONSTRAINT `fk_reply_parent` FOREIGN KEY (`parent_id`) REFERENCES `forum_replies` (`id`) ON DELETE CASCADE");
            }
        } catch (\PDOException $e) {
            // Ignore
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `forum_likes` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `thread_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `idx_like_unique` (`thread_id`, `user_id`),
            CONSTRAINT `fk_like_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    private static function ensureNotificationTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `notifications` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `message` TEXT NOT NULL,
            `type` VARCHAR(50) DEFAULT 'info',
            `related_id` INT DEFAULT NULL,
            `is_read` TINYINT(1) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // No dummy notifications seeded
    }

    private static function ensurePasswordResetRequestsTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `password_reset_requests` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `status` ENUM('pending', 'approved', 'completed') DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `approved_at` TIMESTAMP NULL DEFAULT NULL,
            CONSTRAINT `fk_prr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    private static function ensureJobApplicationsTable(): void {
        $db = self::$conn;
        $db->exec("CREATE TABLE IF NOT EXISTS `job_applications` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `job_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `cover_letter` TEXT DEFAULT NULL,
            `cv_file` VARCHAR(255) NOT NULL,
            `status` VARCHAR(50) DEFAULT 'Pending',
            `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_ja_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_ja_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        try {
            $db->exec("ALTER TABLE `job_applications` MODIFY COLUMN `status` VARCHAR(50) DEFAULT 'Pending'");
        } catch (\PDOException $e) {}
    }

    private static function ensureTracerStudyColumns(): void {
        try {
            $db = self::$conn;
            $cols = $db->query("SHOW COLUMNS FROM `tracer_study`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('studi_lanjut', $cols)) {
                $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `studi_lanjut` VARCHAR(10) NULL DEFAULT 'tidak'");
            }
            if (!in_array('alasan_tidak_studi', $cols)) {
                $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `alasan_tidak_studi` VARCHAR(255) NULL");
            }
            if (!in_array('tahun_masuk_studi', $cols)) {
                $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `tahun_masuk_studi` VARCHAR(10) NULL");
            }
            if (!in_array('masa_tunggu', $cols)) {
                $db->exec("ALTER TABLE `tracer_study` ADD COLUMN `masa_tunggu` VARCHAR(50) NULL DEFAULT '- Bulan'");
            }

            // Ensure nik and ipk in users
            $userCols = $db->query("SHOW COLUMNS FROM `users`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('nik', $userCols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `nik` VARCHAR(30) NULL DEFAULT '0'");
            }
            if (!in_array('ipk', $userCols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `ipk` VARCHAR(10) NULL DEFAULT '-'");
            }
        } catch (\Throwable $e) {
            error_log("ensureTracerStudyColumns: " . $e->getMessage());
        }
    }

    private static function ensureSettingsTable(): void {
        try {
            $db = self::$conn;
            $db->exec("CREATE TABLE IF NOT EXISTS `settings` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `key` VARCHAR(100) NOT NULL UNIQUE,
                `value` TEXT NULL,
                `category` VARCHAR(50) DEFAULT 'general',
                `description` VARCHAR(255) NULL,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $defaultSettings = [
                'campus_name' => [
                    'value' => 'UNIVERSITAS HANG TUAH PEKANBARU',
                    'category' => 'campus',
                    'description' => 'Nama resmi perguruan tinggi / universitas'
                ],
                'campus_short_name' => [
                    'value' => 'UHTP',
                    'category' => 'campus',
                    'description' => 'Singkatan atau akronim nama kampus'
                ],
                'system_title' => [
                    'value' => 'TRACER STUDY ALUMNI',
                    'category' => 'system',
                    'description' => 'Judul utama sistem / tracer study'
                ],
                'system_sub_title' => [
                    'value' => 'Portal Tracer Study & Jaringan Komunitas Alumni',
                    'category' => 'system',
                    'description' => 'Subjudul atau slogan portal alumni'
                ],
                'campus_address' => [
                    'value' => 'Jl. Mustafa Sari No. 5 Tangkerang Selatan, Pekanbaru - Riau',
                    'category' => 'campus',
                    'description' => 'Alamat lengkap lokasi kampus'
                ],
                'campus_city' => [
                    'value' => 'Pekanbaru',
                    'category' => 'campus',
                    'description' => 'Kota domisili kampus untuk tanggal pengesahan surat/dokumen'
                ],
                'campus_website' => [
                    'value' => 'www.htp.ac.id',
                    'category' => 'campus',
                    'description' => 'Alamat website resmi kampus'
                ],
                'campus_email' => [
                    'value' => 'info@htp.ac.id',
                    'category' => 'campus',
                    'description' => 'Email resmi pengelola kampus atau alumni'
                ],
                'campus_phone' => [
                    'value' => '0761-xxxxxx',
                    'category' => 'campus',
                    'description' => 'Nomor kontak / telepon resmi kampus'
                ],
                'campus_logo' => [
                    'value' => 'assets/logo_univ.png',
                    'category' => 'appearance',
                    'description' => 'Path file logo resmi kampus'
                ],
                'officer_name' => [
                    'value' => 'Bd. Rika Adriyani, SKM., M.Kes',
                    'category' => 'document',
                    'description' => 'Nama lengkap beserta gelar pejabat penandatangan dokumen alumni'
                ],
                'officer_position' => [
                    'value' => 'Kepala Bagian Kemahasiswaan dan Alumni',
                    'category' => 'document',
                    'description' => 'Jabatan resmi penandatangan dokumen data alumni'
                ],
                'officer_nip' => [
                    'value' => '-',
                    'category' => 'document',
                    'description' => 'NIP / NIDN pejabat penandatangan (opsional)'
                ]
            ];

            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM `settings` WHERE `key` = :k");
            $stmtInsert = $db->prepare("INSERT INTO `settings` (`key`, `value`, `category`, `description`) VALUES (:k, :v, :cat, :d)");

            foreach ($defaultSettings as $k => $d) {
                $stmtCheck->execute(['k' => $k]);
                if ($stmtCheck->fetchColumn() == 0) {
                    $stmtInsert->execute([
                        'k'   => $k,
                        'v'   => $d['value'],
                        'cat' => $d['category'],
                        'd'   => $d['description']
                    ]);
                }
            }
        } catch (\Throwable $e) {
            error_log("ensureSettingsTable: " . $e->getMessage());
        }
    }
}

