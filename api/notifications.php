<?php
/**
 * Notifications API — handles fetching, marking read, and counts
 */
require_once dirname(__DIR__) . '/config/session.php';
startAppSession();

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/NotificationModel.php';
use Models\NotificationModel;

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$notifModel = new NotificationModel();

// Helper
if (!function_exists('timeAgo')) {
    function timeAgo(string $datetime): string {
        $now  = new \DateTime();
        $past = new \DateTime($datetime);
        $diff = $now->diff($past);

        if ($diff->y > 0)  return $diff->y . ' tahun lalu';
        if ($diff->m > 0)  return $diff->m . ' bulan lalu';
        if ($diff->d > 0)  return $diff->d . ' hari lalu';
        if ($diff->h > 0)  return $diff->h . ' jam lalu';
        if ($diff->i > 0)  return $diff->i . ' menit lalu';
        return 'Baru saja';
    }
}


try {
    switch ($action) {
        case 'list':
            $list = $notifModel->getNotifications($userId, 15);
            $unread = $notifModel->getUnreadCount($userId);

            // Format dates
            foreach ($list as &$item) {
                $item['time_ago'] = timeAgo($item['created_at']);
            }

            echo json_encode([
                'success' => true,
                'notifications' => $list,
                'unread_count' => $unread
            ]);
            break;

        case 'read':
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid ID']);
                break;
            }
            $success = $notifModel->markAsRead($id, $userId);
            $unread = $notifModel->getUnreadCount($userId);
            echo json_encode(['success' => $success, 'unread_count' => $unread]);
            break;

        case 'read_all':
            $success = $notifModel->markAllAsRead($userId);
            echo json_encode(['success' => $success, 'unread_count' => 0]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action tidak dikenal']);
    }
} catch (\Exception $e) {
    error_log("Notifications API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan internal pada server.']);
}

// ── Helper ───────────────────────────────────────────────────────
