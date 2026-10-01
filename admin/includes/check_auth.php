<?php
/**
 * Admin Portal - Authentication Check
 * Include this file at the top of every admin page
 */
require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    writeSystemLog("Unauthorized Access Attempt", "Non-admin tried accessing admin pages");
    header("Location: login.php");
    exit;
}
