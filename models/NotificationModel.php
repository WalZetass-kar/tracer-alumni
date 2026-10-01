<?php
namespace Models;

use Config\Database;
use PDO;

class NotificationModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getNotifications(int $userId, int $limit = 10): array {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :uid 
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUnreadCount(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :uid AND is_read = 0");
        $stmt->execute([':uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function markAsRead(int $id, int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid");
        return $stmt->execute([':id' => $id, ':uid' => $userId]);
    }

    public function markAllAsRead(int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :uid");
        return $stmt->execute([':uid' => $userId]);
    }

    public function createNotification(int $userId, string $title, string $message, string $type = 'info', ?int $relatedId = null): bool {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id)
            VALUES (:uid, :title, :msg, :type, :rid)
        ");
        return $stmt->execute([
            ':uid' => $userId,
            ':title' => $title,
            ':msg' => $message,
            ':type' => $type,
            ':rid' => $relatedId
        ]);
    }

    // Broadcast a notification to all registered users (e.g. for new news or jobs)
    public function broadcastNotification(string $title, string $message, string $type = 'info', ?int $relatedId = null): bool {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id)
            SELECT id, :title, :msg, :type, :rid FROM users
        ");
        return $stmt->execute([
            ':title' => $title,
            ':msg' => $message,
            ':type' => $type,
            ':rid' => $relatedId
        ]);
    }
}
