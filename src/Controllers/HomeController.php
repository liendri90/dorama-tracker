<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class HomeController extends Controller
{
    public function index(array $params): string
    {
        // Если пользователь авторизован и админ - редирект в админку
        if ($this->currentUser && $this->currentUser['role'] === 'admin') {
            $this->redirect('/admin');
            return '';
        }

        // Если пользователь авторизован - показываем дашборд
        if ($this->currentUser) {
            $stats = [
                'total_watched' => 47,
                'total_episodes' => 620,
                'average_rating' => 8.2,
                'in_progress' => 3,
                'planning' => 12,
                'countries_stats' => [
                    ['country' => 'Корея', 'count' => 25],
                    ['country' => 'Япония', 'count' => 12],
                    ['country' => 'Китай', 'count' => 7]
                ]
            ];

            $recentlyAdded = [
                ['id' => 1, 'title' => 'Игра в кальмара', 'poster' => '/uploads/posters/squid_game.jpg', 'status' => 'Просмотрено', 'rating' => 9],
                ['id' => 2, 'title' => 'Бархатные руки', 'poster' => null, 'status' => 'В процессе', 'rating' => null]
            ];

            return $this->render('home/dashboard', [
                'user' => $this->currentUser,
                'stats' => $stats,
                'recentlyAdded' => $recentlyAdded
            ]);
        }

        // Если пользователь НЕ авторизован - показываем главную страницу с каталогом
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

    private function getAllDramas(): array
    {
        return [
            ['id' => 1, 'title' => 'Игра в кальмара', 'country' => 'Корея', 'country_flag' => 'kr', 'poster' => '/uploads/posters/squid_game.jpg', 'description' => 'Сотни обанкротившихся игроков принимают странное приглашение...', 'year' => 2021, 'episodes' => 9, 'avg_rating' => 8.7],
            ['id' => 2, 'title' => 'Бархатные руки', 'country' => 'Таиланд', 'country_flag' => 'th', 'poster' => null, 'description' => 'История о модельном бизнесе и любви...', 'year' => 2022, 'episodes' => 12, 'avg_rating' => 7.9],
            ['id' => 3, 'title' => 'Алые сердца', 'country' => 'Китай', 'country_flag' => 'cn', 'poster' => null, 'description' => 'Историческая драма о любви и предательстве', 'year' => 2021, 'episodes' => 24, 'avg_rating' => 8.1]
        ];
    }
}