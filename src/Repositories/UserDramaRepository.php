<?php

namespace DoramaTracker\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use DoramaTracker\DTO\UserDramaDTO;
use PDO;
use DoramaTracker\Enums\DramaStatus;

class UserDramaRepository
{
    private readonly Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getUserDramas(int $userId): array
    {
        try {
            $sql = "SELECT ud.*, d.title, d.poster, d.country, d.country_flag, d.year
                    FROM user_dramas ud
                    JOIN dramas d ON ud.drama_id = d.id
                    WHERE ud.user_id = :userId
                    ORDER BY ud.updated_at DESC";

            $stmt = $this->db->execute($sql, ['userId' => $userId]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $items = [];
            foreach ($results as $result) {
                $items[] = UserDramaDTO::fromArray($result);
            }

            return $items;
        } catch (\Exception $exception) {
            Logger::error("Failed to get user dramas", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function getRecentlyAdded(int $userId, int $limit = 5): array
    {
        try {
            $sql = "SELECT ud.*, d.title, d.poster
                    FROM user_dramas ud
                    JOIN dramas d ON ud.drama_id = d.id
                    WHERE ud.user_id = :userId
                    ORDER BY ud.created_at DESC
                    LIMIT :limit";

            $stmt = $this->db->execute($sql, ['userId' => $userId, 'limit' => $limit]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $items = [];
            foreach ($results as $result) {
                $items[] = [
                    'id' => $result['id'],
                    'drama_id' => $result['drama_id'],
                    'title' => $result['title'],
                    'poster' => $result['poster'],
                    'status' => $result['status'],
                    'rating' => $result['rating']
                ];
            }

            return $items;
        } catch (\Exception $exception) {
            Logger::error("Failed to get recently added", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function getUserStats(int $userId): array
    {
        try {
            $sql = "SELECT 
                        COUNT(CASE WHEN status = :watched_status THEN 1 END) as watched,
                        COUNT(CASE WHEN status = :in_progress_status THEN 1 END) as in_progress,
                        COUNT(CASE WHEN status = :planning_status THEN 1 END) as planning,
                        COUNT(CASE WHEN status = :dropped_status THEN 1 END) as dropped,
                        AVG(CASE WHEN rating IS NOT NULL THEN rating END) as avg_rating
                    FROM user_dramas
                    WHERE user_id = :userId";

            $stmt = $this->db->execute($sql, [
                'userId' => $userId,
                'watched_status' => DramaStatus::WATCHED->value,
                'in_progress_status' => DramaStatus::IN_PROGRESS->value,
                'planning_status' => DramaStatus::PLANNING->value,
                'dropped_status' => DramaStatus::DROPPED->value,
            ]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            $sqlEpisodes = "SELECT SUM(d.episodes) as total_episodes
                           FROM user_dramas ud
                           JOIN dramas d ON ud.drama_id = d.id
                           WHERE ud.user_id = :userId AND ud.status = :watched_status";

            $stmtEpisodes = $this->db->execute($sqlEpisodes, [
                'userId' => $userId,
                'watched_status' => DramaStatus::WATCHED->value,
            ]);
            $episodeStats = $stmtEpisodes->fetch(PDO::FETCH_ASSOC);

            $sqlCountries = "SELECT d.country, COUNT(*) as count
                            FROM user_dramas ud
                            JOIN dramas d ON ud.drama_id = d.id
                            WHERE ud.user_id = :userId AND ud.status = :watched_status
                            GROUP BY d.country
                            ORDER BY count DESC";

            $stmtCountries = $this->db->execute($sqlCountries, [
                'userId' => $userId,
                'watched_status' => DramaStatus::WATCHED->value,
            ]);
            $countriesStats = $stmtCountries->fetchAll(PDO::FETCH_ASSOC);

            return [
                'total_watched' => (int)($stats['watched'] ?? 0),
                'in_progress' => (int)($stats['in_progress'] ?? 0),
                'planning' => (int)($stats['planning'] ?? 0),
                'dropped' => (int)($stats['dropped'] ?? 0),
                'total_episodes' => (int)($episodeStats['total_episodes'] ?? 0),
                'average_rating' => round($stats['avg_rating'] ?? 0, 1),
                'countries_stats' => $countriesStats
            ];
        } catch (\Exception $exception) {
            Logger::error("Failed to get user stats", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return [
                'total_watched' => 0,
                'in_progress' => 0,
                'planning' => 0,
                'dropped' => 0,
                'total_episodes' => 0,
                'average_rating' => 0,
                'countries_stats' => []
            ];
        }
    }

    public function add(int $userId, int $dramaId, string $status = ''): bool
    {
        try {
            $status = $status ?: DramaStatus::PLANNING->value;

            $sql = "INSERT INTO user_dramas (user_id, drama_id, status) 
                    VALUES (:userId, :dramaId, :status)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'userId' => $userId,
                'dramaId' => $dramaId,
                'status' => $status
            ]);
        } catch (\Exception $exception) {
            Logger::error("Failed to add drama to user list", [
                'user_id' => $userId,
                'drama_id' => $dramaId,
                'error' => $exception->getMessage()
            ]);
            return false;
        }
    }

    public function updateStatus(int $userDramaId, string $status): bool
    {
        try {
            $sql = "UPDATE user_dramas SET status = :status, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['status' => $status, 'id' => $userDramaId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to update drama status", ['id' => $userDramaId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function updateRating(int $userDramaId, ?int $rating): bool
    {
        try {
            $sql = "UPDATE user_dramas SET rating = :rating, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['rating' => $rating, 'id' => $userDramaId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to update drama rating", ['id' => $userDramaId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function addReview(int $userDramaId, string $review): bool
    {
        try {
            $sql = "UPDATE user_dramas SET review = :review, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['review' => $review, 'id' => $userDramaId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to add review", ['id' => $userDramaId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function remove(int $userDramaId): bool
    {
        try {
            $sql = "DELETE FROM user_dramas WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id' => $userDramaId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to remove drama from user list", ['id' => $userDramaId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function exists(int $userId, int $dramaId): bool
    {
        try {
            $sql = "SELECT id FROM user_dramas WHERE user_id = :userId AND drama_id = :dramaId LIMIT 1";
            $stmt = $this->db->execute($sql, ['userId' => $userId, 'dramaId' => $dramaId]);
            return (bool)$stmt->fetch();
        } catch (\Exception) {
            return false;
        }
    }

    public function findUserDramaId(int $userId, int $dramaId): ?int
    {
        try {
            $sql = "SELECT id FROM user_dramas WHERE user_id = :userId AND drama_id = :dramaId LIMIT 1";
            $stmt = $this->db->execute($sql, ['userId' => $userId, 'dramaId' => $dramaId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int)$result['id'] : null;
        } catch (\Exception) {
            return null;
        }
    }
}
