<?php
/**
 * Admin API - Export Alumni to Excel (CSV)
 */

require_once dirname(__DIR__, 2) . '/config/session.php';
startAppSession();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once dirname(__DIR__, 2) . '/config/Database.php';

$db = \Config\Database::getConnection();

$filterAngkatan = $_GET['angkatan'] ?? '';
$filterProgram = $_GET['program'] ?? '';
$filterStatus = $_GET['status'] ?? '';

$query = "SELECT u.`id`, u.`username`, u.`name`, u.`email`, u.`phone`, u.`address`, u.`program`, u.`angkatan`, u.`tahun_lulus`, u.`status_alumni`, u.`created_at`, t.`status` AS tracer_status
          FROM `users` u
          LEFT JOIN `tracer_study` t ON u.id = t.user_id
          WHERE 1=1";
$params = [];

if ($filterAngkatan) {
    $query .= " AND u.angkatan = ?";
    $params[] = $filterAngkatan;
}
if ($filterProgram) {
    $query .= " AND u.program = ?";
    $params[] = $filterProgram;
}
if ($filterStatus) {
    $query .= " AND t.status = ?";
    $params[] = $filterStatus;
}
$query .= " ORDER BY u.`created_at` DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$alumni = $stmt->fetchAll();

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="data_alumni_' . date('Y-m-d') . '.csv"');

// Output CSV
$output = fopen('php://output', 'w');

// Header row
fputcsv($output, ['ID', 'Username', 'Nama', 'Email', 'Phone', 'Alamat', 'Program', 'Angkatan', 'Tahun Lulus', 'Status Alumni', 'Status Tracer', 'Tanggal Daftar']);

// Data rows
foreach ($alumni as $alum) {
    fputcsv($output, [
        $alum['id'],
        $alum['username'],
        $alum['name'],
        $alum['email'],
        $alum['phone'],
        $alum['address'],
        $alum['program'],
        $alum['angkatan'],
        $alum['tahun_lulus'],
        $alum['status_alumni'],
        $alum['tracer_status'] ?? 'Belum Mengisi',
        $alum['created_at']
    ]);
}

fclose($output);
exit;
