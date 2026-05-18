<?php

declare(strict_types=1);

namespace DoramaTracker\DTO;

class FriendshipDTO
{
    public function __construct(
        public ?int $id,
        public int $user_id,
        public int $friend_id,
        public string $status,
        public ?string $username = null,
        public ?string $avatar = null,
        public ?string $created_at = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            user_id: $data['user_id'],
            friend_id: $data['friend_id'],
            status: $data['status'],
            username: $data['username'] ?? null,
            avatar: $data['avatar'] ?? null,
            created_at: $data['created_at'] ?? null
        );
    }
}
