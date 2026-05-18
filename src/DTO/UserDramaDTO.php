<?php

declare(strict_types=1);

namespace DoramaTracker\DTO;

class UserDramaDTO
{
    public function __construct(
        public ?int $id,
        public int $user_id,
        public int $drama_id,
        public string $status,
        public ?int $rating,
        public ?string $review,
        public ?string $title = null,
        public ?string $poster = null,
        public ?string $country = null,
        public ?string $country_flag = null,
        public ?int $year = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            user_id: $data['user_id'],
            drama_id: $data['drama_id'],
            status: $data['status'],
            rating: $data['rating'] ?? null,
            review: $data['review'] ?? null,
            title: $data['title'] ?? null,
            poster: $data['poster'] ?? null,
            country: $data['country'] ?? null,
            country_flag: $data['country_flag'] ?? null,
            year: $data['year'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'drama_id' => $this->drama_id,
            'status' => $this->status,
            'rating' => $this->rating,
            'review' => $this->review,
            'title' => $this->title,
            'poster' => $this->poster,
            'country' => $this->country,
            'country_flag' => $this->country_flag,
            'year' => $this->year
        ];
    }
}
