<?php
date_default_timezone_set('Asia/Jakarta');

function startAppSession(): void {
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    // Set secure cookie params before session start
    $isSecure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    $sessionPath = dirname(__DIR__) . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0755, true);
    }
    if (!is_writable($sessionPath)) {
        $sessionPath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'alumni_sessions';
        if (!is_dir($sessionPath)) {
            @mkdir($sessionPath, 0755, true);
        }
    }
    if (is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }

    session_start();

    // Session Timeout check (30 minutes = 1800 seconds)
    $timeout = 1800; 
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        // Session expired - clear and destroy
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        // Redirect to login page if not API request and not on public pages
        $isApi = (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false);
        $isPublic = (strpos($_SERVER['SCRIPT_NAME'] ?? '', 'login.php') !== false) || 
                    (strpos($_SERVER['SCRIPT_NAME'] ?? '', 'register.php') !== false) || 
                    (strpos($_SERVER['SCRIPT_NAME'] ?? '', 'home.php') !== false);

        if (!$isPublic && !$isApi && !isset($_SESSION['user_id']) && !isset($_SESSION['admin_logged_in'])) {
            $loginUrl = (strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/') !== false) ? '../login.php' : 'login.php';
            header("Location: $loginUrl");
            exit;
        }
    }
    $_SESSION['last_activity'] = time(); // update last activity time stamp
    
    // Set Security & Cache-Control Headers
    if (!headers_sent()) {
        // Prevent aggressive browser caching on dynamic pages
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        header("X-Content-Type-Options: nosniff");
        header("X-Frame-Options: SAMEORIGIN");
        header("X-XSS-Protection: 1; mode=block");
        header("Referrer-Policy: strict-origin-when-cross-origin");
        
        $csp = "Content-Security-Policy: default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://unpkg.com; " .
               "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://unpkg.com; " .
               "font-src 'self' https://cdn.jsdelivr.net https://fonts.gstatic.com; " .
               "img-src 'self' data: https://images.pexels.com https://ui-avatars.com; " .
               "connect-src 'self' https://cdn.jsdelivr.net https://fonts.googleapis.com https://fonts.gstatic.com; " .
               "frame-ancestors 'none';";
        header($csp);
    }
}

// ── CSRF Protection Helper ───────────────────────────────────────────

function generateCsrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) {
        startAppSession();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken(?string $token): bool {
    if (session_status() === PHP_SESSION_NONE) {
        startAppSession();
    }
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function getCsrfTokenInput(): string {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

function verifyCsrfOrDie(): void {
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    // If not found in POST/GET, check custom headers (e.g. for AJAX calls)
    if (empty($token) && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    }
    if (!validateCsrfToken($token)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode(['success' => false, 'message' => 'Error: Validasi CSRF gagal. Request ditolak.']));
    }
}

// ── Audit Log Utility ────────────────────────────────────────────────

function writeSystemLog(string $activity, string $details = '', ?int $dataId = null): void {
    $userId = $_SESSION['username'] ?? $_SESSION['admin_username'] ?? 'guest';
    $role = $_SESSION['role'] ?? (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] ? 'admin' : 'guest');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');
    
    $logDir = dirname(__DIR__) . '/storage/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    // Protect logs directory
    $htaccessFile = $logDir . '/.htaccess';
    if (!file_exists($htaccessFile)) {
        @file_put_contents($htaccessFile, "Deny from all\n");
    }
    
    $targetIdStr = $dataId !== null ? " [TargetID: $dataId]" : "";
    $logMessage = "[$timestamp] [IP: $ip] [User: $userId] [Role: $role] [Action: $activity]$targetIdStr - $details" . PHP_EOL;
    @file_put_contents($logDir . '/system.log', $logMessage, FILE_APPEND);
}

