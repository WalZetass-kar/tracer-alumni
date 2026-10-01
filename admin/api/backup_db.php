<?php
/**
 * Admin Portal - Secure Database Backup exporter
 * Generates and downloads SQL dump. Restricted to Admin role.
 */

require_once dirname(dirname(__DIR__)) . '/admin/check_auth.php';
require_once dirname(dirname(__DIR__)) . '/config/Database.php';

// Access is restricted to Admin only (already enforced by check_auth.php, but double checking)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Forbidden: Admin access required.");
}

try {
    $db = \Config\Database::getConnection();
    
    // Retrieve all tables
    $tables = [];
    $result = $db->query("SHOW TABLES");
    while ($row = $result->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
    
    $sqlDump = "-- ═══════════════════════════════════════════════════════════════\n";
    $sqlDump .= "-- Alumni Portal LP3I Pekanbaru - Automatic DB Backup\n";
    $sqlDump .= "-- Exported on: " . date('Y-m-d H:i:s') . "\n";
    $sqlDump .= "-- ═══════════════════════════════════════════════════════════════\n\n";
    
    $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
    
    foreach ($tables as $table) {
        // Table schema
        $sqlDump .= "-- ---------------------------------------------------------\n";
        $sqlDump .= "-- Table structure for table `$table`\n";
        $sqlDump .= "-- ---------------------------------------------------------\n";
        $sqlDump .= "DROP TABLE IF EXISTS `$table`;\n";
        
        $createTableStmt = $db->query("SHOW CREATE TABLE `$table`")->fetch();
        $sqlDump .= $createTableStmt['Create Table'] . ";\n\n";
        
        // Table data
        $sqlDump .= "-- Dump data for table `$table`\n";
        $rows = $db->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($rows)) {
            $insertQuery = "INSERT INTO `$table` (";
            $columns = array_keys($rows[0]);
            $insertQuery .= implode(', ', array_map(fn($col) => "`$col`", $columns)) . ") VALUES \n";
            
            $valuesList = [];
            foreach ($rows as $row) {
                $escapedValues = [];
                foreach ($columns as $col) {
                    $val = $row[$col];
                    if ($val === null) {
                        $escapedValues[] = "NULL";
                    } elseif (is_int($val) || is_float($val)) {
                        $escapedValues[] = $val;
                    } else {
                        $escapedValues[] = $db->quote($val);
                    }
                }
                $valuesList[] = "(" . implode(', ', $escapedValues) . ")";
            }
            $insertQuery .= implode(",\n", $valuesList) . ";\n\n";
            $sqlDump .= $insertQuery;
        } else {
            $sqlDump .= "-- (No data to insert)\n\n";
        }
    }
    
    $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";
    
    // Audit Logging
    writeSystemLog("Backup Database", "Admin downloaded SQL database backup dump");
    
    // Send file to browser
    $fileName = 'alumni_db_backup_' . date('Ymd_His') . '_' . uniqid() . '.sql';
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Content-Length: ' . strlen($sqlDump));
    
    echo $sqlDump;
    exit;

} catch (Exception $e) {
    error_log("Database backup error: " . $e->getMessage());
    http_response_code(500);
    die("Gagal mengekspor database. Terjadi kesalahan internal.");
}
