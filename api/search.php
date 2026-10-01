<?php
/**
 * API - Search Handler (Regular + AI Semantic Search)
 * 
 * Method GET  → regular LIKE search (auto-complete / quick results)
 * Method POST → AI Semantic Search (via Python service) or fallback LIKE
 */

ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

if (!isset($_SESSION['user_id'])) {
    ob_end_clean();
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi kedaluwarsa. Silakan login kembali.']);
    exit;
}

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/NewsModel.php';
require_once dirname(__DIR__) . '/models/JobModel.php';
require_once dirname(__DIR__) . '/controllers/SearchController.php';

use Controllers\SearchController;

// ── GET: Regular Quick Search ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query  = $_GET['query'] ?? $_GET['q'] ?? '';
    $search = new SearchController();
    $result = $search->search($query);
    ob_end_clean();
    echo json_encode($result);
    exit;
}

// ── POST: AI Semantic Search ───────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true);
    $query = trim($body['query'] ?? '');
    $searchType = $body['type'] ?? 'jobs';  // 'jobs', 'news'

    if (empty($query)) {
        ob_end_clean();
        echo json_encode(['results' => [], 'ai_search' => false]);
        exit;
    }

    $db = \Config\Database::getConnection();

    // Ambil semua items dari database
    $items = [];
    if ($searchType === 'jobs') {
        $stmt = $db->query("SELECT `id`, `title`, `company`, `location`, `type`, `description`, `requirements` FROM `jobs` ORDER BY `created_at` DESC");
        $items = $stmt->fetchAll();
    } elseif ($searchType === 'news') {
        $stmt = $db->query("SELECT `id`, `title`, `description`, `content` FROM `news` ORDER BY `created_at` DESC");
        $items = $stmt->fetchAll();
    }

    if (empty($items)) {
        ob_end_clean();
        echo json_encode(['results' => [], 'ai_search' => false]);
        exit;
    }

    // Coba kirim ke Python AI Service
    $aiServiceUrl = 'http://127.0.0.1:5001/search';
    $aiResult = null;
    
    try {
        $postData = json_encode([
            'query' => $query,
            'type'  => $searchType,
            'items' => $items
        ]);

        $ctx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\n",
                'content' => $postData,
                'timeout' => 8.0,  // 8 detik timeout
            ]
        ]);

        $response = @file_get_contents($aiServiceUrl, false, $ctx);
        if ($response !== false) {
            $aiResult = json_decode($response, true);
        }
    } catch (\Throwable $e) {
        error_log("AI Search service error: " . $e->getMessage());
    }

    // Jika AI service berhasil dan ada hasil
    if ($aiResult && isset($aiResult['results']) && $aiResult['ai_search']) {
        ob_end_clean();
        echo json_encode([
            'results'    => $aiResult['results'],
            'scores'     => $aiResult['scores'] ?? [],
            'ai_search'  => true,
            'total'      => $aiResult['total'] ?? count($aiResult['results']),
            'query'      => $query
        ]);
        exit;
    }

    // Fallback: LIKE query jika AI service tidak tersedia
    $likeQuery = '%' . $query . '%';
    if ($searchType === 'jobs') {
        $stmt = $db->prepare("SELECT `id` FROM `jobs` WHERE `title` LIKE :q OR `company` LIKE :q OR `location` LIKE :q OR `description` LIKE :q ORDER BY `created_at` DESC");
    } else {
        $stmt = $db->prepare("SELECT `id` FROM `news` WHERE `title` LIKE :q OR `description` LIKE :q ORDER BY `created_at` DESC");
    }
    $stmt->execute(['q' => $likeQuery]);
    $fallbackIds = array_column($stmt->fetchAll(), 'id');

    ob_end_clean();
    echo json_encode([
        'results'   => $fallbackIds,
        'ai_search' => false,
        'fallback'  => true,
        'query'     => $query,
        'message'   => 'AI service tidak aktif, menggunakan pencarian biasa.'
    ]);
    exit;
}

ob_end_clean();
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
