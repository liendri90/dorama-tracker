<?php

namespace DoramaTracker\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use PDO;

class ReviewRepository
{
    private readonly Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getDramaReviews(int $dramaId): array
    {
        try {
            $sql = "SELECT r.*, u.username, u.avatar 
                    FROM reviews r
                    JOIN users u ON r.user_id = u.id
                    WHERE r.drama_id = :dramaId
                    ORDER BY r.created_at DESC";

            $stmt = $this->db->execute($sql, ['dramaId' => $dramaId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $exception) {
            Logger::error("Failed to get drama reviews", ['drama_id' => $dramaId, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function getUserReviewForDrama(int $userId, int $dramaId): ?array
    {
        try {
            $sql = "SELECT * FROM reviews WHERE user_id = :userId AND drama_id = :dramaId LIMIT 1";
            $stmt = $this->db->execute($sql, ['userId' => $userId, 'dramaId' => $dramaId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (\Exception $exception) {
            Logger::error("Failed to get user review", ['error' => $exception->getMessage()]);
            return null;
        }
    }

    public function addReview(int $userId, int $dramaId, int $rating, string $content): bool
    {
        try {
            $sql = "INSERT INTO reviews (user_id, drama_id, rating, content) 
                    VALUES (:userId, :dramaId, :rating, :content)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'userId' => $userId,
                'dramaId' => $dramaId,
                'rating' => $rating,
                'content' => $content
            ]);
        } catch (\Exception $exception) {
            Logger::error("Failed to add review", ['error' => $exception->getMessage()]);
            return false;
        }
    }
}
