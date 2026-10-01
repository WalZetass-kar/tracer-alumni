<?php
namespace Models;

use Config\Database;
use PDO;

class ForumModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // ── Threads ──────────────────────────────────────────────────

    public function getThreads(string $category = '', string $search = '', int $limit = 20, int $offset = 0, string $sort = 'latest'): array {
        $where = ['1=1'];
        $params = [];

        if ($category !== '' && $category !== 'semua') {
            $where[] = 't.category = :category';
            $params[':category'] = $category;
        }
        if ($search !== '') {
            $where[] = '(t.title LIKE :search OR t.content LIKE :search2)';
            $params[':search']  = '%' . $search . '%';
            $params[':search2'] = '%' . $search . '%';
        }

        $whereStr = implode(' AND ', $where);

        $orderBy = 't.is_pinned DESC, t.updated_at DESC';
        if ($sort === 'popular') {
            $orderBy = 't.is_pinned DESC, reply_count DESC, t.updated_at DESC';
        } elseif ($sort === 'liked') {
            $orderBy = 't.is_pinned DESC, like_count DESC, t.updated_at DESC';
        }

        $stmt = $this->db->prepare("
            SELECT t.*, u.name AS author_name, u.avatar AS author_avatar,
                   u.program AS author_program, u.angkatan AS author_angkatan, u.role AS author_role,
                   (SELECT COUNT(*) FROM forum_replies r WHERE r.thread_id = t.id) AS reply_count,
                   (SELECT COUNT(*) FROM forum_likes l WHERE l.thread_id = t.id)   AS like_count
            FROM forum_threads t
            JOIN users u ON t.user_id = u.id
            WHERE $whereStr
            ORDER BY $orderBy
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countThreads(string $category = '', string $search = ''): int {
        $where  = ['1=1'];
        $params = [];
        if ($category !== '' && $category !== 'semua') {
            $where[] = 'category = :category';
            $params[':category'] = $category;
        }
        if ($search !== '') {
            $where[] = '(title LIKE :search OR content LIKE :search2)';
            $params[':search']  = '%' . $search . '%';
            $params[':search2'] = '%' . $search . '%';
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM forum_threads WHERE $whereStr");
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getThread(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT t.*, u.name AS author_name, u.avatar AS author_avatar, 
                   u.program AS author_program, u.angkatan AS author_angkatan, u.role AS author_role,
                   (SELECT COUNT(*) FROM forum_replies r WHERE r.thread_id = t.id) AS reply_count,
                   (SELECT COUNT(*) FROM forum_likes l WHERE l.thread_id = t.id)   AS like_count
            FROM forum_threads t
            JOIN users u ON t.user_id = u.id
            WHERE t.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createThread(int $userId, string $category, string $title, string $content): int {
        $stmt = $this->db->prepare("
            INSERT INTO forum_threads (user_id, category, title, content)
            VALUES (:uid, :cat, :title, :content)
        ");
        $stmt->execute([':uid' => $userId, ':cat' => $category, ':title' => $title, ':content' => $content]);
        return (int) $this->db->lastInsertId();
    }

    public function deleteThread(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM forum_threads WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function incrementViews(int $id): void {
        $this->db->prepare("UPDATE forum_threads SET views = views + 1 WHERE id = :id")->execute([':id' => $id]);
    }

    public function pinThread(int $id, bool $pin): void {
        $this->db->prepare("UPDATE forum_threads SET is_pinned = :p WHERE id = :id")->execute([':p' => $pin ? 1 : 0, ':id' => $id]);
    }

    public function lockThread(int $id, bool $lock): void {
        $this->db->prepare("UPDATE forum_threads SET is_locked = :l WHERE id = :id")->execute([':l' => $lock ? 1 : 0, ':id' => $id]);
    }

    // ── Replies ──────────────────────────────────────────────────

    public function getReplies(int $threadId): array {
        $stmt = $this->db->prepare("
            SELECT r.*, u.name AS author_name, u.avatar AS author_avatar, 
                   u.program AS author_program, u.angkatan AS author_angkatan, u.role AS author_role,
                   p.name AS parent_author_name
            FROM forum_replies r
            JOIN users u ON r.user_id = u.id
            LEFT JOIN forum_replies pr ON r.parent_id = pr.id
            LEFT JOIN users p ON pr.user_id = p.id
            WHERE r.thread_id = :tid
            ORDER BY r.created_at ASC
        ");
        $stmt->execute([':tid' => $threadId]);
        return $stmt->fetchAll();
    }

    public function createReply(int $threadId, int $userId, string $content, ?int $parentId = null): int {
        $stmt = $this->db->prepare("
            INSERT INTO forum_replies (thread_id, user_id, parent_id, content)
            VALUES (:tid, :uid, :pid, :content)
        ");
        $stmt->execute([
            ':tid' => $threadId,
            ':uid' => $userId,
            ':pid' => $parentId,
            ':content' => $content
        ]);
        // bump thread updated_at for latest-activity sort
        $this->db->prepare("UPDATE forum_threads SET updated_at = CURRENT_TIMESTAMP WHERE id = :id")->execute([':id' => $threadId]);
        return (int) $this->db->lastInsertId();
    }

    public function deleteReply(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM forum_replies WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ── Likes ────────────────────────────────────────────────────

    public function toggleLike(int $threadId, int $userId): array {
        $stmt = $this->db->prepare("SELECT id FROM forum_likes WHERE thread_id = :tid AND user_id = :uid");
        $stmt->execute([':tid' => $threadId, ':uid' => $userId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->db->prepare("DELETE FROM forum_likes WHERE thread_id = :tid AND user_id = :uid")->execute([':tid' => $threadId, ':uid' => $userId]);
            $liked = false;
        } else {
            $this->db->prepare("INSERT INTO forum_likes (thread_id, user_id) VALUES (:tid, :uid)")->execute([':tid' => $threadId, ':uid' => $userId]);
            $liked = true;
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM forum_likes WHERE thread_id = :tid");
        $countStmt->execute([':tid' => $threadId]);
        return ['liked' => $liked, 'count' => (int) $countStmt->fetchColumn()];
    }

    public function isLiked(int $threadId, int $userId): bool {
        $stmt = $this->db->prepare("SELECT id FROM forum_likes WHERE thread_id = :tid AND user_id = :uid");
        $stmt->execute([':tid' => $threadId, ':uid' => $userId]);
        return (bool) $stmt->fetch();
    }

    // ── Stats ────────────────────────────────────────────────────

    public function getCategoryStats(): array {
        $stmt = $this->db->query("SELECT category, COUNT(*) as total FROM forum_threads GROUP BY category");
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['category']] = (int) $row['total'];
        }
        return $result;
    }

    public function getTotalThreads(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM forum_threads")->fetchColumn();
    }

    public function getTotalReplies(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM forum_replies")->fetchColumn();
    }

    public function getAllThreadsAdmin(): array {
        $stmt = $this->db->query("
            SELECT t.*, u.name AS author_name,
                   (SELECT COUNT(*) FROM forum_replies r WHERE r.thread_id = t.id) AS reply_count
            FROM forum_threads t
            JOIN users u ON t.user_id = u.id
            ORDER BY t.is_pinned DESC, t.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getForumOverviewStats(): array {
        try {
            $threads = (int) $this->db->query("SELECT COUNT(*) FROM forum_threads")->fetchColumn();
            $replies = (int) $this->db->query("SELECT COUNT(*) FROM forum_replies")->fetchColumn();
            $contributors = (int) $this->db->query("SELECT COUNT(DISTINCT user_id) FROM (SELECT user_id FROM forum_threads UNION SELECT user_id FROM forum_replies) as u")->fetchColumn();
            return [
                'total_threads' => $threads,
                'total_replies' => $replies,
                'total_contributors' => $contributors
            ];
        } catch (\Throwable $e) {
            return [
                'total_threads' => 0,
                'total_replies' => 0,
                'total_contributors' => 0
            ];
        }
    }
}
