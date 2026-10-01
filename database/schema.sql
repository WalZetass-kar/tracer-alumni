-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: alumni_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `alumni_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `alumni_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `alumni_db`;

--
-- Table structure for table `forum_likes`
--

DROP TABLE IF EXISTS `forum_likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `thread_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_like_unique` (`thread_id`,`user_id`),
  KEY `fk_like_user` (`user_id`),
  CONSTRAINT `fk_like_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_likes`
--

LOCK TABLES `forum_likes` WRITE;
/*!40000 ALTER TABLE `forum_likes` DISABLE KEYS */;
/*!40000 ALTER TABLE `forum_likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_replies`
--

DROP TABLE IF EXISTS `forum_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_replies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `thread_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_reply_thread` (`thread_id`),
  KEY `fk_reply_user` (`user_id`),
  KEY `fk_reply_parent` (`parent_id`),
  CONSTRAINT `fk_reply_parent` FOREIGN KEY (`parent_id`) REFERENCES `forum_replies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_thread` FOREIGN KEY (`thread_id`) REFERENCES `forum_threads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_replies`
--

LOCK TABLES `forum_replies` WRITE;
/*!40000 ALTER TABLE `forum_replies` DISABLE KEYS */;
INSERT INTO `forum_replies` VALUES (4,3,8,NULL,'Ada nih','2026-08-12 17:41:27'),(5,3,10,4,'gass','2026-08-12 17:53:43'),(6,3,8,5,'Login','2026-08-12 17:54:07'),(7,3,10,6,'yaa','2026-08-12 17:56:18'),(8,3,1,NULL,'anjaii','2026-09-30 13:09:07'),(9,3,1,NULL,'info dong','2026-09-30 15:19:32');
/*!40000 ALTER TABLE `forum_replies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_threads`
--

DROP TABLE IF EXISTS `forum_threads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_threads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category` enum('umum','karir','akademik','alumni','lainnya') DEFAULT 'umum',
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `views` int(11) DEFAULT 0,
  `is_pinned` tinyint(1) DEFAULT 0,
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_thread_user` (`user_id`),
  CONSTRAINT `fk_thread_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_threads`
--

LOCK TABLES `forum_threads` WRITE;
/*!40000 ALTER TABLE `forum_threads` DISABLE KEYS */;
INSERT INTO `forum_threads` VALUES (3,10,'umum','mabar','ingfo min roam',17,0,0,'2026-08-12 17:40:45','2026-09-30 15:19:32');
/*!40000 ALTER TABLE `forum_threads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_applications`
--

DROP TABLE IF EXISTS `job_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `cv_file` varchar(255) NOT NULL,
  `status` enum('Pending','Diterima','Ditolak') DEFAULT 'Pending',
  `applied_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_ja_job` (`job_id`),
  KEY `fk_ja_user` (`user_id`),
  CONSTRAINT `fk_ja_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ja_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_applications`
--

LOCK TABLES `job_applications` WRITE;
/*!40000 ALTER TABLE `job_applications` DISABLE KEYS */;
INSERT INTO `job_applications` VALUES (1,5,3,'nih dek','uploads/applications/cv_3_5_1786437308.pdf','Diterima','2026-08-11 08:35:08'),(2,1,3,'woi','uploads/applications/cv_3_1_1786443280.pdf','Diterima','2026-08-11 10:14:41');
/*!40000 ALTER TABLE `job_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `company` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `salary` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `apply_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FULLTEXT KEY `idx_jobs_search` (`title`,`company`,`location`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (1,'Software Engineer','PT Telkom Indonesia','Jakarta','8-12 juta','Full Time','Tanggung Jawab:\r\n- Mengembangkan aplikasi backend dan frontend menggunakan teknologi web modern.\r\n- Berkolaborasi dengan tim lintas fungsi untuk mendefinisikan fitur baru.\r\n- Menulis kode yang bersih, terdokumentasi, dan efisien.\r\n\r\nPersyaratan:\r\n- Lulusan D3/S1 Teknik Informatika atau Sistem Informasi.\r\n- Menguasai JavaScript, PHP/NodeJS, dan SQL.\r\n- Memiliki portofolio proyek web yang aktif.','uploads/jobs/job_1786348911_9964.jpg','',NULL,'','2026-07-16 13:41:42'),(2,'Data Analyst','Bank Mandiri','Surabaya','7-10 juta','Full Time','Tanggung Jawab:\n- Menganalisis tren data dan membuat laporan visualisasi untuk mendukung keputusan bisnis.\n- Mengelola database internal dan memastikan kualitas data.\n- Bekerja sama dengan tim manajemen risiko.\n\nPersyaratan:\n- Lulusan Sistem Informasi, Statistika, atau Matematika.\n- Menguasai Python/R, SQL, dan alat visualisasi data seperti Tableau/PowerBI.\n- Keterampilan komunikasi yang sangat baik.',NULL,NULL,NULL,NULL,'2026-07-16 13:41:42'),(3,'UI/UX Designer','Gojek','Bandung','6-9 juta','Full Time','Tanggung Jawab:\n- Mendesain wireframe, mockup, dan prototype interaktif untuk aplikasi mobile dan web.\n- Melakukan riset pengguna dan usability testing.\n- Memastikan konsistensi brand di seluruh antarmuka produk.\n\nPersyaratan:\n- Lulusan D3/S1 bidang terkait (DKV, Informatika).\n- Mahir menggunakan Figma, Adobe XD, atau Sketch.\n- Memiliki portofolio desain UI/UX yang kuat.',NULL,NULL,NULL,NULL,'2026-07-16 13:41:42'),(5,'IT','PT MUANI','TOKYO','12-34 JT','Full Time','keren pokoknya','uploads/jobs/job_1786350564_8173.jpg','minimal bisa','2026-08-29','gita@gmail.com','2026-08-10 08:29:24');
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FULLTEXT KEY `idx_news_search` (`title`,`description`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,'Peresmian Gedung Baru Fakultas Teknik','Gedung baru fakultas teknik resmi dibuka untuk kegiatan akademik.','Gedung baru ini dilengkapi dengan laboratorium komputer mutakhir, ruang kelas interaktif, dan perpustakaan digital untuk mendukung kenyamanan mahasiswa. Fasilitas ini diharapkan dapat meningkatkan kualitas pembelajaran di kampus.','https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?auto=compress&cs=tinysrgb&w=800','2026-07-16 13:41:41'),(2,'Wisuda Periode Juli 2026','Sebanyak 850 mahasiswa diwisuda pada periode Juli 2026.','Acara wisuda diselenggarakan dengan khidmat di Grand Ballroom LP3I, dihadiri oleh jajaran direksi, staf pengajar, serta orang tua wisudawan. Para wisudawan dibekali dengan ilmu dan keterampilan untuk menghadapi dunia kerja.','https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=800','2026-07-16 13:41:41'),(3,'Job Fair Alumni 2026','Job fair tahunan akan diselenggarakan pada bulan Agustus mendatang.','Lebih dari 50 perusahaan multinasional dan BUMN dikonfirmasi hadir untuk membuka lowongan karir bagi alumni dan mahasiswa tingkat akhir. Acara ini menjadi kesempatan emas untuk networking dan mendapatkan pekerjaan impian.','https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800','2026-07-16 13:41:41');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `related_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'Wisuda Periode Juli','850 mahasiswa siap diwisuda minggu depan','news',NULL,0,'2026-07-16 11:41:43'),(2,1,'Job Fair Alumni 2026','Pendaftaran dibuka untuk acara job fair bulan Agustus','job',NULL,0,'2026-07-16 08:41:43'),(3,1,'Update Profil Berhasil','Perubahan data profil Anda telah disimpan','system',NULL,0,'2026-07-15 13:41:43'),(4,2,'Lowongan: admin','orang hitam (ngawi)','job',4,0,'2026-07-17 07:44:50'),(5,1,'Lowongan: admin','orang hitam (ngawi)','job',4,0,'2026-07-17 07:44:50'),(6,3,'Lowongan: admin','orang hitam (ngawi)','job',4,1,'2026-07-17 07:44:50'),(7,2,'Berita: Waspadalah','Asu','news',4,0,'2026-07-17 08:49:43'),(8,1,'Berita: Waspadalah','Asu','news',4,0,'2026-07-17 08:49:43'),(9,3,'Berita: Waspadalah','Asu','news',4,1,'2026-07-17 08:49:43'),(10,2,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(11,8,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(12,5,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(13,6,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(14,1,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(15,10,'Lowongan: IT','PT MUANI (TOKYO)','job',5,1,'2026-08-10 08:29:24'),(16,11,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(17,9,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(18,13,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(19,12,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(20,3,'Lowongan: IT','PT MUANI (TOKYO)','job',5,1,'2026-08-10 08:29:24'),(21,4,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(22,7,'Lowongan: IT','PT MUANI (TOKYO)','job',5,0,'2026-08-10 08:29:24'),(23,2,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(24,8,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(25,5,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(26,6,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(27,1,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(28,10,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(29,11,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(30,9,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(31,13,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(32,12,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(33,3,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,1,'2026-08-11 08:35:54'),(34,4,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(35,7,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'IT\' telah diterima oleh admin.','system',5,0,'2026-08-11 08:35:54'),(38,2,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(39,8,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(40,5,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(41,6,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(42,1,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(43,10,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,1,'2026-08-11 10:15:13'),(44,11,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(45,9,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(46,13,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(47,12,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(48,3,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(49,4,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13'),(50,7,'Status Lamaran: Diterima','Lamaran Anda untuk posisi \'Software Engineer\' telah diterima oleh admin.','system',1,0,'2026-08-11 10:15:13');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_requests`
--

DROP TABLE IF EXISTS `password_reset_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `status` enum('pending','approved','completed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_prr_user` (`user_id`),
  CONSTRAINT `fk_prr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_requests`
--

LOCK TABLES `password_reset_requests` WRITE;
/*!40000 ALTER TABLE `password_reset_requests` DISABLE KEYS */;
INSERT INTO `password_reset_requests` VALUES (2,5,'completed','2026-07-28 07:36:08','2026-07-28 07:58:53');
/*!40000 ALTER TABLE `password_reset_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questionnaire_answers`
--

DROP TABLE IF EXISTS `questionnaire_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `questionnaire_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_user_question` (`user_id`,`question_id`),
  KEY `fk_answer_question` (`question_id`),
  CONSTRAINT `fk_answer_question` FOREIGN KEY (`question_id`) REFERENCES `questionnaire_questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questionnaire_answers`
--

LOCK TABLES `questionnaire_answers` WRITE;
/*!40000 ALTER TABLE `questionnaire_answers` DISABLE KEYS */;
INSERT INTO `questionnaire_answers` VALUES (1,3,1,'2','2026-07-21 03:25:56'),(2,3,2,'2','2026-07-21 03:25:56'),(3,3,3,'3','2026-07-21 03:25:56'),(4,3,4,'Keren','2026-07-17 07:53:14'),(5,3,5,'Keren','2026-07-17 07:53:14');
/*!40000 ALTER TABLE `questionnaire_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questionnaire_questions`
--

DROP TABLE IF EXISTS `questionnaire_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `questionnaire_questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_text` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT 'rating',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questionnaire_questions`
--

LOCK TABLES `questionnaire_questions` WRITE;
/*!40000 ALTER TABLE `questionnaire_questions` DISABLE KEYS */;
INSERT INTO `questionnaire_questions` VALUES (1,'Seberapa puas Anda dengan kurikulum selama kuliah?','rating','2026-07-16 13:41:42'),(2,'Seberapa puas Anda dengan fasilitas kampus?','rating','2026-07-16 13:41:42'),(3,'Seberapa relevan pembelajaran dengan pekerjaan saat ini?','rating','2026-07-16 13:41:42'),(4,'Bagaimana kemudahan mendapatkan pekerjaan setelah lulus?','text','2026-07-16 13:41:42'),(5,'Berikan saran untuk pengembangan kampus kedepannya.','text','2026-07-16 13:41:42');
/*!40000 ALTER TABLE `questionnaire_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questionnaires`
--

DROP TABLE IF EXISTS `questionnaires`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `questionnaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `kepuasan_kurikulum` tinyint(4) NOT NULL,
  `kepuasan_fasilitas` tinyint(4) NOT NULL,
  `relevansi_pekerjaan` tinyint(4) NOT NULL,
  `kemudahan_kerja` varchar(50) NOT NULL,
  `saran` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_questionnaire_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questionnaires`
--

LOCK TABLES `questionnaires` WRITE;
/*!40000 ALTER TABLE `questionnaires` DISABLE KEYS */;
/*!40000 ALTER TABLE `questionnaires` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `category` varchar(50) DEFAULT 'general',
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'campus_name','POLITEKNIK LP3I PEKANBARU','campus','Nama resmi perguruan tinggi / universitas','2026-09-30 16:04:06'),(2,'campus_short_name','LP3I','campus','Singkatan atau akronim nama kampus','2026-09-30 16:04:06'),(3,'system_title','TRACER STUDY ALUMNI','system','Judul utama sistem / tracer study','2026-09-30 16:04:06'),(4,'system_sub_title','Portal Tracer Study & Jaringan Komunitas Alumni','system','Subjudul atau slogan portal alumni','2026-09-30 16:04:06'),(5,'campus_address','JLN TAMAN SARI','campus','Alamat lengkap lokasi kampus','2026-09-30 16:04:06'),(6,'campus_city','Pekanbaru','campus','Kota domisili kampus untuk tanggal pengesahan surat/dokumen','2026-09-30 16:04:06'),(7,'campus_website','www.lp3ipekanbaru.ac.id','campus','Alamat website resmi kampus','2026-09-30 16:04:06'),(8,'campus_email','lp3ipekanbaru11@gmail.com','campus','Email resmi pengelola kampus atau alumni','2026-09-30 16:04:06'),(9,'campus_phone','08988098238','campus','Nomor kontak / telepon resmi kampus','2026-09-30 16:04:06'),(10,'campus_logo','assets/logo_1790779974.png','appearance','Path file logo resmi kampus','2026-09-30 14:52:54'),(11,'officer_name','ZOELFADHLI, S.Kom','document','Nama lengkap beserta gelar pejabat penandatangan dokumen alumni','2026-09-30 16:04:06'),(12,'officer_position','Kepala Bagian Kemahasiswaan dan Alumni','document','Jabatan resmi penandatangan dokumen data alumni','2026-09-30 16:04:06'),(13,'officer_nip','-','document','NIP / NIDN pejabat penandatangan (opsional)','2026-09-30 16:04:06');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_admin`
--

DROP TABLE IF EXISTS `tbl_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_admin`
--

LOCK TABLES `tbl_admin` WRITE;
/*!40000 ALTER TABLE `tbl_admin` DISABLE KEYS */;
INSERT INTO `tbl_admin` VALUES (1,'admin','$2y$10$89b9hGveXG038F3Qk9qKKePloN8O6A9YgY6nUoWeu3M/F0yDymGOC');
/*!40000 ALTER TABLE `tbl_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_siswa`
--

DROP TABLE IF EXISTS `tbl_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_siswa` (
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(15) NOT NULL,
  PRIMARY KEY (`nis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_siswa`
--

LOCK TABLES `tbl_siswa` WRITE;
/*!40000 ALTER TABLE `tbl_siswa` DISABLE KEYS */;
/*!40000 ALTER TABLE `tbl_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tracer_study`
--

DROP TABLE IF EXISTS `tracer_study`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tracer_study` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `perusahaan` varchar(100) DEFAULT NULL,
  `posisi` varchar(100) DEFAULT NULL,
  `alamat_pekerjaan` text DEFAULT NULL,
  `gaji` varchar(50) DEFAULT NULL,
  `mulai_kerja` date DEFAULT NULL,
  `universitas` varchar(100) DEFAULT NULL,
  `program_studi` varchar(100) DEFAULT NULL,
  `jenjang` varchar(20) DEFAULT NULL,
  `nama_usaha` varchar(100) DEFAULT NULL,
  `bidang_usaha` varchar(100) DEFAULT NULL,
  `alamat_usaha` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `studi_lanjut` varchar(10) DEFAULT 'tidak',
  `alasan_tidak_studi` varchar(255) DEFAULT NULL,
  `tahun_masuk_studi` varchar(10) DEFAULT NULL,
  `masa_tunggu` varchar(50) DEFAULT '- Bulan',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_tracer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tracer_study`
--

LOCK TABLES `tracer_study` WRITE;
/*!40000 ALTER TABLE `tracer_study` DISABLE KEYS */;
INSERT INTO `tracer_study` VALUES (1,1,'bekerja','PT Riau Digital Solusindo','IT Software Engineer','Pekanbaru, Riau','Rp 5.000.000 - 10.000.000','2016-01-15',NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-30 14:26:13','tidak','Fokus pada pengembangan karir profesional',NULL,'3 Bulan'),(2,3,'bekerja','pt hitam','manager',NULL,'> Rp 10.000.000','2024-02-21',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-22 06:56:37','tidak',NULL,NULL,'- Bulan'),(3,5,'kuliah',NULL,NULL,NULL,NULL,NULL,'universitas ngawi ','teknik mesin','S1',NULL,NULL,NULL,'2026-07-22 07:05:27','tidak',NULL,NULL,'- Bulan'),(4,13,'kuliah',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-08-10 07:21:38','tidak',NULL,NULL,'- Bulan'),(5,14,'kuliah',NULL,NULL,NULL,NULL,NULL,'universitas indonesia','teknik informatika','S1',NULL,NULL,NULL,'2026-08-11 10:28:21','tidak',NULL,NULL,'- Bulan'),(6,15,'bekerja','jkt48','member','fx sudirman',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-08-11 10:35:10','tidak',NULL,NULL,'- Bulan'),(7,16,'wirausaha',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Barbershop rusdi','Cutting','Jn.muani barat','2026-08-11 10:43:37','tidak',NULL,NULL,'- Bulan'),(8,17,'bekerja','pt sffff','manager','jln isekai',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-08-18 08:09:40','tidak',NULL,NULL,'- Bulan');
/*!40000 ALTER TABLE `tracer_study` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `recovery_email` varchar(255) DEFAULT NULL,
  `privacy_phone` tinyint(1) NOT NULL DEFAULT 1,
  `privacy_email` tinyint(1) NOT NULL DEFAULT 1,
  `privacy_social` tinyint(1) NOT NULL DEFAULT 1,
  `notif_email_job` tinyint(1) NOT NULL DEFAULT 1,
  `notif_email_forum` tinyint(1) NOT NULL DEFAULT 1,
  `notif_system_sound` tinyint(1) NOT NULL DEFAULT 1,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `program` varchar(100) DEFAULT 'Teknik Informatika',
  `angkatan` int(11) DEFAULT 2020,
  `tahun_lulus` int(11) DEFAULT 2023,
  `status_alumni` varchar(50) DEFAULT 'Bekerja',
  `avatar` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','alumni') DEFAULT 'alumni',
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `asal_sekolah` varchar(150) DEFAULT NULL,
  `password_plain` varchar(255) DEFAULT NULL,
  `nik` varchar(30) DEFAULT '0',
  `ipk` varchar(10) DEFAULT '-',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_user_status` (`status_alumni`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'fikri','$2y$10$oAwBBT5EdO5WzKU7zr6zWuAM8W8prs5RCLZu2AMS42TFmSx4iVqT.','ZULFADHLI, S.Kom.','zoelfadli.18@gmail.com',NULL,1,1,1,1,1,1,'085265866671','Jl. HR. Soebrantas No. 25, Pekanbaru - Riau','Sistem Informasi',2013,2015,'Bekerja','https://images.pexels.com/photos/5675489/pexels-photo-5675489.jpeg?auto=compress&cs=tinysrgb&w=400','1988-08-01',NULL,NULL,'2026-07-16 13:41:41','alumni',0,NULL,'Pekanbaru',NULL,NULL,'SMAN 1 Pekanbaru',NULL,'14710819880001','3.65'),(2,'admin','$2y$10$pjM6DGSoRMs4On2jpIvGDuOCPd.X05ecpdoYl8Pgzqkx06YMT1SPe','Administrator','admin@alumni.lp3i.ac.id',NULL,1,1,1,1,1,1,NULL,NULL,'Teknik Informatika',2020,2023,'Bekerja',NULL,NULL,NULL,NULL,'2026-07-17 07:03:00','admin',0,NULL,NULL,NULL,NULL,NULL,NULL,'0','-'),(3,'rusdi','$2y$10$iR2A164KJ0aMLYyvTRKT/uMEl8Ic9yfO0dM6YThK7mVjR4ancVvtG','rusdi','rusdi@gmail.com',NULL,1,1,1,1,1,1,'0812-3456-7890','Jl. Merdeka No. 10, Bandung, Jawa Barat','Komputerisasi Akuntansi',2020,2023,'Bekerja','uploads/avatar_3_1784878463.png','2001-07-25','https://linkedin.com/in/mfikri','','2026-07-17 07:04:09','alumni',2,NULL,'jakarta','','','sma 01 jakarta','Rusdi123#','0','-'),(4,'yrr','$2y$10$hzCWdZs.YLTTgqrsFqkxyuScBfKV5e1rB71a5HpREMX5lfcuMLEaa','Yori amanda','yoriamanda0@gmail.com',NULL,1,1,1,1,1,1,NULL,NULL,'Manajemen Informatika',2020,2023,'Bekerja',NULL,NULL,NULL,NULL,'2026-07-17 17:06:55','alumni',1,NULL,NULL,NULL,NULL,NULL,NULL,'0','-'),(5,'budi','$2y$10$da2yTFgOs.NV7d83VmhpuufBZGGEU2WsEomuZdc32N2P3hupye0De','budi','budi@gmail.com',NULL,1,1,1,1,1,1,NULL,NULL,'Manajemen Informatika',2024,2026,'Kuliah Lanjut','uploads/avatar_5_1784703910.png',NULL,NULL,NULL,'2026-07-22 07:04:48','alumni',0,NULL,NULL,NULL,NULL,NULL,'Budi123','0','-'),(6,'ebil','$2y$10$8co6UHhCWcM2P.XKFlypOOPYu86qhqifhCSLFhSQyf82wguBSha5e','ebil','ebil@gmail.com',NULL,1,1,1,1,1,1,NULL,NULL,'Manajemen Informatika',2024,2026,'Bekerja',NULL,NULL,NULL,NULL,'2026-07-28 08:27:34','alumni',0,NULL,NULL,NULL,NULL,NULL,'Ebil123#','0','-'),(7,'zoel','$2y$10$H1iR.x8MSYYISKvzjNuF7e6Z2Nfz62oOXTZ/SBXXuRmWBNCI0xeo6','Zul','poltekpku@gmail.com',NULL,1,1,1,1,1,1,NULL,NULL,'Administrasi Bisnis',2022,2024,'Bekerja',NULL,NULL,NULL,NULL,'2026-07-29 07:00:43','alumni',0,NULL,NULL,NULL,NULL,NULL,'Pekan@123','0','-'),(8,'amba','$2y$10$t3h8n3WHr9Q8ACRKMlY3r.gGwlHu7UKjT5ZijhC3CCy4A8BfC1.2O','ambatukam','amba@gmail.com',NULL,1,1,1,1,1,1,'083186631413',NULL,'Administrasi Bisnis',2024,2026,'Bekerja',NULL,NULL,NULL,NULL,'2026-08-10 02:09:07','alumni',0,NULL,NULL,NULL,NULL,NULL,'Ambatukam12#','0','-'),(9,'ironi','$2y$10$kgK/IokKDk3vcoeVA8enpuO8u41pi2TptBRRRLgAZetimxH.nfj2u','ironi saputra','ironi@gmail.com',NULL,1,1,1,1,1,1,'08282828284923','jln.jawir','Hubungan Masyarakat',2024,2026,'Bekerja',NULL,'1999-07-14',NULL,NULL,'2026-08-10 02:30:06','alumni',0,NULL,'isekai',NULL,NULL,NULL,'Ironi123#','0','-'),(10,'gita','$2y$10$mQWT.7o/x./7tvUJNUJkr.4SEaTePHD6ZEf3R0lvI3U2fTa6vuPIW','Gita Sekar Andarini','gita@gmail.com',NULL,1,1,1,1,1,1,'0838537638483','fx sudirman','Komputerisasi Akuntansi',2024,2026,'Bekerja','uploads/avatar_10_1786348312.jpg','2001-07-18',NULL,NULL,'2026-08-10 05:13:00','alumni',0,NULL,'jakarta',NULL,NULL,NULL,'Gitasekar12#','0','-'),(11,'indah','$2y$10$hwpuDKR4SMwjMgrWli1xq.uAjdCWTTEzujFXp5FjBTtj7GqOxrh0q','indah cahya nabila','indah@gmail.com',NULL,1,1,1,1,1,1,'083847857344','menteng','Hubungan Masyarakat',2019,2021,'Bekerja',NULL,'2001-07-23',NULL,NULL,'2026-08-10 07:06:59','alumni',0,NULL,'jambi',NULL,NULL,'sman 01 jambi','Indahcahya12#','0','-'),(12,'oniel','$2y$10$gpSFHqJICVENuot1pWzcien3icp6DZOpeMXpcu9ZGryERcMmYwv3a','cornelia syafa vanisa','oniel@gmail.com',NULL,1,1,1,1,1,1,'087385353545','fx sudirman','Administrasi Bisnis',2021,2023,'Bekerja',NULL,'2001-07-23',NULL,NULL,'2026-08-10 07:11:48','alumni',0,NULL,'jakarta',NULL,NULL,'sman 01 jakarta','Gitasekar12#','0','-'),(13,'olla','$2y$10$e1grxyr3gUIQapsS2YHIKOsINYqqrS5zbyfah6YMHrB9VM/fd/Z02','febriolla sinambella','olla@gmail.com',NULL,1,1,1,1,1,1,'08728472834','tanggerang','Hubungan Masyarakat',2023,2025,'Kuliah Lanjut',NULL,'2005-08-07',NULL,NULL,'2026-08-10 07:21:38','alumni',0,NULL,'jakarta',NULL,NULL,'sman 02 jakarta','Olla123#','0','-'),(14,'muthe','$2y$10$Y4T6THAWUH.RQRsJnJz.uOnIdF8mHsGQPshtQfMKfRQ/ggxHiI4be','mutiara azzahra','muthe@gmail.com',NULL,1,1,1,1,1,1,'08677382372837','fx sudirman','Manajemen Informatika',2024,2026,'Kuliah Lanjut',NULL,'2004-11-10',NULL,NULL,'2026-08-11 10:28:21','alumni',0,NULL,'jakarta',NULL,NULL,'sman 02 jakarta','Muthe12#','0','-'),(15,'eli','$2y$10$znH/KFbWlpIjVHKaaqabnO1DhCo5pqj5.c6Ea4vsY8sp35K9tdAqK','helisma putri','eli@gmail.com',NULL,1,1,1,1,1,1,'083833838383','jln.icikiwir','Administrasi Bisnis',2021,2023,'Bekerja',NULL,'2000-06-14',NULL,NULL,'2026-08-11 10:35:10','alumni',0,NULL,'bandung',NULL,NULL,'sman 01 jbandung','Helisma12#','0','-'),(16,'imut','$2y$10$kksuuL5/sOP1SB2xrFunqeAilt3dAHegRCtsR4.nYFCxnRO7VzvMi','Si imut','imut@gmail.com',NULL,1,1,1,1,1,1,'0813167644616','Ngawi','Manajemen Informatika',2021,2023,'Wirausaha',NULL,'1994-08-20',NULL,NULL,'2026-08-11 10:43:37','alumni',0,NULL,'Ngawi',NULL,NULL,'Smk 12 ngawi','Siimut12#','0','-'),(17,'abdul','$2y$10$OubOiWtCbPZDEgd84rR.Uedqv2eK0nmaI562DKfgsfrFSoGVGstBO','abdullah','abdul@gmail.com',NULL,1,1,1,1,1,1,'093884494994','jln noname','Manajemen Informatika',2024,2026,'Bekerja',NULL,'2004-11-24',NULL,NULL,'2026-08-18 08:09:40','alumni',0,NULL,'pekanbaru',NULL,NULL,'sma bjirr','Abdul12#','0','-');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'alumni_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-01  7:36:25
