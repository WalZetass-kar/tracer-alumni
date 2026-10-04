<?php
namespace Models;

use Config\Database;
use PDO;

class QuestionnaireModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Retrieve all dynamic questions
    public function getAllQuestions(): array {
        $sql = "SELECT * FROM `questionnaire_questions` ORDER BY `id` ASC";
        return $this->db->query($sql)->fetchAll();
    }

    // Save a question (Insert or Update)
    public function saveQuestion(string $text, string $type, ?int $id = null): bool {
        if ($id) {
            $sql = "UPDATE `questionnaire_questions` SET `question_text` = :text, `type` = :type WHERE `id` = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['text' => $text, 'type' => $type, 'id' => $id]);
        } else {
            $sql = "INSERT INTO `questionnaire_questions` (`question_text`, `type`) VALUES (:text, :type)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['text' => $text, 'type' => $type]);
        }
    }

    // Delete a question
    public function deleteQuestion(int $id): bool {
        $sql = "DELETE FROM `questionnaire_questions` WHERE `id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Get answers keyed by question_id for a specific user
    public function getAnswersByUserId(int $userId): array {
        $sql = "SELECT `question_id`, `answer_value` FROM `questionnaire_answers` WHERE `user_id` = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();
        
        $answers = [];
        foreach ($rows as $row) {
            $answers[$row['question_id']] = $row['answer_value'];
        }
        return $answers;
    }

    // Save answers from alumni
    public function saveAnswers(int $userId, array $answers): bool {
        $this->db->beginTransaction();
        try {
            $sql = "INSERT INTO `questionnaire_answers` (`user_id`, `question_id`, `answer_value`)
                    VALUES (:user_id, :question_id, :answer_value)
                    ON DUPLICATE KEY UPDATE `answer_value` = VALUES(`answer_value`)";
            $stmt = $this->db->prepare($sql);

            foreach ($answers as $questionId => $value) {
                $stmt->execute([
                    'user_id' => $userId,
                    'question_id' => (int) $questionId,
                    'answer_value' => trim((string) $value)
                ]);
            }
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Fetch all user answers with user metadata for admin reporting
    public function getAllResponses(): array {
        $sql = "SELECT a.*, u.name, u.email, u.program, u.angkatan, q.question_text, q.type
                FROM `questionnaire_answers` a
                JOIN `users` u ON a.user_id = u.id
                JOIN `questionnaire_questions` q ON a.question_id = q.id
                ORDER BY a.updated_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // Get completion percentage of alumni (who filled at least 1 question)
    public function getCompletionPercentage(): int {
        $stmtUsers = $this->db->query("SELECT COUNT(*) FROM `users`");
        $totalUsers = (int) $stmtUsers->fetchColumn();

        if ($totalUsers === 0) {
            return 0;
        }

        $stmtAnswers = $this->db->query("SELECT COUNT(DISTINCT `user_id`) FROM `questionnaire_answers`");
        $totalResponded = (int) $stmtAnswers->fetchColumn();

        return (int) round(($totalResponded / $totalUsers) * 100);
    }

    // Backward compatibility helpers
    public function getByUserId(int $userId): ?array {
        $answers = $this->getAnswersByUserId($userId);
        if (empty($answers)) return null;
        
        // Map to old format for compatibility if needed
        return [
            'kemudahan_kerja' => $answers[4] ?? '',
            'saran' => $answers[5] ?? ''
        ];
    }

    // ── Tracer Study Alumni Kuesioner Methods ───────────────────
    public function getTracerKuesionerByUserId(int $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM `tracer_kuesioner_responses` WHERE `user_id` = :uid LIMIT 1");
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function saveTracerKuesioner(int $userId, array $identitas, array $answers, int $percent = 100): bool {
        $sql = "INSERT INTO `tracer_kuesioner_responses` (`user_id`, `identitas`, `answers`, `completion_percent`)
                VALUES (:uid, :identitas, :answers, :percent)
                ON DUPLICATE KEY UPDATE 
                    `identitas` = VALUES(`identitas`),
                    `answers` = VALUES(`answers`),
                    `completion_percent` = VALUES(`completion_percent`),
                    `updated_at` = CURRENT_TIMESTAMP";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid' => $userId,
            ':identitas' => json_encode($identitas, JSON_UNESCAPED_UNICODE),
            ':answers' => json_encode($answers, JSON_UNESCAPED_UNICODE),
            ':percent' => $percent
        ]);
    }

    public function getAllTracerKuesionerResponses(): array {
        $sql = "SELECT r.*, u.name, u.email, u.username AS nim, u.program, u.angkatan
                FROM `tracer_kuesioner_responses` r
                JOIN `users` u ON r.user_id = u.id
                ORDER BY r.updated_at DESC";
        return $this->db->query($sql)->fetchAll();
    }
}

