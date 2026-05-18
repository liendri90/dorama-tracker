<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Database;
use DoramaTracker\DTO\DramaDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Logger;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Repositories\DramaRepository;
use DoramaTracker\Core\Attributes\Route;
use DoramaTracker\Enums\CountryCode;

class AdminController extends Controller
{
    private readonly DramaRepository $dramaRepository;

    public function __construct(?DramaRepository $dramaRepository = null)
    {
        parent::__construct();
        $this->dramaRepository = $dramaRepository ?? new DramaRepository();
    }

    #[Route('/admin')]
    public function index(array $params): string
    {
        try {
            $this->requireAdmin();

            $db = Database::getInstance();

            $stmt = $db->execute("SELECT COUNT(*) as count FROM users");
            $totalUsers = $stmt->fetch()['count'];

            $stmt = $db->execute("SELECT COUNT(*) as count FROM dramas");
            $totalDramas = $stmt->fetch()['count'];

            $stmt = $db->execute("SELECT COUNT(*) as count FROM reviews");
            $totalReviews = $stmt->fetch()['count'];

            return $this->render('admin/index', [
                'totalUsers' => $totalUsers,
                'totalDramas' => $totalDramas,
                'totalReviews' => $totalReviews,
            ]);
        } catch (\Exception $exception) {
            Logger::error("Admin index error", ['error' => $exception->getMessage()]);
            return $this->render('admin/index', ['error' => 'Доступ запрещен. Требуются права администратора.']);
        }
    }

    #[Route('/admin/dramas')]
    public function dramas(array $params): string
    {
        try {
            $this->requireAdmin();

            $page = (int) ($_GET['page'] ?? 1);
            $search = trim($_GET['search'] ?? '');

            $result = $this->dramaRepository->getAll($page, 20, $search ?: null, null);

            return $this->render('admin/dramas', [
                'dramas' => $result['data'],
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                    'total' => $result['total'],
                ],
                'search' => $search,
            ]);
        } catch (\Exception $exception) {
            Logger::error("Admin dramas error", ['error' => $exception->getMessage()]);
            return $this->render('admin/dramas', ['error' => 'Ошибка загрузки списка дорам']);
        }
    }

    #[Route('/admin/dramas/add', methods: 'POST')]
    public function addDrama(array $params): string
    {
        try {
            $this->requireAdmin();

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');

            if (empty($body['title']) || empty($body['country']) || empty($body['country_flag'])) {
                throw new ValidationException('Название, страна и флаг обязательны');
            }

            $countryFlag = strtolower((string) $body['country_flag']);
            $countryEnum = CountryCode::tryFrom($countryFlag);
            if (!$countryEnum) {
                $availableCodes = implode(', ', array_map(fn($c) => $c->value, CountryCode::cases()));
                throw new ValidationException("Некорректный код страны. Доступные: {$availableCodes}");
            }

            $db = Database::getInstance();
            $sql = "INSERT INTO dramas (title, country, country_flag, year, episodes, description) 
                    VALUES (:title, :country, :country_flag, :year, :episodes, :description)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                'title' => $body['title'],
                'country' => $body['country'],
                'country_flag' => $countryFlag,
                'year' => empty($body['year']) ? null : (int) $body['year'],
                'episodes' => empty($body['episodes']) ? 0 : (int) $body['episodes'],
                'description' => $body['description'] ?? null,
            ]);

            $_SESSION['flash_success'] = sprintf("Дорама '%s' успешно добавлена", $body['title']);
            Logger::info("Drama added by admin", [
                'title' => $body['title'],
                'admin' => $this->currentUser['username'],
            ]);
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Ошибка при добавлении дорамы';
            Logger::error("Admin add drama error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/admin/dramas');
        return '';
    }

    #[Route('/admin/dramas/edit/{id}')]
    public function editDramaForm(array $params): string
    {
        try {
            $this->requireAdmin();

            $id = $params['id'] ?? null;
            if (!$id) {
                throw new ValidationException('ID дорамы не указан');
            }

            $drama = $this->dramaRepository->findById((int) $id);
            if (!$drama instanceof DramaDTO) {
                throw new ValidationException('Дорама не найдена');
            }

            return $this->render('admin/drama_edit', ['drama' => $drama->toArray()]);
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            $this->redirect('/admin/dramas');
            return '';
        } catch (\Exception $e) {
            Logger::error("Admin edit drama form error", ['error' => $e->getMessage()]);
            $_SESSION['flash_error'] = 'Ошибка при загрузке формы редактирования';
            $this->redirect('/admin/dramas');
            return '';
        }
    }

    #[Route('/admin/dramas/edit/{id}', methods: 'PUT')]
    public function updateDrama(array $params): string
    {
        try {
            $this->requireAdmin();

            $id = $params['id'] ?? null;
            if (!$id) {
                throw new ValidationException('ID дорамы не указан');
            }

            $drama = $this->dramaRepository->findById((int) $id);
            if (!$drama instanceof DramaDTO) {
                throw new ValidationException('Дорама не найдена');
            }

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');

            $db = Database::getInstance();
            $sql = "UPDATE dramas SET 
                        title = :title,
                        country = :country,
                        country_flag = :country_flag,
                        year = :year,
                        episodes = :episodes,
                        description = :description
                    WHERE id = :id";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                'title' => $body['title'],
                'country' => $body['country'],
                'country_flag' => strtolower((string) $body['country_flag']),
                'year' => empty($body['year']) ? null : (int) $body['year'],
                'episodes' => empty($body['episodes']) ? 0 : (int) $body['episodes'],
                'description' => $body['description'] ?? null,
                'id' => $id,
            ]);

            $_SESSION['flash_success'] = sprintf("Дорама '%s' успешно обновлена", $body['title']);
            Logger::info("Drama updated by admin", [
                'id' => $id,
                'admin' => $this->currentUser['username'],
            ]);
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            Logger::error("Admin update drama error", ['error' => $e->getMessage()]);
            $_SESSION['flash_error'] = 'Ошибка при обновлении дорамы';
        }

        $this->redirect('/admin/dramas');
        return '';
    }

    #[Route('/admin/dramas/{id}', methods: 'DELETE')]
    public function deleteDrama(array $params): string
    {
        try {
            $this->requireAdmin();

            $id = $params['id'] ?? null;
            if (!$id) {
                throw new ValidationException('ID дорамы не указан');
            }

            $db = Database::getInstance();
            $sql = "DELETE FROM dramas WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute(['id' => $id]);

            $_SESSION['flash_success'] = "Дорама успешно удалена";
            Logger::info("Drama deleted by admin", [
                'id' => $id,
                'admin' => $this->currentUser['username'],
            ]);
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = 'Ошибка при удалении дорамы';
            Logger::error("Admin delete drama error", ['error' => $exception->getMessage()]);
        }

        $this->redirect('/admin/dramas');
        return '';
    }

    #[Route('/admin/dramas/{id}/poster', methods: 'POST')]
    public function uploadPoster(array $params): string
    {
        try {
            $this->requireAdmin();

            $dramaId = $params['id'] ?? null;
            if (!$dramaId) {
                throw new ValidationException('ID дорамы не указан');
            }

            if (!isset($_FILES['poster']) || $_FILES['poster']['error'] !== UPLOAD_ERR_OK) {
                throw new ValidationException('Ошибка загрузки файла');
            }

            $file = $_FILES['poster'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($file['type'], $allowedTypes)) {
                throw new ValidationException('Допустимые форматы: JPG, PNG, WEBP');
            }

            $maxSize = $this->config->get('upload.max_size', 2097152);
            if ($file['size'] > $maxSize) {
                throw new ValidationException('Файл слишком большой');
            }

            $uploadDir = __DIR__ . '/../../public/uploads/posters/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
            $filename = 'poster_' . $dramaId . '_' . time() . '.' . $extension;
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $posterUrl = '/public/assets/uploads/posters/' . $filename;

                $db = Database::getInstance();
                $sql = "UPDATE dramas SET poster = :poster WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute(['poster' => $posterUrl, 'id' => $dramaId]);

                $_SESSION['flash_success'] = 'Постер успешно загружен';
                Logger::info("Poster uploaded by admin", [
                    'drama_id' => $dramaId,
                    'filename' => $filename,
                ]);
            } else {
                throw new \Exception('Ошибка сохранения файла');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Ошибка при загрузке постера';
            Logger::error("Poster upload error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/admin/dramas');
        return '';
    }
}