<?php

declare(strict_types=1);

namespace DoramaTracker\DTO;

class DramaDTO
{
    public function __construct(
        public ?int $id,
        public string $title,
        public string $country,
        public string $country_flag,
        public ?string $poster,
        public ?string $description,
        public ?int $year,
        public ?int $episodes,
        public ?float $avg_rating = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            title: $data['title'],
            country: $data['country'],
            country_flag: $data['country_flag'],
            poster: $data['poster'] ?? null,
            description: $data['description'] ?? null,
            year: $data['year'] ?? null,
            episodes: $data['episodes'] ?? null,
            avg_rating: $data['avg_rating'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'country' => $this->country,
            'country_flag' => $this->country_flag,
            'poster' => $this->poster,
            'description' => $this->description,
            'year' => $this->year,
            'episodes' => $this->episodes,
            'avg_rating' => $this->avg_rating
        ];
    }
}
