<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\DTO\DramaDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Logger;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Repositories\DramaRepository;
use DoramaTracker\Repositories\ReviewRepository;
use DoramaTracker\Core\Attributes\Route;

class CatalogController extends Controller
{
    private DramaRepository $dramaRepository;

    private ReviewRepository $reviewRepository;

    public function __construct()
    {
        parent::__construct();
        $this->dramaRepository = new DramaRepository();
        $this->reviewRepository = new ReviewRepository();
    }

    #[Route('/catalog')]
    public function index(array $params): string
    {
        try {
            $page = (int)($_GET['page'] ?? 1);
            $search = trim($_GET['search'] ?? '');
            $country = $_GET['country'] ?? '';

            $result = $this->dramaRepository->getAll($page, 12, $search ?: null, $country ?: null);

            $dramas = [];
            foreach ($result['data'] as $drama) {
                $dramaData = $drama->toArray();
                $dramaData['poster_url'] = $dramaData['poster'] ?? '/images/default-poster.jpg';
                $dramas[] = $dramaData;
            }

            $countries = $this->dramaRepository->getCountries();

            return $this->render('catalog/index', [
                'dramas' => $dramas,
                'countries' => $countries,
                'search' => $search,
                'selectedCountry' => $country,
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                    'total' => $result['total']
                ]
            ]);
        } catch (\Exception $exception) {
            Logger::error("Catalog index error", ['error' => $exception->getMessage()]);
            return $this->render('catalog/index', [
                'dramas' => [],
                'countries' => [],
                'search' => '',
                'selectedCountry' => '',
                'error' => 'Ошибка загрузки каталога'
            ]);
        }
    }

    #[Route('/catalog/{id}')]
    public function show(array $params): string
    {
        try {
            $id = $params['id'] ?? null;
            if (!$id) {
                return $this->render('catalog/index', ['error' => 'ID сериала обязателен']);
            }

            $drama = $this->dramaRepository->findById((int)$id);
            if (!$drama instanceof DramaDTO) {
                return $this->render('catalog/index', ['error' => 'Сериал не найден']);
            }

            $dramaData = $drama->toArray();
            $dramaData['poster_url'] = $dramaData['poster'] ?? '/images/default-poster.jpg';
            $dramaData['avg_rating'] = $drama->avg_rating ?? 0;

            $reviews = $this->reviewRepository->getDramaReviews((int)$id);

            $userReview = null;
            $canReview = $this->currentUser !== null;
            if ($canReview) {
                $userReview = $this->reviewRepository->getUserReviewForDrama($this->currentUser['id'], (int)$id);
            }

            return $this->render('catalog/show', [
                'drama' => $dramaData,
                'reviews' => $reviews,
                'canReview' => $canReview,
                'userReview' => $userReview
            ]);
        } catch (\Exception $exception) {
            Logger::error("Catalog show error", ['id' => $params['id'] ?? null, 'error' => $exception->getMessage()]);
            return $this->render('catalog/index', ['error' => 'Ошибка загрузки информации о сериале']);
        }
    }

    #[Route('/catalog/{id}/review', methods: 'POST')]
    public function addReview(array $params): string
    {
        try {
            $this->requireAuth();

            $dramaId = $params['id'] ?? null;
            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $rating = (int)($body['rating'] ?? 0);
            $content = trim($body['content'] ?? '');

            if (!$dramaId) {
                throw new ValidationException('ID дорамы не указан');
            }

            if ($rating < 1 || $rating > 10) {
                throw new ValidationException('Оценка должна быть от 1 до 10');
            }

            if ($content === '' || $content === '0') {
                throw new ValidationException('Текст отзыва не может быть пустым');
            }

            if (strlen($content) > 2000) {
                throw new ValidationException('Отзыв не может превышать 2000 символов');
            }

            $existingReview = $this->reviewRepository->getUserReviewForDrama($this->currentUser['id'], (int)$dramaId);
            if ($existingReview) {
                throw new ValidationException('Вы уже оставляли отзыв на эту дораму');
            }

            $success = $this->reviewRepository->addReview(
                $this->currentUser['id'],
                (int)$dramaId,
                $rating,
                $content
            );

            if ($success) {
                $_SESSION['flash_success'] = 'Отзыв успешно добавлен!';
                Logger::info("Review added", [
                    'user_id' => $this->currentUser['id'],
                    'drama_id' => $dramaId,
                    'rating' => $rating
                ]);
            } else {
                throw new \Exception('Ошибка при добавлении отзыва');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Ошибка при добавлении отзыва';
            Logger::error("Add review error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/catalog/' . $dramaId);
        return '';
    }
}
