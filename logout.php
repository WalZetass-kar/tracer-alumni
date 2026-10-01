<?php
/**
 * Alumni Portal - Logout Action Script
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/controllers/AuthController.php';

use Controllers\AuthController;

$authController = new AuthController();
$authController->logout();

header("Location: home.php");
exit;
