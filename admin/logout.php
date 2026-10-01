<?php
/**
 * Admin Portal - Logout
 */

require_once dirname(__DIR__) . '/config/session.php';
startAppSession();
$_SESSION = [];
session_destroy();

header("Location: ../home.php");
exit;
