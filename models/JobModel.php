<?php
namespace Models;

use Config\Database;
use PDO;

class JobModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllJobs(): array {
        $sql = "SELECT * FROM `jobs` ORDER BY `created_at` DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getRecentJobs(int $limit = 3): array {
        $sql = "SELECT * FROM `jobs` ORDER BY `created_at` DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getJobsCount(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM `jobs`");
        return (int) $stmt->fetchColumn();
    }

    public function searchJobs(string $query): array {
        $sql = "SELECT * FROM `jobs` WHERE `title` LIKE :query OR `company` LIKE :query OR `location` LIKE :query ORDER BY `created_at` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => '%' . $query . '%']);
        return $stmt->fetchAll();
    }

    public function getJobById(int $id): ?array {
        $sql = "SELECT * FROM `jobs` WHERE `id` = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $job = $stmt->fetch();
        return $job ?: null;
    }

    public function applyJob(int $jobId, int $userId, ?string $coverLetter, string $cvFile): bool {
        $sql = "INSERT INTO `job_applications` (`job_id`, `user_id`, `cover_letter`, `cv_file`) VALUES (:job_id, :user_id, :cover_letter, :cv_file)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'job_id' => $jobId,
            'user_id' => $userId,
            'cover_letter' => $coverLetter,
            'cv_file' => $cvFile
        ]);
    }

    public function hasApplied(int $jobId, int $userId): bool {
        $sql = "SELECT COUNT(*) FROM `job_applications` WHERE `job_id` = :job_id AND `user_id` = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['job_id' => $jobId, 'user_id' => $userId]);
        return $stmt->fetchColumn() > 0;
    }

    public function getUserApplications(int $userId): array {
        $sql = "SELECT ja.*, j.title, j.company, j.location 
                FROM `job_applications` ja 
                JOIN `jobs` j ON ja.job_id = j.id 
                WHERE ja.user_id = :user_id 
                ORDER BY ja.applied_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}

