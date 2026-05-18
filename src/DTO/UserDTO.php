<?php

declare(strict_types=1);


namespace DoramaTracker\DTO;

class UserDTO
{
    public function __construct(
        public ?int $id,
        public string $username,
        public string $email,
        public ?string $avatar,
        public ?string $bio,
        public string $role,
        public string $registered_at
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            username: $data['username'],
            email: $data['email'],
            avatar: $data['avatar'] ?? null,
            bio: $data['bio'] ?? null,
            role: $data['role'] ?? 'user',
            registered_at: $data['created_at'] ?? date('Y-m-d H:i:s')
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'bio' => $this->bio,
            'role' => $this->role,
            'registered_at' => $this->registered_at
        ];
    }
}
