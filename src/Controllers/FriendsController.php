<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class FriendsController extends Controller
{
    public function index(array $params): string
    {
        $this->requireAuth();

        $friends = $this->getUserFriends($this->currentUser['id']);
        $pendingRequests = $this->getPendingRequests($this->currentUser['id']);

        return $this->render('friends/index', [
            'friends' => $friends,
            'pendingRequests' => $pendingRequests
        ]);
    }

    public function search(array $params): string
    {
        $this->requireAuth();
        $query = trim($_GET['q'] ?? '');

        if (strlen($query) < 2) {
            return $this->json(['error' => 'Минимум 2 символа для поиска'], 400);
        }

        $users = [
            ['id' => 6, 'username' => 'drama_queen', 'avatar' => null],
            ['id' => 7, 'username' => 'asian_drama_lover', 'avatar' => null]
        ];

        return $this->json(['users' => $users]);
    }

    public function sendRequest(array $params): string
    {
        $this->requireAuth();
        $userId = $params['userId'] ?? null;

        if (!$userId) {
            $_SESSION['flash_error'] = 'ID пользователя обязателен';
        } elseif ($userId == $this->currentUser['id']) {
            $_SESSION['flash_error'] = 'Нельзя добавить себя в друзья';
        } else {
            $_SESSION['flash_success'] = 'Заявка отправлена';
        }

        $this->redirect('/friends');
        return '';
    }

    public function acceptRequest(array $params): string
    {
        $this->requireAuth();
        $requestId = $params['requestId'] ?? null;

        if (!$requestId) {
            $_SESSION['flash_error'] = 'ID заявки обязателен';
        } else {
            $_SESSION['flash_success'] = 'Заявка принята';
        }

        $this->redirect('/friends');
        return '';
    }

    public function rejectRequest(array $params): string
    {
        $this->requireAuth();
        $requestId = $params['requestId'] ?? null;

        if (!$requestId) {
            $_SESSION['flash_error'] = 'ID заявки обязателен';
        } else {
            $_SESSION['flash_success'] = 'Заявка отклонена';
        }

        $this->redirect('/friends');
        return '';
    }

    public function remove(array $params): string
    {
        $this->requireAuth();
        $friendId = $params['friendId'] ?? null;

        if (!$friendId) {
            $_SESSION['flash_error'] = 'ID друга обязателен';
        } else {
            $_SESSION['flash_success'] = 'Друг удален';
        }

        $this->redirect('/friends');
        return '';
    }

    private function getUserFriends(int $userId): array
    {
        return [
            ['id' => 2, 'username' => 'drama_lover', 'avatar' => null, 'total_watched' => 89],
            ['id' => 3, 'username' => 'k_drama_fan', 'avatar' => null, 'total_watched' => 34]
        ];
    }

    private function getPendingRequests(int $userId): array
    {
        return [
            ['id' => 1, 'user_id' => 4, 'username' => 'new_fan', 'avatar' => null, 'created_at' => '2024-01-14']
        ];
    }
}