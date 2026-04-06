<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class ProfileController extends Controller
{
    public function show(array $params): string
    {
        $username = $params['username'] ?? null;
        if (!$username) {
            return $this->render('profile/show', ['error' => 'Имя пользователя не указано']);
        }

        $user = $this->getUserByUsername($username);
        if (!$user) {
            return $this->render('profile/show', ['error' => 'Пользователь не найден']);
        }

        $isOwner = $this->currentUser && $this->currentUser['id'] === $user['id'];
        $stats = $this->getUserStats($user['id']);

        return $this->render('profile/show', [
            'profileUser' => $user,
            'stats' => $stats,
            'isOwner' => $isOwner
        ]);
    }

    public function myProfile(array $params): string
    {
        $this->requireAuth();
        $this->redirect('/profile/' . $this->currentUser['username']);
        return '';
    }

    public function uploadAvatar(array $params): string
    {
        $this->requireAuth();

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Ошибка загрузки файла';
            $this->redirect('/profile/' . $this->currentUser['username']);
            return '';
        }

        $file = $_FILES['avatar'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['flash_error'] = 'Допустимые форматы: JPG, PNG, GIF, WEBP';
            $this->redirect('/profile/' . $this->currentUser['username']);
            return '';
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $_SESSION['flash_error'] = 'Максимальный размер файла: 2MB';
            $this->redirect('/profile/' . $this->currentUser['username']);
            return '';
        }

        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'avatar_' . $this->currentUser['id'] . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $avatarUrl = '/uploads/avatars/' . $filename;
            $_SESSION['avatar'] = $avatarUrl;
            $_SESSION['flash_success'] = 'Аватар обновлен';
        } else {
            $_SESSION['flash_error'] = 'Ошибка сохранения файла';
        }

        $this->redirect('/profile/' . $this->currentUser['username']);
        return '';
    }

    public function update(array $params): string
    {
        $this->requireAuth();
        $body = $params['_request']['body'];
        $username = trim($body['username'] ?? '');

        if (strlen($username) < 3) {
            $_SESSION['flash_error'] = 'Имя пользователя минимум 3 символа';
        } else {
            if ($username !== $this->currentUser['username']) {
                $_SESSION['username'] = $username;
                $_SESSION['flash_success'] = 'Имя пользователя обновлено';
            }
        }

        $this->redirect('/profile/' . $username);
        return '';
    }

    private function getUserByUsername(string $username): ?array
    {
        // Заглушка — в реальности здесь был бы запрос к БД
        if ($username === 'admin') {
            return [
                'id' => 1,
                'username' => $username,
                'email' => 'admin@example.com',
                'avatar' => null,
                'bio' => 'Администратор',
                'registered_at' => '2024-01-15',
                'role' => 'admin'
            ];
        }

        if ($username === 'user') {
            return [
                'id' => 2,
                'username' => $username,
                'email' => 'user@example.com',
                'avatar' => null,
                'bio' => 'Люблю азиатские дорамы',
                'registered_at' => '2024-01-15',
                'role' => 'user'
            ];
        }

        return null;
    }

    private function getUserStats(int $userId): array
    {
        return [
            'total_watched' => 47,
            'total_episodes' => 620,
            'average_rating' => 8.2,
            'countries_stats' => [
                ['country' => 'Корея', 'count' => 25],
                ['country' => 'Япония', 'count' => 12],
                ['country' => 'Китай', 'count' => 7]
            ]
        ];
    }
}