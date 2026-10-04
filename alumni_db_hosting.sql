-- ============================================================
--  TRACER STUDY ALUMNI - Export untuk Hosting (Domainesia)
--  Dibuat     : 2026-10-03
--  Kompatibel : MySQL 5.7+ / MariaDB 10.3+
--
--  CARA IMPORT:
--  1. Login cPanel Domainesia
--  2. Buat database baru di MySQL Databases
--  3. Buat user & assign ke database dengan ALL PRIVILEGES
--  4. Buka phpMyAdmin, pilih database yang baru dibuat
--  5. Klik tab "Import" → pilih file ini → klik "Go"
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+07:00';

-- -----------------------------------------------------------
-- Tabel: tbl_admin (Akun Administrator Mandiri & Terisolasi)
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `tbl_admin`;
CREATE TABLE `tbl_admin` (
  `id`             int(11)      NOT NULL AUTO_INCREMENT,
  `username`       varchar(50)  NOT NULL,
  `password`       varchar(255) NOT NULL,
  `name`           varchar(100) NOT NULL DEFAULT 'Administrator',
  `email`          varchar(100)          DEFAULT 'admin@alumni.lp3i.ac.id',
  `login_attempts` int(11)               DEFAULT 0,
  `locked_until`   timestamp    NULL     DEFAULT NULL,
  `created_at`     timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun Default Administrator: username = admin | password = admin123
INSERT INTO `tbl_admin` (`id`, `username`, `password`, `name`, `email`) VALUES
(1, 'admin', '$2y$10$L3TKqhBW9raNOX9b2hTLt.7vaIj7iREA8Ds/f6Whpc7mZDm/giOYu', 'Administrator LP3I', 'admin@alumni.lp3i.ac.id');

-- -----------------------------------------------------------
-- Tabel: users
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`               int(11)      NOT NULL AUTO_INCREMENT,
  `username`         varchar(50)  NOT NULL,
  `password`         varchar(255) NOT NULL,
  `name`             varchar(100) NOT NULL,
  `email`            varchar(100) NOT NULL,
  `recovery_email`   varchar(255)          DEFAULT NULL,
  `privacy_phone`    tinyint(1)   NOT NULL DEFAULT 1,
  `privacy_email`    tinyint(1)   NOT NULL DEFAULT 1,
  `privacy_social`   tinyint(1)   NOT NULL DEFAULT 1,
  `notif_email_job`   tinyint(1)  NOT NULL DEFAULT 1,
  `notif_email_forum` tinyint(1)  NOT NULL DEFAULT 1,
  `notif_system_sound` tinyint(1) NOT NULL DEFAULT 1,
  `phone`            varchar(20)           DEFAULT NULL,
  `address`          text                  DEFAULT NULL,
  `program`          varchar(100)          DEFAULT 'Teknik Informatika',
  `angkatan`         int(11)               DEFAULT 2020,
  `tahun_lulus`      int(11)               DEFAULT 2023,
  `status_alumni`    varchar(50)           DEFAULT 'Bekerja',
  `avatar`           varchar(255)          DEFAULT NULL,
  `tanggal_lahir`    date                  DEFAULT NULL,
  `tempat_lahir`     varchar(100)          DEFAULT NULL,
  `linkedin`         varchar(255)          DEFAULT NULL,
  `website`          varchar(255)          DEFAULT NULL,
  `instagram`        varchar(100)          DEFAULT NULL,
  `facebook`         varchar(100)          DEFAULT NULL,
  `asal_sekolah`     varchar(150)          DEFAULT NULL,
  `nik`              varchar(30)           DEFAULT '0',
  `ipk`              varchar(10)           DEFAULT '-',
  `role`             enum('admin','alumni') DEFAULT 'alumni',
  `login_attempts`   int(11)               DEFAULT 0,
  `locked_until`     timestamp             NULL DEFAULT NULL,
  `created_at`       timestamp   NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email`    (`email`),
  KEY `idx_user_status` (`status_alumni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tidak ada data user pre-filled. Alumni akan daftarkan sendiri.



-- -----------------------------------------------------------
-- Tabel: forum_threads
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `forum_threads`;
CREATE TABLE `forum_threads` (
  `id`         int(11)     NOT NULL AUTO_INCREMENT,
  `user_id`    int(11)     NOT NULL,
  `category`   enum('umum','karir','akademik','alumni','lainnya') DEFAULT 'umum',
  `title`      varchar(255) NOT NULL,
  `content`    text         NOT NULL,
  `views`      int(11)               DEFAULT 0,
  `is_pinned`  tinyint(1)            DEFAULT 0,
  `is_locked`  tinyint(1)            DEFAULT 0,
  `created_at` timestamp   NOT NULL  DEFAULT current_timestamp(),
  `updated_at` timestamp   NOT NULL  DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_thread_user` (`user_id`),
  CONSTRAINT `fk_thread_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: forum_replies
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `forum_replies`;
CREATE TABLE `forum_replies` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `thread_id`  int(11) NOT NULL,
  `user_id`    int(11) NOT NULL,
  `parent_id`  int(11)          DEFAULT NULL,
  `content`    text    NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_reply_thread`  (`thread_id`),
  KEY `fk_reply_user`    (`user_id`),
  KEY `fk_reply_parent`  (`parent_id`),
  CONSTRAINT `fk_reply_parent` FOREIGN KEY (`parent_id`) REFERENCES `forum_replies`  (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads`  (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`          (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: forum_likes
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `forum_likes`;
CREATE TABLE `forum_likes` (
  `id`         int(11)   NOT NULL AUTO_INCREMENT,
  `thread_id`  int(11)   NOT NULL,
  `user_id`    int(11)   NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_like_unique` (`thread_id`, `user_id`),
  KEY `fk_like_user` (`user_id`),
  CONSTRAINT `fk_like_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_like_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`         (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: jobs
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id`           int(11)      NOT NULL AUTO_INCREMENT,
  `title`        varchar(100) NOT NULL,
  `company`      varchar(100) NOT NULL,
  `location`     varchar(100) NOT NULL,
  `salary`       varchar(50)  NOT NULL,
  `type`         varchar(50)  NOT NULL,
  `description`  text         NOT NULL,
  `thumbnail`    varchar(255)          DEFAULT NULL,
  `requirements` text                  DEFAULT NULL,
  `deadline`     date                  DEFAULT NULL,
  `apply_url`    varchar(500)          DEFAULT NULL,
  `created_at`   timestamp   NOT NULL  DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FULLTEXT KEY `idx_jobs_search` (`title`, `company`, `location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: job_applications
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `job_applications`;
CREATE TABLE `job_applications` (
  `id`           int(11) NOT NULL AUTO_INCREMENT,
  `job_id`       int(11) NOT NULL,
  `user_id`      int(11) NOT NULL,
  `cover_letter` text             DEFAULT NULL,
  `cv_file`      varchar(255) NOT NULL,
  `status`       enum('Pending','Diterima','Ditolak') DEFAULT 'Pending',
  `applied_at`   timestamp        NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_ja_job`  (`job_id`),
  KEY `fk_ja_user` (`user_id`),
  CONSTRAINT `fk_ja_job`  FOREIGN KEY (`job_id`)  REFERENCES `jobs`  (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ja_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: news
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `title`       varchar(255) NOT NULL,
  `description` text         NOT NULL,
  `content`     longtext     NOT NULL,
  `image`       varchar(255)          DEFAULT NULL,
  `created_at`  timestamp   NOT NULL  DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FULLTEXT KEY `idx_news_search` (`title`, `description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: notifications
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id`         int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`    int(11)      NOT NULL,
  `title`      varchar(255) NOT NULL,
  `message`    text         NOT NULL,
  `type`       varchar(50)           DEFAULT 'info',
  `related_id` int(11)               DEFAULT NULL,
  `is_read`    tinyint(1)            DEFAULT 0,
  `created_at` timestamp   NOT NULL  DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: password_reset_requests
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_requests`;
CREATE TABLE `password_reset_requests` (
  `id`          int(11) NOT NULL AUTO_INCREMENT,
  `user_id`     int(11) NOT NULL,
  `status`      enum('pending','approved','completed') DEFAULT 'pending',
  `created_at`  timestamp NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_prr_user` (`user_id`),
  CONSTRAINT `fk_prr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: questionnaire_questions
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `questionnaire_questions`;
CREATE TABLE `questionnaire_questions` (
  `id`            int(11)      NOT NULL AUTO_INCREMENT,
  `question_text` varchar(255) NOT NULL,
  `type`          varchar(50)           DEFAULT 'rating',
  `created_at`    timestamp   NOT NULL  DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `questionnaire_questions` (`id`, `question_text`, `type`) VALUES
(1, 'Seberapa puas Anda dengan kurikulum selama kuliah?',          'rating'),
(2, 'Seberapa puas Anda dengan fasilitas kampus?',                 'rating'),
(3, 'Seberapa relevan pembelajaran dengan pekerjaan saat ini?',    'rating'),
(4, 'Bagaimana kemudahan mendapatkan pekerjaan setelah lulus?',    'text'),
(5, 'Berikan saran untuk pengembangan kampus kedepannya.',         'text');

-- -----------------------------------------------------------
-- Tabel: questionnaire_answers
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `questionnaire_answers`;
CREATE TABLE `questionnaire_answers` (
  `id`           int(11) NOT NULL AUTO_INCREMENT,
  `user_id`      int(11) NOT NULL,
  `question_id`  int(11) NOT NULL,
  `answer_value` text    NOT NULL,
  `updated_at`   timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_user_question` (`user_id`, `question_id`),
  KEY `fk_answer_question` (`question_id`),
  CONSTRAINT `fk_answer_question` FOREIGN KEY (`question_id`) REFERENCES `questionnaire_questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answer_user`     FOREIGN KEY (`user_id`)     REFERENCES `users`                   (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: questionnaires
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `questionnaires`;
CREATE TABLE `questionnaires` (
  `id`                  int(11)    NOT NULL AUTO_INCREMENT,
  `user_id`             int(11)    NOT NULL,
  `kepuasan_kurikulum`  tinyint(4) NOT NULL,
  `kepuasan_fasilitas`  tinyint(4) NOT NULL,
  `relevansi_pekerjaan` tinyint(4) NOT NULL,
  `kemudahan_kerja`     varchar(50) NOT NULL,
  `saran`               text               DEFAULT NULL,
  `updated_at`          timestamp  NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_questionnaire_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: tracer_kuesioner_responses (Tracer Dikti)
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `tracer_kuesioner_responses`;
CREATE TABLE `tracer_kuesioner_responses` (
  `id`                 int(11)    NOT NULL AUTO_INCREMENT,
  `user_id`            int(11)    NOT NULL,
  `identitas`          longtext            DEFAULT NULL,
  `answers`            longtext            DEFAULT NULL,
  `completion_percent` int(11)             DEFAULT 0,
  `created_at`         timestamp  NOT NULL DEFAULT current_timestamp(),
  `updated_at`         timestamp  NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_tkr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: tracer_study
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `tracer_study`;
CREATE TABLE `tracer_study` (
  `id`                  int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`             int(11)      NOT NULL,
  `status`              varchar(50)  NOT NULL,
  `perusahaan`          varchar(100)          DEFAULT NULL,
  `posisi`              varchar(100)          DEFAULT NULL,
  `alamat_pekerjaan`    text                  DEFAULT NULL,
  `gaji`                varchar(50)           DEFAULT NULL,
  `mulai_kerja`         date                  DEFAULT NULL,
  `universitas`         varchar(100)          DEFAULT NULL,
  `program_studi`       varchar(100)          DEFAULT NULL,
  `jenjang`             varchar(20)           DEFAULT NULL,
  `nama_usaha`          varchar(100)          DEFAULT NULL,
  `bidang_usaha`        varchar(100)          DEFAULT NULL,
  `alamat_usaha`        text                  DEFAULT NULL,
  `studi_lanjut`        varchar(10)           DEFAULT 'tidak',
  `alasan_tidak_studi`  varchar(255)          DEFAULT NULL,
  `tahun_masuk_studi`   varchar(10)           DEFAULT NULL,
  `masa_tunggu`         varchar(50)           DEFAULT '- Bulan',
  `updated_at`          timestamp   NOT NULL  DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_tracer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Tabel: settings
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `key`         varchar(100) NOT NULL,
  `value`       text                  DEFAULT NULL,
  `category`    varchar(50)           DEFAULT 'general',
  `description` varchar(255)          DEFAULT NULL,
  `updated_at`  timestamp   NOT NULL  DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sesuaikan nilai-nilai berikut dengan informasi kampus Anda
INSERT INTO `settings` (`id`, `key`, `value`, `category`, `description`) VALUES
(1,  'campus_name',       'POLITEKNIK LP3I PEKANBARU',              'campus',     'Nama resmi perguruan tinggi / universitas'),
(2,  'campus_short_name', 'LP3I',                                   'campus',     'Singkatan atau akronim nama kampus'),
(3,  'system_title',      'TRACER STUDY ALUMNI',                    'system',     'Judul utama sistem / tracer study'),
(4,  'system_sub_title',  'Portal Tracer Study & Jaringan Komunitas Alumni', 'system', 'Subjudul atau slogan portal alumni'),
(5,  'campus_address',    'JLN TAMAN SARI',                         'campus',     'Alamat lengkap lokasi kampus'),
(6,  'campus_city',       'Pekanbaru',                              'campus',     'Kota domisili kampus'),
(7,  'campus_website',    'www.lp3ipekanbaru.ac.id',                'campus',     'Alamat website resmi kampus'),
(8,  'campus_email',      'lp3ipekanbaru11@gmail.com',              'campus',     'Email resmi pengelola kampus atau alumni'),
(9,  'campus_phone',      '08988098238',                            'campus',     'Nomor kontak / telepon resmi kampus'),
(10, 'campus_logo',       'assets/logo.png',                        'appearance', 'Path file logo resmi kampus'),
(11, 'officer_name',      'ZOELFADHLI, S.Kom',                      'document',   'Nama pejabat penandatangan dokumen alumni'),
(12, 'officer_position',  'Kepala Bagian Kemahasiswaan dan Alumni',  'document',   'Jabatan resmi penandatangan dokumen'),
(13, 'officer_nip',       '-',                                      'document',   'NIP / NIDN pejabat (opsional)');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  SELESAI
--  Tabel yang dibuat (11 tabel):
--    tbl_admin, users, tbl_siswa,
--    forum_threads, forum_replies, forum_likes,
--    jobs, job_applications, news, notifications,
--    password_reset_requests,
--    questionnaire_questions, questionnaire_answers,
--    questionnaires, tracer_study, settings
-- ============================================================
