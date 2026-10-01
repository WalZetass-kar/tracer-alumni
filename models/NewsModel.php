<?php
namespace Models;

use Config\Database;
use PDO;

class NewsModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllNews(): array {
        $sql = "SELECT * FROM `news` ORDER BY `created_at` DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getRecentNews(int $limit = 3): array {
        $sql = "SELECT * FROM `news` ORDER BY `created_at` DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getNewsCount(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM `news`");
        return (int) $stmt->fetchColumn();
    }

    public function searchNews(string $query): array {
        $sql = "SELECT * FROM `news` WHERE `title` LIKE :query OR `description` LIKE :query OR `content` LIKE :query ORDER BY `created_at` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => '%' . $query . '%']);
        return $stmt->fetchAll();
    }

    public function getNewsById(int $id): ?array {
        $sql = "SELECT * FROM `news` WHERE `id` = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $news = $stmt->fetch();
        return $news ?: null;
    }
}
