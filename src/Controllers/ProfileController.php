<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\DTO\UserDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Exceptions\NotFoundException;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Core\Logger;
use DoramaTracker\Repositories\UserRepository;
use DoramaTracker\Repositories\UserDramaRepository;
use DoramaTracker\Core\Attributes\Route;
use DoramaTracker\Enums\UserRole;

class ProfileController extends Controller
{
    private readonly UserRepository $userRepository;

    private readonly UserDramaRepository $userDramaRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userRepository = new UserRepository();
        $this->userDramaRepository = new UserDramaRepository();
    }

    #[Route('/profile/{username}')]
    public function show(array $params): string
    {
        try {
            $username = $params['username'] ?? null;

            if (!$username) {
                throw new ValidationException('Имя пользователя не указано');
            }

            $user = $this->userRepository->findByUsername($username);
            if (!$user instanceof UserDTO) {
                throw new NotFoundException(sprintf("Пользователь '%s' не найден", $username));
            }

            $isOwner = $this->currentUser && $this->currentUser['id'] === $user->id;
            $stats = $this->userDramaRepository->getUserStats($user->id);

            Logger::debug("Profile viewed", [
                'viewed_user' => $username,
                'viewer' => $this->currentUser['username'] ?? 'guest'
            ]);

            $profileData = $user->toArray();
            $profileData['role_label'] = UserRole::tryFrom($user->role)?->label() ?? $user->role;

            return $this->render('profile/show', [
                'profileUser' => $profileData,
                'stats' => $stats,
                'isOwner' => $isOwner
            ]);
        } catch (NotFoundException | ValidationException $e) {
            return $this->render('profile/show', ['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            Logger::error("Profile view error", ['error' => $e->getMessage()]);
            return $this->render('profile/show', ['error' => 'Произошла ошибка при загрузке профиля']);
        }
    }

    #[Route('/profile')]
    public function myProfile(array $params): string
    {
        $this->requireAuth();
        $this->redirect('/profile/' . $this->currentUser['username']);

        return '';
    }

    #[Route('/profile/avatar', methods: 'POST')]
    public function uploadAvatar(array $params): string
    {
        try {
            $this->requireAuth();

            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                $uploadErrors = [
                    UPLOAD_ERR_INI_SIZE => 'Файл превышает максимальный размер',
                    UPLOAD_ERR_FORM_SIZE => 'Файл превышает максимальный размер формы',
                    UPLOAD_ERR_PARTIAL => 'Файл был загружен не полностью',
                    UPLOAD_ERR_NO_FILE => 'Файл не был загружен',
                    UPLOAD_ERR_NO_TMP_DIR => 'Временная папка отсутствует',
                    UPLOAD_ERR_CANT_WRITE => 'Ошибка записи файла на диск',
                    UPLOAD_ERR_EXTENSION => 'Загрузка файла остановлена расширением PHP'
                ];

                $errorCode = $_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE;
                $errorMessage = $uploadErrors[$errorCode] ?? 'Неизвестная ошибка загрузки';

                throw new ValidationException($errorMessage);
            }

            $file = $_FILES['avatar'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = $this->config->get('upload.max_size', 2097152);

            if (!in_array($file['type'], $allowedTypes)) {
                throw new ValidationException('Допустимые форматы: JPG, PNG, GIF, WEBP');
            }

            if ($file['size'] > $maxSize) {
                $maxSizeMB = $maxSize / 1024 / 1024;
                throw new ValidationException(sprintf('Максимальный размер файла: %sMB', $maxSizeMB));
            }

            $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
                throw new \Exception('Не удалось создать директорию для загрузки');
            }

            $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($extension, $allowedExtensions)) {
                throw new ValidationException("Недопустимое 확장рение файла. Разрешены: " . implode(', ', $allowedExtensions));
            }

            $filename = 'avatar_' . $this->currentUser['id'] . '_' . time() . '.' . $extension;
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $avatarUrl = '/uploads/avatars/' . $filename;

                $success = $this->userRepository->updateAvatar($this->currentUser['id'], $avatarUrl);

                if ($success) {
                    $_SESSION['avatar'] = $avatarUrl;
                    $_SESSION['flash_success'] = 'Аватар успешно обновлен';
                    Logger::info("Avatar uploaded", [
                        'user_id' => $this->currentUser['id'],
                        'filename' => $filename,
                        'size' => $file['size']
                    ]);
                } else {
                    throw new \Exception('Ошибка при сохранении в базу данных');
                }
            } else {
                throw new \Exception('Ошибка при сохранении файла');
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            Logger::warning("Avatar upload validation failed", [
                'user_id' => $this->currentUser['id'] ?? null,
                'error' => $e->getMessage()
            ]);
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при загрузке аватара';
            Logger::error("Avatar upload error", [
                'user_id' => $this->currentUser['id'] ?? null,
                'error' => $e->getMessage()
            ]);
        }

        $this->redirect('/profile/' . $this->currentUser['username']);
        return '';
    }

    #[Route('/profile', methods: 'PUT')]
    public function update(array $params): string
    {
        try {
            $this->requireAuth();

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $username = trim($body['username'] ?? '');

            if (strlen($username) < 3) {
                throw new ValidationException('Имя пользователя должно содержать минимум 3 символа');
            }

            if (strlen($username) > 50) {
                throw new ValidationException('Имя пользователя не может превышать 50 символов');
            }

            if (!preg_match('/^\w+$/', $username)) {
                throw new ValidationException('Имя пользователя может содержать только буквы, цифры и underscore');
            }

            if ($username !== $this->currentUser['username']) {
                $existingUser = $this->userRepository->findByUsername($username);
                if ($existingUser && $existingUser->id !== $this->currentUser['id']) {
                    throw new ValidationException('Имя пользователя уже занято');
                }

                $success = $this->userRepository->updateUsername($this->currentUser['id'], $username);

                if ($success) {
                    $_SESSION['username'] = $username;
                    $_SESSION['flash_success'] = 'Имя пользователя успешно обновлено';
                    $this->currentUser['username'] = $username;

                    Logger::info("Username updated", [
                        'user_id' => $this->currentUser['id'],
                        'old_username' => $this->currentUser['username'],
                        'new_username' => $username
                    ]);
                } else {
                    throw new \Exception('Failed to update username');
                }
            }
        } catch (ValidationException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Произошла ошибка при обновлении профиля';
            Logger::error("Profile update error", ['error' => $e->getMessage()]);
        }

        $this->redirect('/profile/' . ($username ?? $this->currentUser['username']));
        return '';
    }
}
