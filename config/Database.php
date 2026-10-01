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

                // 1. Connect to MySQL server without database first
                $pdo_init = new PDO("mysql:host=" . self::$host, self::$user, self::$pass);
                $pdo_init->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Create database if not exists
                $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `" . self::$dbname . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo_init = null; // Close connection

                // 2. Connect to the actual database
                self::$conn = new PDO("mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4", self::$user, self::$pass);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Set MySQL session timezone to Asia/Jakarta (+07:00)
                self::$conn->exec("SET time_zone = '+07:00'");

                // 3. Auto-provision tables and seed data if tables do not exist
                self::provisionDatabase();
                self::ensureQuestionnaireTable();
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
                self::failConnection();
            }
        }
        return self::$conn;
    }

    private static function failConnection(): void {
        if (self::isApiRequest()) {
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode([
                'success' => false,
                'message' => 'Koneksi database bermasalah. Periksa konfigurasi database hosting.'
            ]);
            exit;
        }

        die("Koneksi database bermasalah. Silakan hubungi pengelola sistem.");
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

        // Seed admin user if it does not exist
        $stmtAdmin = $db->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = 'admin'");
        $stmtAdmin->execute();
        if ($stmtAdmin->fetchColumn() == 0) {
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            // Use prepared statement to avoid issues with $ in bcrypt hash
            $stmtInsertAdmin = $db->prepare("INSERT INTO `users` (`username`, `password`, `name`, `email`, `role`, `status_alumni`) VALUES ('admin', :password, 'Administrator', 'admin@alumni.lp3i.ac.id', 'admin', 'Bekerja')");
            $stmtInsertAdmin->execute(['password' => $adminPassword]);
        }

        // Check if user table is empty, seed it
        $stmt = $db->query("SELECT COUNT(*) FROM `users`");
        if ($stmt->fetchColumn() == 0) {
            $defaultPassword = password_hash('123456', PASSWORD_DEFAULT);
            // Use prepared statement to avoid issues with $ in bcrypt hash
            $stmtInsertUser = $db->prepare("INSERT INTO `users` (`username`, `password`, `name`, `email`, `phone`, `address`, `program`, `angkatan`, `tahun_lulus`, `status_alumni`, `avatar`, `tanggal_lahir`, `linkedin`, `website`, `role`) VALUES ('fikri', :password, 'M Fikri', 'fikri@alumni.lp3i.ac.id', '0812-3456-7890', 'Jl. Merdeka No. 10, Bandung, Jawa Barat', 'Teknik Informatika', 2020, 2023, 'Bekerja', 'https://images.pexels.com/photos/5675489/pexels-photo-5675489.jpeg?auto=compress&cs=tinysrgb&w=400', '2001-05-15', 'https://linkedin.com/in/mfikri', 'https://mfikri.dev', 'alumni')");
            $stmtInsertUser->execute(['password' => $defaultPassword]);
        }

        // Check if news table is empty, seed it
        $stmt = $db->query("SELECT COUNT(*) FROM `news`");
        if ($stmt->fetchColumn() == 0) {
            $db->exec("INSERT INTO `news` (`title`, `description`, `content`, `image`) VALUES 
            ('Peresmian Gedung Baru Fakultas Teknik', 'Gedung baru fakultas teknik resmi dibuka untuk kegiatan akademik.', 'Gedung baru ini dilengkapi dengan laboratorium komputer mutakhir, ruang kelas interaktif, dan perpustakaan digital untuk mendukung kenyamanan mahasiswa. Fasilitas ini diharapkan dapat meningkatkan kualitas pembelajaran di kampus.', 'https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?auto=compress&cs=tinysrgb&w=800'),
            ('Wisuda Periode Juli 2026', 'Sebanyak 850 mahasiswa diwisuda pada periode Juli 2026.', 'Acara wisuda diselenggarakan dengan khidmat di Grand Ballroom LP3I, dihadiri oleh jajaran direksi, staf pengajar, serta orang tua wisudawan. Para wisudawan dibekali dengan ilmu dan keterampilan untuk menghadapi dunia kerja.', 'https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=800'),
            ('Job Fair Alumni 2026', 'Job fair tahunan akan diselenggarakan pada bulan Agustus mendatang.', 'Lebih dari 50 perusahaan multinasional dan BUMN dikonfirmasi hadir untuk membuka lowongan karir bagi alumni dan mahasiswa tingkat akhir. Acara ini menjadi kesempatan emas untuk networking dan mendapatkan pekerjaan impian.', 'https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800')");
        }

        // Check if jobs table is empty, seed it
        $stmt = $db->query("SELECT COUNT(*) FROM `jobs`");
        if ($stmt->fetchColumn() == 0) {
            $db->exec("INSERT INTO `jobs` (`title`, `company`, `location`, `salary`, `type`, `description`) VALUES 
            ('Software Engineer', 'PT Telkom Indonesia', 'Jakarta', '8-12 juta', 'Full Time', 'Tanggung Jawab:\n- Mengembangkan aplikasi backend dan frontend menggunakan teknologi web modern.\n- Berkolaborasi dengan tim lintas fungsi untuk mendefinisikan fitur baru.\n- Menulis kode yang bersih, terdokumentasi, dan efisien.\n\nPersyaratan:\n- Lulusan D3/S1 Teknik Informatika atau Sistem Informasi.\n- Menguasai JavaScript, PHP/NodeJS, dan SQL.\n- Memiliki portofolio proyek web yang aktif.'),
            ('Data Analyst', 'Bank Mandiri', 'Surabaya', '7-10 juta', 'Full Time', 'Tanggung Jawab:\n- Menganalisis tren data dan membuat laporan visualisasi untuk mendukung keputusan bisnis.\n- Mengelola database internal dan memastikan kualitas data.\n- Bekerja sama dengan tim manajemen risiko.\n\nPersyaratan:\n- Lulusan Sistem Informasi, Statistika, atau Matematika.\n- Menguasai Python/R, SQL, dan alat visualisasi data seperti Tableau/PowerBI.\n- Keterampilan komunikasi yang sangat baik.'),
            ('UI/UX Designer', 'Gojek', 'Bandung', '6-9 juta', 'Full Time', 'Tanggung Jawab:\n- Mendesain wireframe, mockup, dan prototype interaktif untuk aplikasi mobile dan web.\n- Melakukan riset pengguna dan usability testing.\n- Memastikan konsistensi brand di seluruh antarmuka produk.\n\nPersyaratan:\n- Lulusan D3/S1 bidang terkait (DKV, Informatika).\n- Mahir menggunakan Figma, Adobe XD, atau Sketch.\n- Memiliki portofolio desain UI/UX yang kuat.')");
        }

        // Check if tracer_study table is empty, seed it
        $stmt = $db->query("SELECT COUNT(*) FROM `tracer_study`");
        if ($stmt->fetchColumn() == 0) {
            // Find the user ID of fikri to seed correctly
            $fikriIdStmt = $db->query("SELECT id FROM users WHERE username = 'fikri'");
            $fikriId = $fikriIdStmt->fetchColumn() ?: 1;
            $db->exec("INSERT INTO `tracer_study` (`user_id`, `status`, `perusahaan`, `posisi`, `gaji`, `mulai_kerja`) VALUES 
            ($fikriId, 'bekerja', 'PT Telkom Indonesia', 'Frontend Developer', 'Rp 5.000.000 - 10.000.000', '2023-09-01')");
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

        // Seed notifications for user 1 if empty
        $stmt = $db->query("SELECT COUNT(*) FROM `notifications`");
        if ($stmt->fetchColumn() == 0) {
            $db->exec("INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`, `created_at`) VALUES 
            (1, 'Wisuda Periode Juli', '850 mahasiswa siap diwisuda minggu depan', 'news', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
            (1, 'Job Fair Alumni 2026', 'Pendaftaran dibuka untuk acara job fair bulan Agustus', 'job', DATE_SUB(NOW(), INTERVAL 5 HOUR)),
            (1, 'Update Profil Berhasil', 'Perubahan data profil Anda telah disimpan', 'system', DATE_SUB(NOW(), INTERVAL 1 DAY))");
        }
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

