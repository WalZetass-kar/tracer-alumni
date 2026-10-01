<?php
/**
 * Admin Portal - Authentication Check
 * Include this file at the top of every admin page
 */
require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

// If user is logged in as alumni, redirect them away to their alumni dashboard
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'alumni') {
    writeSystemLog("Unauthorized Access Attempt", "Alumni attempted accessing admin panel: " . ($_SESSION['username'] ?? 'unknown'));
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
    writeSystemLog("Unauthorized Access Attempt", "Non-admin tried accessing admin pages");
    header("Location: login.php");
    exit;
}
