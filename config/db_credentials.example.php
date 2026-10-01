<?php
/**
 * ╔═══════════════════════════════════════╗
 * ║   KONFIGURASI DATABASE UNTUK HOSTING  ║
 * ╚═══════════════════════════════════════╝
 *
 * Ganti 4 nilai di bawah ini dengan informasi
 * dari cPanel hosting kamu sebelum di-upload.
 *
 * Lihat: Panduan Deploy → Langkah 5
 */

// ─── GANTI BAGIAN INI SAAT UPLOAD KE HOSTING ────────────────
define('DB_HOST',   'localhost');           // biasanya tetap 'localhost'
define('DB_USER',   'uXXXXX_user');        // username database dari cPanel
define('DB_PASS',   'IsiPasswordDBKamu');  // password database dari cPanel
define('DB_NAME',   'uXXXXX_alumni_db');   // nama database dari cPanel
// ─────────────────────────────────────────────────────────────

/*
 * CARA PAKAI:
 * 1. Edit file di atas sesuai data hosting kamu
 * 2. Di config/Database.php, ubah kredensial menjadi:
 *
 *    private static string $host   = DB_HOST;
 *    private static string $user   = DB_USER;
 *    private static string $pass   = DB_PASS;
 *    private static string $dbname = DB_NAME;
 *
 * 3. Include file ini di Database.php:
 *    require_once __DIR__ . '/db_credentials.php';
 */
