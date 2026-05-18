<?php

namespace DoramaTracker\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use DoramaTracker\DTO\UserDTO;
use PDO;
use DoramaTracker\Enums\UserRole;

class UserRepository
{
    private readonly Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?UserDTO
    {
        try {
            $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
            $stmt = $this->db->execute($sql, ['id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return UserDTO::fromArray($result);
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to find user by id", ['id' => $id, 'error' => $exception->getMessage()]);
            return null;
        }
    }

    public function findByEmail(string $email): ?UserDTO
    {
        try {
            $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
            $stmt = $this->db->execute($sql, ['email' => $email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return UserDTO::fromArray($result);
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to find user by email", ['email' => $email, 'error' => $exception->getMessage()]);
            return null;
        }
    }

    public function findByUsername(string $username): ?UserDTO
    {
        try {
            $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
            $stmt = $this->db->execute($sql, ['username' => $username]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return UserDTO::fromArray($result);
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to find user by username", ['username' => $username, 'error' => $exception->getMessage()]);
            return null;
        }
    }

    public function search(string $query, int $excludeUserId): array
    {
        try {
            $sql = "SELECT u.id, u.username, u.avatar 
                    FROM users u
                    WHERE u.username LIKE :query 
                    AND u.id != :excludeUserId
                    AND u.id NOT IN (
                        SELECT friend_id FROM friendships WHERE user_id = :excludeUserId AND status = 'accepted'
                        UNION
                        SELECT user_id FROM friendships WHERE friend_id = :excludeUserId AND status = 'accepted'
                    )
                    AND u.id NOT IN (
                        SELECT friend_id FROM friendships WHERE user_id = :excludeUserId AND status = 'pending'
                        UNION
                        SELECT user_id FROM friendships WHERE friend_id = :excludeUserId AND status = 'pending'
                    )
                    LIMIT 10";

            $stmt = $this->db->execute($sql, [
                'query' => sprintf('%%%s%%', $query),
                'excludeUserId' => $excludeUserId
            ]);

            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $users = [];

            foreach ($results as $result) {
                $users[] = UserDTO::fromArray($result);
            }

            return $users;
        } catch (\Exception $exception) {
            Logger::error("Failed to search users", ['query' => $query, 'error' => $exception->getMessage()]);
            return [];
        }
    }

    public function create(array $data): ?UserDTO
    {
        try {
            $sql = "INSERT INTO users (username, email, password_hash, bio, role) 
                    VALUES (:username, :email, :password_hash, :bio, :role)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
                'bio' => $data['bio'] ?? null,
                'role' => $data['role'] ?? UserRole::USER->value
            ]);

            $id = (int)$this->db->lastInsertId();
            return $this->findById($id);
        } catch (\Exception $exception) {
            Logger::error("Failed to create user", ['error' => $exception->getMessage()]);
            return null;
        }
    }

    public function updateAvatar(int $userId, string $avatarPath): bool
    {
        try {
            $sql = "UPDATE users SET avatar = :avatar WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['avatar' => $avatarPath, 'id' => $userId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to update avatar", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function updateUsername(int $userId, string $username): bool
    {
        try {
            $sql = "UPDATE users SET username = :username WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['username' => $username, 'id' => $userId]);
        } catch (\Exception $exception) {
            Logger::error("Failed to update username", ['user_id' => $userId, 'error' => $exception->getMessage()]);
            return false;
        }
    }

    public function verifyPassword(string $email, string $password): ?UserDTO
    {
        try {
            $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
            $stmt = $this->db->execute($sql, ['email' => $email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result && password_verify($password, (string) $result['password_hash'])) {
                unset($result['password_hash']);
                return UserDTO::fromArray($result);
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to verify password", ['email' => $email, 'error' => $exception->getMessage()]);
            return null;
        }
    }
}
