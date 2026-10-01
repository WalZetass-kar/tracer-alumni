# 🎓 Alumni Portal - LP3I Pekanbaru

Portal Alumni LP3I Pekanbaru adalah aplikasi web interaktif berbasis **PHP (Native PDO)**, **MySQL**, dan **Bootstrap 5** yang dirancang untuk mengelola data alumni, menyebarkan informasi berita, mempublikasikan lowongan pekerjaan, melakukan pelacakan alumni (*Tracer Study*), kuesioner dinamis, serta forum diskusi alumni.

---

## 🎨 Fitur Utama & Keunggulan

### 1. 👥 Multi-Role (Alumni & Admin)
*   **Alumni Portal**: Dashboard personal, profil interaktif, tracer study, kuesioner dinamis, pencarian lowongan kerja & berita terbaru, dan forum diskusi.
*   **Admin Portal**: Visualisasi data analitik grafis, manajemen alumni, manajemen berita & lowongan kerja, pengelolaan kuesioner, moderasi forum diskusi, serta ekspor laporan Excel/PDF.

### 2. ⚡ Single Page Application (SPA) - Alumni Dashboard
Dashboard alumni berjalan dengan arsitektur SPA yang mulus menggunakan Vanilla JavaScript dan Bootstrap 5:
*   Navigasi tab instan tanpa reload halaman (*Zero Latency*).
*   Formulir interaktif asinkronus (Tracer, Kuesioner, Profil, Forum) menggunakan API berbasis `Fetch`.

### 3. 💬 Forum Diskusi Interaktif & Nested Replies
*   Alumni dapat berdiskusi dengan filter kategori cepat (Umum, Karir, Akademik, Network, dll.) dan fitur *Search Debounce* real-time.
*   Mendukung fitur menyukai (*likes*), penghitungan *views*, serta **balasan komentar berjenjang** (*nested replies*) dengan indikator membalas.
*   Admin memiliki hak kontrol penuh (Menghapus diskusi/balasan tidak pantas, mengunci thread, atau menempelkan thread penting ke paling atas/*pin*).

### 🔔 4. Sistem Notifikasi Real-Time Dinamis
*   Badge angka notifikasi diperbarui secara asinkronus (setiap 30 detik).
*   Notifikasi dikirimkan otomatis ketika admin menambah Berita/Lowongan baru, atau ketika alumni lain membalas diskusi Anda.
*   Mengklik notifikasi langsung mengarahkan pengguna secara otomatis ke halaman & modal detail yang relevan.

### 📊 5. Analitik & Laporan Interaktif (Admin)
*   Visualisasi grafik batang dan donat interaktif (Chart.js) untuk status alumni (bekerja/kuliah/wirausaha) dan persebaran angkatan.
*   Ekspor data rekapitulasi alumni secara langsung ke format Excel dan PDF sekali klik.

### 🛡️ 6. Keamanan & Optimasi Produksi
*   Implementasi file konfigurasi keamanan [`.htaccess`](file:///.htaccess) untuk menyembunyikan error PHP, mencegah *directory listing*, memblokir akses langsung ke folder sensitif (`config`, `models`, `database`), dan mengaktifkan optimasi cache browser.
*   Koneksi database aman dengan **PDO Prepared Statements** untuk mencegah eksploitasi SQL Injection.

---

## 💻 Tech Stack

*   **Backend**: PHP 8+ (Object Oriented & Native PDO)
*   **Database**: MySQL / MariaDB (Auto-Provisioning & Auto-Seed)
*   **Frontend**: HTML5, CSS3, Bootstrap v5.3.2, Bootstrap Icons CDN, Chart.js, let's-encrypt SSL
*   **UI/UX Theme**: Premium Dark Blue Palette (`#1e3a8a` / `#0f2460`)

---

## 🚀 Langkah Instalasi Lokal (XAMPP/Laragon)

### 1. Clone atau Salin Project
Pindahkan folder project `alumni` ke dalam folder root server lokal Anda:
*   **XAMPP**: `C:\xampp\htdocs\alumni\` atau `D:\xampp\htdocs\alumni\`
*   **Laragon**: `C:\laragon\www\alumni\`

### 2. Nyalakan MySQL & Apache
Buka XAMPP/Laragon Control Panel, kemudian nyalakan modul **Apache** dan **MySQL**.

### 3. Konfigurasi Database
Sistem ini menggunakan **Auto-Provisioning**. Anda tidak perlu membuat tabel secara manual:
1.  Buka berkas `config/Database.php`.
2.  Sesuaikan kredensial server lokal Anda (secara default diset Host: `localhost`, User: `root`, Pass: ``, DBName: `alumni_db`).
3.  Buka browser Anda dan akses `http://localhost/alumni/`.
4.  Database `alumni_db` beserta seluruh tabel dan data uji coba (seeder) akan **dibuat secara otomatis**.

### 🔑 Akun Uji Coba Default
| Role | Username | Password | Keterangan |
|---|---|---|---|
| **Alumni** | `fikri` | `123456` | Akun M Fikri (Alumni) |
| **Admin** | `admin` | `admin123` | Administrator Utama |

---

## 🌐 Cara Deploy ke Hosting Online

1.  **Export Database**: Buka `http://localhost/phpmyadmin`, pilih `alumni_db` lalu klik **Export** untuk mendapatkan file SQL.
2.  **Buat DB Hosting**: Masuk ke cPanel hosting Anda, buat database & user baru melalui menu **MySQL Databases**.
3.  **Import Database**: Masuk ke **phpMyAdmin** hosting, pilih database baru tersebut, dan import file SQL tadi.
4.  **Ubah Kredensial**:
    *   Ubah file `config/Database.php` dengan detail database cPanel Anda.
    *   *(Opsional)* Anda dapat menyalin file `config/db_credentials.example.php` menjadi `config/db_credentials.php` untuk menampung kredensial luar.
5.  **Upload File**: Kompres semua folder project (kecuali `.git`) menjadi file `.zip` lalu upload ke folder `public_html` hosting menggunakan File Manager, kemudian ekstrak.
6.  **Atur Folder Permission**: Klik kanan folder `uploads/` dan `storage/` di cPanel File Manager, ubah hak akses (permission) menjadi **755** atau **777** agar PHP bisa mengupload gambar.

*Panduan deploy lebih lengkap dan instruksi keamanan dapat dibaca di berkas:* [panduan_deploy_online.md](file:///C:/Users/lp3i2/.gemini/antigravity/brain/39f6bc30-3dd8-434f-b207-a819902c3dd8/panduan_deploy_online.md)

---

## 📂 Struktur Folder
```text
alumni/
├── admin/               # Halaman portal administrator (Dashboard, Berita, Lowongan, Kuesioner, Laporan)
├── api/                 # Endpoint REST API (save_tracer, save_questionnaire, forum, notifications)
├── assets/              # Aset gambar, logo, dan ikon pendukung
├── config/              # Konfigurasi koneksi database, sesi pengguna, dan template kredensial
├── controllers/         # Logika autentikasi dan otorisasi sesi
├── database/            # Skema skrip database SQL awal
├── includes/            # Template global frontend alumni (Header & Footer SPA)
├── models/              # Kelas Model Database (User, News, Job, Tracer, Questionnaire, Forum, Notification)
├── storage/             # Folder penyimpanan file session internal
├── uploads/             # Folder penyimpanan berkas upload (Avatar, Berita, Lowongan)
├── views/               # File tampilan konten dashboard alumni (SPA sections)
├── .htaccess            # Konfigurasi keamanan direktori web Apache
├── index.php            # Entrypoint utama dashboard alumni
├── login.php            # Halaman login multi-role
├── register.php         # Halaman pendaftaran alumni baru
└── README.md            # Dokumentasi utama project
```

---
LP3I Pekanbaru - Pengelolaan Hubungan & Jejaring Alumni.
