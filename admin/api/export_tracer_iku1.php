<?php
/**
 * Admin API - Export Tracer Study IKU-1 Kemendikbudristek (Excel / CSV)
 * Standar format pelaporan penelusuran lulusan perguruan tinggi Dikti
 */

require_once dirname(dirname(__DIR__)) . '/admin/check_auth.php';
require_once dirname(dirname(__DIR__)) . '/config/Database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Akses ditolak: Khusus Administrator.");
}

$db = \Config\Database::getConnection();

$filterAngkatan = $_GET['angkatan'] ?? '';
$filterProgram  = $_GET['program'] ?? '';
$filterStatus   = $_GET['status'] ?? '';

$query = "SELECT 
            u.`id`, u.`username` AS nim, u.`name`, u.`nik`, u.`program`, u.`angkatan`, u.`tahun_lulus`, 
            u.`phone`, u.`email`,
            t.`status` AS tracer_status, t.`perusahaan`, t.`posisi`, t.`gaji`, t.`mulai_kerja`,
            t.`universitas`, t.`program_studi` AS prodi_lanjut, t.`jenjang`,
            t.`nama_usaha`, t.`bidang_usaha`, t.`updated_at` AS tracer_updated_at,
            q.`relevansi_pekerjaan`, q.`kepuasan_kurikulum`, q.`kepuasan_fasilitas`, q.`kemudahan_kerja`
          FROM `users` u
          LEFT JOIN `tracer_study` t ON u.id = t.user_id
          LEFT JOIN `questionnaires` q ON u.id = q.user_id
          WHERE u.`role` = 'alumni'";
$params = [];

if ($filterAngkatan !== '') {
    $query .= " AND u.`angkatan` = ?";
    $params[] = $filterAngkatan;
}
if ($filterProgram !== '') {
    $query .= " AND u.`program` = ?";
    $params[] = $filterProgram;
}
if ($filterStatus !== '') {
    if ($filterStatus === 'belum_isi') {
        $query .= " AND t.`status` IS NULL";
    } else {
        $query .= " AND t.`status` = ?";
        $params[] = $filterStatus;
    }
}

$query .= " ORDER BY u.`tahun_lulus` DESC, u.`name` ASC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Log Audit
if (function_exists('writeSystemLog')) {
    writeSystemLog("Export IKU-1", "Admin mengunduh data ekspor Tracer Study IKU-1 Kemendikbudristek (" . count($rows) . " data)");
}

$filename = 'Tracer_Study_IKU1_Kemendikbud_' . date('Ymd_His') . '.csv';

// Output CSV with UTF-8 BOM so Excel opens indonesian characters properly
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// UTF-8 BOM
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Header columns (Standar Pelaporan IKU-1 Dikti)
fputcsv($output, [
    'NO',
    'NIM',
    'NAMA MAHASISWA',
    'NIK',
    'PROGRAM STUDI',
    'ANGKATAN',
    'TAHUN LULUS',
    'NO HP / WHATSAPP',
    'EMAIL',
    'STATUS IKU-1',
    'NAMA INSTANSI / KAMPUS / USAHA',
    'POSISI / PRODI LANJUT / BIDANG USAHA',
    'RENTANG GAJI / PENDAPATAN',
    'RELEVANSI DENGAN BIDANG STUDI (SKALA 1-5)',
    'KEPUASAN KURIKULUM (SKALA 1-5)',
    'KEPUASAN FASILITAS (SKALA 1-5)',
    'KEMUDAHAN MENDAPAT KERJA',
    'STATUS PENGISIAN',
    'TANGGAL PEMBARUAN'
], ';');

$no = 1;
foreach ($rows as $r) {
    $tracerStatus = $r['tracer_status'];
    $statusText = 'Belum Mengisi';
    $instansi = '-';
    $posisi = '-';
    $gaji = '-';

    if ($tracerStatus === 'bekerja') {
        $statusText = 'Bekerja (IKU-1)';
        $instansi = $r['perusahaan'] ?: '-';
        $posisi = $r['posisi'] ?: '-';
        $gaji = $r['gaji'] ?: '-';
    } elseif ($tracerStatus === 'kuliah') {
        $statusText = 'Melanjutkan Studi (IKU-1)';
        $instansi = $r['universitas'] ?: '-';
        $posisi = ($r['prodi_lanjut'] ? $r['prodi_lanjut'] . ' (' . ($r['jenjang'] ?? 'S1/S2') . ')' : '-');
        $gaji = 'Tidak Berpenghasilan / Studi';
    } elseif ($tracerStatus === 'wirausaha') {
        $statusText = 'Wirausaha Mandiri (IKU-1)';
        $instansi = $r['nama_usaha'] ?: '-';
        $posisi = $r['bidang_usaha'] ?: '-';
        $gaji = '-';
    }

    fputcsv($output, [
        $no++,
        $r['nim'],
        $r['name'],
        $r['nik'] ? "'" . $r['nik'] : '-', // prevent scientific notation in Excel
        $r['program'],
        $r['angkatan'],
        $r['tahun_lulus'],
        $r['phone'] ? "'" . $r['phone'] : '-',
        $r['email'],
        $statusText,
        $instansi,
        $posisi,
        $gaji,
        $r['relevansi_pekerjaan'] ?? '-',
        $r['kepuasan_kurikulum'] ?? '-',
        $r['kepuasan_fasilitas'] ?? '-',
        $r['kemudahan_kerja'] ?? '-',
        $tracerStatus ? 'Sudah Mengisi' : 'Belum Mengisi',
        $r['tracer_updated_at'] ? date('d-m-Y H:i', strtotime($r['tracer_updated_at'])) : '-'
    ], ';');
}

fclose($output);
exit;
