<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class MyListController extends Controller
{
    public function index(array $params): string
    {
        $this->requireAuth();

        $items = $this->getUserDramas($this->currentUser['id']);
        foreach ($items as &$item) {
            $item['poster_url'] = $item['poster'] ?? '/images/default-poster.jpg';
        }

        $stats = [
            'total' => count($items),
            'watched' => count(array_filter($items, fn($i) => $i['status'] === 'Просмотрено')),
            'in_progress' => count(array_filter($items, fn($i) => $i['status'] === 'В процессе')),
            'planning' => count(array_filter($items, fn($i) => $i['status'] === 'В планах'))
        ];

        $statuses = ['Просмотрено', 'В процессе', 'В планах', 'Брошено'];

        return $this->render('my-list/index', [
            'items' => $items,
            'stats' => $stats,
            'statuses' => $statuses
        ]);
    }

    public function add(array $params): string
    {
        $this->requireAuth();
        $body = $params['_request']['body'];
        $dramaId = $body['drama_id'] ?? null;

        if (!$dramaId) {
            $_SESSION['flash_error'] = 'ID дорамы обязателен';
        } else {
            $_SESSION['flash_success'] = 'Дорама добавлена в список';
        }

        $this->redirect('/my-list');
        return '';
    }

    public function updateStatus(array $params): string
    {
        $this->requireAuth();
        $body = $params['_request']['body'];
        $id = $params['id'] ?? null;
        $status = $body['status'] ?? null;

        if (!$id || !$status) {
            $_SESSION['flash_error'] = 'ID и статус обязательны';
        } else {
            $_SESSION['flash_success'] = 'Статус обновлен';
        }

        $this->redirect('/my-list');
        return '';
    }

    public function updateRating(array $params): string
    {
        $this->requireAuth();
        $body = $params['_request']['body'];
        $id = $params['id'] ?? null;
        $rating = $body['rating'] ?? null;

        if (!$id) {
            $_SESSION['flash_error'] = 'ID обязателен';
        } elseif ($rating !== null && ($rating < 1 || $rating > 10)) {
            $_SESSION['flash_error'] = 'Оценка должна быть от 1 до 10';
        } else {
            $_SESSION['flash_success'] = 'Оценка обновлена';
        }

        $this->redirect('/my-list');
        return '';
    }

    public function addReview(array $params): string
    {
        $this->requireAuth();
        $body = $params['_request']['body'];
        $id = $params['id'] ?? null;
        $review = trim($body['review'] ?? '');

        if (!$id) {
            $_SESSION['flash_error'] = 'ID обязателен';
        } elseif (empty($review)) {
            $_SESSION['flash_error'] = 'Текст рецензии не может быть пустым';
        } else {
            $_SESSION['flash_success'] = 'Рецензия добавлена';
        }

        $this->redirect('/my-list');
        return '';
    }

    public function remove(array $params): string
    {
        $this->requireAuth();
        $id = $params['id'] ?? null;

        if (!$id) {
            $_SESSION['flash_error'] = 'ID обязателен';
        } else {
            $_SESSION['flash_success'] = 'Дорама удалена из списка';
        }

        $this->redirect('/my-list');
        return '';
    }

    private function getUserDramas(int $userId): array
    {
        return [
            ['id' => 1, 'drama_id' => 1, 'title' => 'Игра в кальмара', 'poster' => '/uploads/posters/squid_game.jpg', 'country' => 'Корея', 'status' => 'Просмотрено', 'rating' => 9, 'review' => 'Очень захватывающий сериал!'],
            ['id' => 2, 'drama_id' => 2, 'title' => 'Бархатные руки', 'poster' => null, 'country' => 'Таиланд', 'status' => 'В процессе', 'rating' => null, 'review' => null],
            ['id' => 3, 'drama_id' => 3, 'title' => 'Алые сердца', 'poster' => null, 'country' => 'Китай', 'status' => 'В планах', 'rating' => null, 'review' => null]
        ];
    }
}