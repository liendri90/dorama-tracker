<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class CatalogController extends Controller
{
    public function index(array $params): string
    {
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $country = $_GET['country'] ?? '';

        $dramas = $this->getAllDramas();
        foreach ($dramas as &$drama) {
            $drama['poster_url'] = $drama['poster'] ?? '/images/default-poster.jpg';
        }

        $countries = [
            ['code' => 'kr', 'name' => 'Корея'],
            ['code' => 'jp', 'name' => 'Япония'],
            ['code' => 'cn', 'name' => 'Китай'],
            ['code' => 'th', 'name' => 'Таиланд']
        ];

        return $this->render('catalog/index', [
            'dramas' => $dramas,
            'countries' => $countries,
            'search' => $search,
            'selectedCountry' => $country
        ]);
    }

    public function show(array $params): string
    {
        $id = $params['id'] ?? null;
        if (!$id) {
            return $this->render('catalog/index', ['error' => 'ID сериала обязателен']);
        }

        $drama = $this->getDramaById((int)$id);
        if (!$drama) {
            return $this->render('catalog/index', ['error' => 'Сериал не найден']);
        }

        $drama['poster_url'] = $drama['poster'] ?? '/images/default-poster.jpg';

        $reviews = [
            ['id' => 1, 'username' => 'user1', 'rating' => 9, 'content' => 'Отличный сериал!', 'created_at' => '2024-01-10']
        ];

        return $this->render('catalog/show', [
            'drama' => $drama,
            'reviews' => $reviews
        ]);
    }

    private function getAllDramas(): array
    {
        return [
            ['id' => 1, 'title' => 'Игра в кальмара', 'country' => 'Корея', 'country_flag' => 'kr', 'poster' => '/uploads/posters/squid_game.jpg', 'description' => 'Сотни обанкротившихся игроков принимают странное приглашение...', 'year' => 2021, 'episodes' => 9, 'avg_rating' => 8.7],
            ['id' => 2, 'title' => 'Бархатные руки', 'country' => 'Таиланд', 'country_flag' => 'th', 'poster' => null, 'description' => 'История о модельном бизнесе и любви...', 'year' => 2022, 'episodes' => 12, 'avg_rating' => 7.9],
            ['id' => 3, 'title' => 'Алые сердца', 'country' => 'Китай', 'country_flag' => 'cn', 'poster' => null, 'description' => 'Историческая драма о любви и предательстве', 'year' => 2021, 'episodes' => 24, 'avg_rating' => 8.1]
        ];
    }

    private function getDramaById(int $id): ?array
    {
        $dramas = $this->getAllDramas();
        foreach ($dramas as $drama) {
            if ($drama['id'] === $id) return $drama;
        }
        return null;
    }
}