<?php
/**
 * Forum API — handles all forum AJAX requests
 */
require_once dirname(__DIR__) . '/config/session.php';
startAppSession();

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/ForumModel.php';
use Models\ForumModel;

header('Content-Type: application/json; charset=utf-8');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$forum  = new ForumModel();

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
    // CSRF check for write actions
    if (in_array($action, ['create_thread', 'reply', 'like', 'delete_thread', 'delete_reply'])) {
        verifyCsrfOrDie();
    }

    switch ($action) {

        // ── GET: list threads ────────────────────────────────────
        case 'threads':
            $category = $_GET['category'] ?? 'semua';
            $search   = trim($_GET['search'] ?? '');
            $sort     = trim($_GET['sort'] ?? 'latest');
            $page     = max(1, (int) ($_GET['page'] ?? 1));
            $limit    = 15;
            $offset   = ($page - 1) * $limit;

            $threads = $forum->getThreads($category, $search, $limit, $offset, $sort);
            $total   = $forum->countThreads($category, $search);
            $stats   = $forum->getForumOverviewStats();

            // Format timestamps
            foreach ($threads as &$t) {
                $t['time_ago']    = timeAgo($t['created_at']);
                $rawAv = $t['author_avatar'] ?? '';
                $t['avatar_url']  = (!empty($rawAv) && !str_contains($rawAv, 'pexels.com')) ? $rawAv : 'assets/default_avatar.svg';
                $t['is_liked']    = $forum->isLiked((int)$t['id'], $userId);
            }

            echo json_encode([
                'success' => true,
                'threads' => $threads,
                'total'   => $total,
                'pages'   => ceil($total / $limit),
                'page'    => $page,
                'stats'   => $stats
            ]);
            break;

        // ── GET: single thread + replies ─────────────────────────
        case 'thread':
            $id = (int) ($_GET['id'] ?? 0);
            $thread = $forum->getThread($id);
            if (!$thread) { echo json_encode(['success'=>false,'message'=>'Thread tidak ditemukan']); break; }

            $forum->incrementViews($id);
            $thread['time_ago']   = timeAgo($thread['created_at']);
            $rawThAv = $thread['author_avatar'] ?? '';
            $thread['avatar_url'] = (!empty($rawThAv) && !str_contains($rawThAv, 'pexels.com')) ? $rawThAv : 'assets/default_avatar.svg';
            $thread['is_liked']   = $forum->isLiked($id, $userId);
            $thread['can_delete'] = ($thread['user_id'] == $userId);

            $replies = $forum->getReplies($id);
            foreach ($replies as &$r) {
                $r['time_ago']   = timeAgo($r['created_at']);
                $rawRepAv = $r['author_avatar'] ?? '';
                $r['avatar_url'] = (!empty($rawRepAv) && !str_contains($rawRepAv, 'pexels.com')) ? $rawRepAv : 'assets/default_avatar.svg';
                $r['can_delete'] = ($r['user_id'] == $userId);
            }

            echo json_encode(['success' => true, 'thread' => $thread, 'replies' => $replies]);
            break;

        // ── POST: create thread ──────────────────────────────────
        case 'create_thread':
            $title    = trim($_POST['title'] ?? '');
            $content  = trim($_POST['content'] ?? '');
            $category = trim($_POST['category'] ?? 'umum');

            if (strlen($title) < 5)   { echo json_encode(['success'=>false,'message'=>'Judul minimal 5 karakter']); break; }
            if (strlen($content) < 10) { echo json_encode(['success'=>false,'message'=>'Isi diskusi minimal 10 karakter']); break; }

            $allowed = ['umum','karir','akademik','alumni','lainnya'];
            if (!in_array($category, $allowed)) $category = 'umum';

            $id = $forum->createThread($userId, $category, $title, $content);
            echo json_encode(['success' => true, 'id' => $id, 'message' => 'Diskusi berhasil dibuat!']);
            break;

        // ── POST: reply ──────────────────────────────────────────
        case 'reply':
            $threadId = (int) ($_POST['thread_id'] ?? 0);
            $content  = trim($_POST['content'] ?? '');
            $parentId = isset($_POST['parent_id']) && (int)$_POST['parent_id'] > 0 ? (int)$_POST['parent_id'] : null;

            if ($threadId <= 0)        { echo json_encode(['success'=>false,'message'=>'Thread tidak valid']); break; }
            if (strlen($content) < 2)  { echo json_encode(['success'=>false,'message'=>'Balasan tidak boleh kosong']); break; }

            $thread = $forum->getThread($threadId);
            if (!$thread)              { echo json_encode(['success'=>false,'message'=>'Thread tidak ditemukan']); break; }
            if ($thread['is_locked'])  { echo json_encode(['success'=>false,'message'=>'Thread ini sudah dikunci']); break; }

            $replyId = $forum->createReply($threadId, $userId, $content, $parentId);

            // Return the newly created reply with user info
            $replies = $forum->getReplies($threadId);
            $newReply = null;
            foreach ($replies as $r) {
                if ($r['id'] == $replyId) {
                    $r['time_ago']   = timeAgo($r['created_at']);
                    $rawNewAv = $r['author_avatar'] ?? '';
                    $r['avatar_url'] = (!empty($rawNewAv) && !str_contains($rawNewAv, 'pexels.com')) ? $rawNewAv : 'assets/default_avatar.svg';
                    $r['can_delete'] = true;
                    $newReply = $r;
                    break;
                }
            }

            // ── Send Notification ────────────────────────────────────
            if ($newReply) {
                require_once dirname(__DIR__) . '/models/NotificationModel.php';
                $notif = new \Models\NotificationModel();
                $replierName = $newReply['author_name'];
                
                if ($parentId > 0) {
                    $dbConnection = \Config\Database::getConnection();
                    $parentStmt = $dbConnection->prepare("SELECT user_id FROM forum_replies WHERE id = :id");
                    $parentStmt->execute([':id' => $parentId]);
                    $parentUser = $parentStmt->fetchColumn();
                    
                    if ($parentUser && $parentUser != $userId) {
                        $notif->createNotification(
                            (int)$parentUser,
                            'Balasan Baru',
                            "$replierName membalas komentar Anda di forum",
                            'forum',
                            $threadId
                        );
                    }
                } else {
                    $threadAuthor = (int) $thread['user_id'];
                    if ($threadAuthor != $userId) {
                        $notif->createNotification(
                            $threadAuthor,
                            'Komentar Baru',
                            "$replierName mengomentari diskusi Anda: \"" . mb_strimwidth($thread['title'], 0, 40, '...') . "\"",
                            'forum',
                            $threadId
                        );
                    }
                }
            }
            // ─────────────────────────────────────────────────────────

            echo json_encode(['success' => true, 'reply' => $newReply, 'message' => 'Balasan berhasil dikirim!']);
            break;

        // ── POST: like / unlike ──────────────────────────────────
        case 'like':
            $threadId = (int) ($_POST['thread_id'] ?? 0);
            if ($threadId <= 0) { echo json_encode(['success'=>false,'message'=>'Thread tidak valid']); break; }
            $result = $forum->toggleLike($threadId, $userId);
            echo json_encode(['success' => true] + $result);
            break;

        // ── POST: delete thread (owner) ──────────────────────────
        case 'delete_thread':
            $id = (int) ($_POST['id'] ?? 0);
            $thread = $forum->getThread($id);
            if (!$thread) { echo json_encode(['success'=>false,'message'=>'Thread tidak ditemukan']); break; }
            if ($thread['user_id'] != $userId) { echo json_encode(['success'=>false,'message'=>'Tidak ada akses']); break; }
            $forum->deleteThread($id);
            echo json_encode(['success' => true, 'message' => 'Thread dihapus']);
            break;

        // ── POST: delete reply (owner) ───────────────────────────
        case 'delete_reply':
            $id = (int) ($_POST['id'] ?? 0);
            // Fetch directly
            $db = \Config\Database::getConnection();
            $stmt = $db->prepare("SELECT user_id FROM forum_replies WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $reply = $stmt->fetch();
            if (!$reply) { echo json_encode(['success'=>false,'message'=>'Balasan tidak ditemukan']); break; }
            if ($reply['user_id'] != $userId) { echo json_encode(['success'=>false,'message'=>'Tidak ada akses']); break; }
            $forum->deleteReply($id);
            echo json_encode(['success' => true, 'message' => 'Balasan dihapus']);
            break;

        // ── GET: AJAX polling for new replies & threads ─────────────
        case 'poll':
            $threadId    = (int) ($_GET['thread_id'] ?? 0);
            $lastReplyId = (int) ($_GET['last_reply_id'] ?? 0);

            $newReplies = [];
            if ($threadId > 0) {
                $db = \Config\Database::getConnection();
                $stmt = $db->prepare("
                    SELECT r.*, u.name AS author_name, u.avatar AS author_avatar,
                           u.program AS author_program, u.angkatan AS author_angkatan, u.role AS author_role,
                           p.name AS parent_author_name
                    FROM forum_replies r
                    JOIN users u ON r.user_id = u.id
                    LEFT JOIN forum_replies pr ON r.parent_id = pr.id
                    LEFT JOIN users p ON pr.user_id = p.id
                    WHERE r.thread_id = :thread_id AND r.id > :last_reply_id
                    ORDER BY r.created_at ASC
                ");
                $stmt->execute(['thread_id' => $threadId, 'last_reply_id' => $lastReplyId]);
                $newReplies = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($newReplies as &$r) {
                    $r['time_ago']   = timeAgo($r['created_at']);
                    $rawPollAv = $r['author_avatar'] ?? '';
                    $r['avatar_url'] = (!empty($rawPollAv) && !str_contains($rawPollAv, 'pexels.com')) ? $rawPollAv : 'assets/default_avatar.svg';
                    $r['can_delete'] = ($r['user_id'] == $userId);
                }
            }

            $stmtCount = \Config\Database::getConnection()->query("SELECT COUNT(*) FROM forum_threads");
            $totalThreads = (int) $stmtCount->fetchColumn();

            echo json_encode([
                'success'       => true,
                'new_replies'   => $newReplies,
                'total_threads' => $totalThreads
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action tidak dikenal']);
    }
} catch (\Exception $e) {
    error_log("Forum API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan internal pada server.']);
}

// ── Helper ───────────────────────────────────────────────────────
