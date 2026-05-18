<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\DTO\UserDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Logger;
use DoramaTracker\Repositories\FriendshipRepository;
use DoramaTracker\Repositories\UserRepository;
use DoramaTracker\Core\Attributes\Route;

class FriendsController extends Controller
{
    private readonly FriendshipRepository $friendshipRepository;

    private readonly UserRepository $userRepository;

    public function __construct()
    {
        parent::__construct();
        $this->friendshipRepository = new FriendshipRepository();
        $this->userRepository = new UserRepository();
    }

    #[Route('/friends')]
    public function index(array $params): string
    {
        try {
            $this->requireAuth(); // Если не авторизован - выбросит исключение

            $friends = $this->friendshipRepository->getUserFriends($this->currentUser['id']);
            $pendingRequests = $this->friendshipRepository->getPendingRequests($this->currentUser['id']);

            return $this->render('friends/index', [
                'friends' => $friends,
                'pendingRequests' => $pendingRequests
            ]);
        } catch (\DoramaTracker\Core\Exceptions\AuthException $e) {
            // Пробрасываем исключение дальше
            throw $e;
        } catch (\Exception $exception) {
            Logger::error("Friends index error", ['error' => $exception->getMessage()]);
            return $this->render('friends/index', [
                'friends' => [],
                'pendingRequests' => [],
                'error' => 'Ошибка загрузки списка друзей'
            ]);
        }
    }

    #[Route('/friends/search')]
    public function search(array $params): string
    {
        try {
            $this->requireAuth();
            $query = trim($_GET['q'] ?? '');

            if (strlen($query) < 2) {
                return $this->json(['error' => 'Минимум 2 символа для поиска'], 400);
            }

            $users = $this->userRepository->search($query, $this->currentUser['id']);

            $usersData = [];
            foreach ($users as $user) {
                $usersData[] = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'avatar' => $user->avatar
                ];
            }

            return $this->json(['users' => $usersData]);
        } catch (\Exception $exception) {
            Logger::error("Friend search error", ['error' => $exception->getMessage()]);
            return $this->json(['error' => 'Ошибка поиска'], 500);
        }
    }

    #[Route('/friends/request/{userId}', methods: 'POST')]
    public function sendRequest(array $params): string
    {
        try {
            $this->requireAuth();
            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $userId = $params['userId'] ?? null;

            if (!$userId) {
                $_SESSION['flash_error'] = 'ID пользователя обязателен';
            } elseif ($userId == $this->currentUser['id']) {
                $_SESSION['flash_error'] = 'Нельзя добавить себя в друзья';
            } else {
                $targetUser = $this->userRepository->findById((int)$userId);
                if (!$targetUser instanceof UserDTO) {
                    $_SESSION['flash_error'] = 'Пользователь не найден';
                } elseif ($this->friendshipRepository->areFriends($this->currentUser['id'], (int)$userId)) {
                    $_SESSION['flash_error'] = 'Вы уже друзья';
                } elseif ($this->friendshipRepository->hasPendingRequest($this->currentUser['id'], (int)$userId)) {
                    $_SESSION['flash_error'] = 'Заявка уже отправлена';
                } else {
                    $success = $this->friendshipRepository->sendRequest($this->currentUser['id'], (int)$userId);
                    if ($success) {
                        $_SESSION['flash_success'] = sprintf("Заявка пользователю '%s' отправлена", $targetUser->username);
                        Logger::info("Friend request sent", [
                            'from_user' => $this->currentUser['id'],
                            'to_user' => $userId
                        ]);
                    } else {
                        $_SESSION['flash_error'] = 'Ошибка при отправке заявки';
                    }
                }
            }
        } catch (\Exception $exception) {
            Logger::error("Send friend request error", ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Произошла ошибка';
        }

        $this->redirect('/friends');
        return '';
    }

    #[Route('/friends/accept/{requestId}', methods: 'POST')]
    public function acceptRequest(array $params): string
    {
        try {
            $this->requireAuth();
            $requestId = $params['requestId'] ?? null;

            if (!$requestId) {
                $_SESSION['flash_error'] = 'ID заявки обязателен';
            } else {
                $success = $this->friendshipRepository->acceptRequest((int)$requestId);
                if ($success) {
                    $_SESSION['flash_success'] = 'Заявка принята';
                    Logger::info("Friend request accepted", ['request_id' => $requestId]);
                } else {
                    $_SESSION['flash_error'] = 'Ошибка при принятии заявки';
                }
            }
        } catch (\Exception $exception) {
            Logger::error("Accept friend request error", ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Произошла ошибка';
        }

        $this->redirect('/friends');
        return '';
    }

    #[Route('/friends/reject/{requestId}', methods: 'POST')]
    public function rejectRequest(array $params): string
    {
        try {
            $this->requireAuth();
            $requestId = $params['requestId'] ?? null;

            if (!$requestId) {
                $_SESSION['flash_error'] = 'ID заявки обязателен';
            } else {
                $success = $this->friendshipRepository->rejectRequest((int)$requestId);
                if ($success) {
                    $_SESSION['flash_success'] = 'Заявка отклонена';
                    Logger::info("Friend request rejected", ['request_id' => $requestId]);
                } else {
                    $_SESSION['flash_error'] = 'Ошибка при отклонении заявки';
                }
            }
        } catch (\Exception $exception) {
            Logger::error("Reject friend request error", ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Произошла ошибка';
        }

        $this->redirect('/friends');
        return '';
    }

    #[Route('/friends/{friendId}', methods: 'DELETE')]
    public function remove(array $params): string
    {
        try {
            $this->requireAuth();
            $friendId = $params['friendId'] ?? null;

            if (!$friendId) {
                $_SESSION['flash_error'] = 'ID друга обязателен';
            } else {
                $success = $this->friendshipRepository->removeFriend($this->currentUser['id'], (int)$friendId);
                if ($success) {
                    $_SESSION['flash_success'] = 'Друг удален из списка';
                    Logger::info("Friend removed", [
                        'user_id' => $this->currentUser['id'],
                        'friend_id' => $friendId
                    ]);
                } else {
                    $_SESSION['flash_error'] = 'Ошибка при удалении друга';
                }
            }
        } catch (\Exception $exception) {
            Logger::error("Remove friend error", ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Произошла ошибка';
        }

        $this->redirect('/friends');
        return '';
    }
}
