<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\DTO\DramaDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Exceptions\AuthException;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Core\Logger;
use DoramaTracker\Repositories\UserDramaRepository;
use DoramaTracker\Repositories\DramaRepository;
use DoramaTracker\Core\Attributes\Route;
use DoramaTracker\Enums\DramaStatus;

class MyListController extends Controller
{
    private readonly UserDramaRepository $userDramaRepository;

    private readonly DramaRepository $dramaRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userDramaRepository = new UserDramaRepository();
        $this->dramaRepository = new DramaRepository();
    }

    #[Route('/my-list')]
    public function index(array $params): string
    {
        try {
            $this->requireAuth();

            $items = $this->userDramaRepository->getUserDramas($this->currentUser['id']);
            $itemsArray = [];
            foreach ($items as $item) {
                $itemData = $item->toArray();
                $itemData['poster_url'] = $itemData['poster'] ?? '/images/default-poster.jpg';
                $itemsArray[] = $itemData;
            }

            $stats = [
                'total' => count($itemsArray),
                'watched' => count(array_filter($itemsArray, fn($i): bool => $i['status'] === DramaStatus::WATCHED->value)),
                'in_progress' => count(array_filter($itemsArray, fn($i): bool => $i['status'] === DramaStatus::IN_PROGRESS->value)),
                'planning' => count(array_filter($itemsArray, fn($i): bool => $i['status'] === DramaStatus::PLANNING->value))
            ];

            $statuses = array_map(fn(DramaStatus $status) => $status->value, DramaStatus::cases());

            Logger::debug("User list viewed", ['user_id' => $this->currentUser['id'], 'total' => $stats['total']]);

            return $this->render('my-list/index', [
                'items' => $itemsArray,
                'stats' => $stats,
                'statuses' => $statuses
            ]);
        } catch (AuthException $e) {
            throw $e;
        } catch (\Exception $e) {
            Logger::error("Failed to load user list", [
                'user_id' => $this->currentUser['id'] ?? null,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    #[Route('/my-list/add', methods: 'POST')]
    public function add(array $params): string
    {
        try {
            $this->requireAuth();

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $dramaId = filter_var($body['drama_id'] ?? null, FILTER_VALIDATE_INT);

            if (!$dramaId || $dramaId <= 0) {
                throw new ValidationException('ID дорамы должен быть положительным числом');
            }

            $drama = $this->dramaRepository->findById($dramaId);
            if (!$drama instanceof DramaDTO) {
                throw new ValidationException('Дорама с таким ID не найдена');
            }

            if ($this->userDramaRepository->exists($this->currentUser['id'], $dramaId)) {
                throw new ValidationException('Дорама уже есть в вашем списке');
            }

            $success = $this->userDramaRepository->add($this->currentUser['id'], $dramaId);

            if ($success) {
                Logger::info("Drama added to user list", [
                    'user_id' => $this->currentUser['id'],
                    'drama_id' => $dramaId,
                    'drama_title' => $drama->title
                ]);
                $_SESSION['flash_success'] = sprintf("Дорама '%s' добавлена в ваш список", $drama->title);
            } else {
                throw new \Exception('Failed to add drama');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            Logger::warning("Failed to add drama to list", [
                'user_id' => $this->currentUser['id'] ?? null,
                'drama_id' => $dramaId ?? null,
                'error' => $e->getMessage()
            ]);
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при добавлении дорамы';
            Logger::error("Unexpected error while adding drama", [
                'user_id' => $this->currentUser['id'] ?? null,
                'error' => $e->getMessage()
            ]);
        }

        $this->redirect('/my-list');
        return '';
    }

    #[Route('/my-list/{id}/status', methods: 'PUT')]
    public function updateStatus(array $params): string
    {
        try {
            $this->requireAuth();

            $id = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $status = $body['status'] ?? null;

            if (!$id || $id <= 0) {
                throw new ValidationException('ID записи обязателен');
            }

            $statusEnum = DramaStatus::tryFrom($status);
            if (!$statusEnum) {
                throw new ValidationException('Некорректный статус');
            }

            $success = $this->userDramaRepository->updateStatus($id, $status);

            if ($success) {
                Logger::info("Drama status updated", [
                    'user_id' => $this->currentUser['id'],
                    'list_item_id' => $id,
                    'new_status' => $status
                ]);
                $_SESSION['flash_success'] = 'Статус дорамы обновлен';
            } else {
                throw new \Exception('Failed to update status');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при обновлении статуса';
            Logger::error("Status update error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/my-list');
        return '';
    }

    #[Route('/my-list/{id}/rating', methods: 'PUT')]
    public function updateRating(array $params): string
    {
        try {
            $this->requireAuth();

            $id = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
            $body = $params['_request']['body'];
            $rating = isset($body['rating']) ? filter_var($body['rating'], FILTER_VALIDATE_INT) : null;

            if (!$id || $id <= 0) {
                throw new ValidationException('ID записи обязателен');
            }

            if ($rating !== null && ($rating < 1 || $rating > 10)) {
                throw new ValidationException('Оценка должна быть от 1 до 10');
            }

            $success = $this->userDramaRepository->updateRating($id, $rating);

            if ($success) {
                Logger::info("Drama rating updated", [
                    'user_id' => $this->currentUser['id'],
                    'list_item_id' => $id,
                    'rating' => $rating
                ]);
                $_SESSION['flash_success'] = $rating ? sprintf('Оценка %d/10 сохранена', $rating) : 'Оценка удалена';
            } else {
                throw new \Exception('Failed to update rating');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при обновлении оценки';
            Logger::error("Rating update error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/my-list');
        return '';
    }

    #[Route('/my-list/{id}/review', methods: 'POST')]
    public function addReview(array $params): string
    {
        try {
            $this->requireAuth();

            $id = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
            $body = $params['_request']['body'];
            $review = trim($body['review'] ?? '');

            if (!$id || $id <= 0) {
                throw new ValidationException('ID записи обязателен');
            }

            if ($review === '' || $review === '0') {
                throw new ValidationException('Текст рецензии не может быть пустым');
            }

            if (strlen($review) > 1000) {
                throw new ValidationException('Рецензия не может превышать 1000 символов');
            }

            $success = $this->userDramaRepository->addReview($id, $review);

            if ($success) {
                Logger::info("Review added to drama", [
                    'user_id' => $this->currentUser['id'],
                    'list_item_id' => $id,
                    'review_length' => strlen($review)
                ]);
                $_SESSION['flash_success'] = 'Рецензия успешно добавлена';
            } else {
                throw new \Exception('Failed to add review');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при добавлении рецензии';
            Logger::error("Review addition error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/my-list');
        return '';
    }

    #[Route('/my-list/{id}', methods: 'DELETE')]
    public function remove(array $params): string
    {
        try {
            $this->requireAuth();

            $id = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);

            if (!$id || $id <= 0) {
                throw new ValidationException('ID записи обязателен');
            }

            $success = $this->userDramaRepository->remove($id);

            if ($success) {
                Logger::info("Drama removed from user list", [
                    'user_id' => $this->currentUser['id'],
                    'list_item_id' => $id
                ]);
                $_SESSION['flash_success'] = 'Дорама удалена из вашего списка';
            } else {
                throw new \Exception('Failed to remove drama');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при удалении';
            Logger::error("Remove drama error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/my-list');
        return '';
    }
}
