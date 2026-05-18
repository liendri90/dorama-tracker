<?php

namespace DoramaTracker\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use DoramaTracker\DTO\FriendshipDTO;
use DoramaTracker\Enums\DramaStatus;
use PDO;

class FriendshipRepository
{
    private readonly Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getUserFriends(int $userId): array
    {
        try {
            $sql = "SELECT u.id, u.username, u.avatar, 
                    COUNT(ud.id) as total_watched
                    FROM users u
                    JOIN friendships f ON (f.friend_id = u.id OR f.user_id = u.id)
                    LEFT JOIN user_dramas ud ON u.id = ud.user_id AND ud.status = :status
                    WHERE (f.user_id = :userId OR f.friend_id = :userId)
                    AND f.status = 'accepted'
                    AND u.id != :userId
                    GROUP BY u.id";

            $stmt = $this->db->execute($sql, [
                'userId' => $userId,
                'status' => DramaStatus::WATCHED->value
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $exception) {
            Logger::error("Failed to get user friends", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function getPendingRequests(int $userId): array
    {
        try {
            $sql = "SELECT f.*, u.username, u.avatar 
                    FROM friendships f
                    JOIN users u ON f.user_id = u.id
                    WHERE f.friend_id = :userId AND f.status = 'pending'
                    ORDER BY f.created_at DESC";

            $stmt = $this->db->execute($sql, ['userId' => $userId]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $requests = [];
            foreach ($results as $result) {
                $requests[] = FriendshipDTO::fromArray($result);
            }

            return $requests;
        } catch (\Exception $exception) {
            Logger::error("Failed to get pending requests", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function sendRequest(int $userId, int $friendId): bool
    {
        try {
            $sql = "INSERT INTO friendships (user_id, friend_id, status) 
                    VALUES (:userId, :friendId, 'pending')";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['userId' => $userId, 'friendId' => $friendId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to send friend request", [
                'user_id' => $userId,
                'friend_id' => $friendId,
                'error' => $exception->getMessage()
            ]);
            return false;
        }
    }

    public function acceptRequest(int $requestId): bool
    {
        try {
            $sql = "UPDATE friendships SET status = 'accepted', updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id' => $requestId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to accept friend request", ['request_id' => $requestId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function rejectRequest(int $requestId): bool
    {
        try {
            $sql = "DELETE FROM friendships WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id' => $requestId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to reject friend request", ['request_id' => $requestId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function removeFriend(int $userId, int $friendId): bool
    {
        try {
            $sql = "DELETE FROM friendships 
                    WHERE (user_id = :userId AND friend_id = :friendId)
                    OR (user_id = :friendId AND friend_id = :userId)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['userId' => $userId, 'friendId' => $friendId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to remove friend", [
                'user_id' => $userId,
                'friend_id' => $friendId,
                'error' => $exception->getMessage()
            ]);
            return false;
        }
    }

    public function areFriends(int $userId, int $friendId): bool
    {
        try {
            $sql = "SELECT id FROM friendships 
                    WHERE ((user_id = :userId AND friend_id = :friendId) 
                       OR (user_id = :friendId AND friend_id = :userId))
                    AND status = 'accepted'
                    LIMIT 1";

            $stmt = $this->db->execute($sql, ['userId' => $userId, 'friendId' => $friendId]);
            return (bool)$stmt->fetch();
        } catch (\Exception) {
            return false;
        }
    }
}
