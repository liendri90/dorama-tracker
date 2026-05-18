<?php

declare(strict_types=1);

namespace DoramaTracker\Controllers;

use DoramaTracker\DTO\UserDTO;
use DoramaTracker\Core\Controller;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Core\Logger;
use DoramaTracker\Repositories\UserRepository;
use DoramaTracker\Core\Attributes\Route;
use DoramaTracker\Enums\UserRole;
class AuthController extends Controller
{
    private readonly UserRepository $userRepository;

    public function __construct(?UserRepository $userRepository = null)
    {
        parent::__construct();
        $this->userRepository = $userRepository ?? new UserRepository();
    }

    #[Route('/login')]
    public function showLogin(array $params): string
    {
        try {
            if ($this->currentUser) {
                $this->redirect('/dashboard');
            }

            return $this->render('auth/login');
        } catch (\Exception $exception) {
            Logger::error("Failed to show login page", ['error' => $exception->getMessage()]);
            throw $exception;
        }
    }

    #[Route('/login', methods: 'POST')]
    public function login(array $params): string
    {
        try {
            if ($this->currentUser) {
                $this->redirect('/dashboard');
            }

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $email = trim($body['email'] ?? '');
            $password = $body['password'] ?? '';

            if ($email === '' || $email === '0' || empty($password)) {
                throw new ValidationException('Email и пароль обязательны');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new ValidationException('Некорректный формат email');
            }

            $user = $this->userRepository->verifyPassword($email, $password);

            if ($user instanceof UserDTO) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['email'] = $user->email;
                $_SESSION['role'] = $user->role;
                $_SESSION['avatar'] = $user->avatar;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                Logger::info("User logged in", ['email' => $email, 'user_id' => $user->id]);

                if ($user->role === UserRole::ADMIN->value) {
                    $this->redirect('/admin');
                } else {
                    $this->redirect('/dashboard');
                }

                return '';
            }

            Logger::warning("Failed login attempt", ['email' => $email]);
            return $this->render('auth/login', ['error' => 'Неверный email или пароль']);
        } catch (ValidationException $e) {
            return $this->render('auth/login', ['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            Logger::error("Login error", ['error' => $e->getMessage()]);
            return $this->render('auth/login', ['error' => 'Произошла ошибка при входе. Попробуйте позже.']);
        }
    }

    #[Route('/register')]
    public function showRegister(array $params): string
    {
        try {
            if ($this->currentUser) {
                $this->redirect('/dashboard');
            }

            return $this->render('auth/register');
        } catch (\Exception $exception) {
            Logger::error("Failed to show register page", ['error' => $exception->getMessage()]);
            throw $exception;
        }
    }

    #[Route('/register', methods: 'POST')]
    public function register(array $params): string
    {
        try {
            if ($this->currentUser) {
                $this->redirect('/dashboard');
            }

            $body = $params['_request']['body'];
            $this->validateCsrfToken($body['csrf_token'] ?? '');
            $username = trim($body['username'] ?? '');
            $email = trim($body['email'] ?? '');
            $password = $body['password'] ?? '';

            $errors = [];

            if ($username === '' || $username === '0' || ($email === '' || $email === '0') || empty($password)) {
                throw new ValidationException('Все поля обязательны для заполнения');
            }

            if (strlen($username) < 3) {
                $errors['username'] = 'Имя пользователя должно содержать минимум 3 символа';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Введите корректный email адрес';
            }

            if (strlen((string) $password) < 6) {
                $errors['password'] = 'Пароль должен содержать минимум 6 символов';
            }

            if ($this->userRepository->findByEmail($email) instanceof UserDTO) {
                $errors['email'] = 'Пользователь с таким email уже существует';
            }

            if ($this->userRepository->findByUsername($username) instanceof UserDTO) {
                $errors['username'] = 'Пользователь с таким именем уже существует';
            }

            if ($errors !== []) {
                throw new ValidationException('Ошибка валидации', $errors);
            }

            $user = $this->userRepository->create([
                'username' => $username,
                'email' => $email,
                'password' => $password,
            ]);

            if ($user instanceof UserDTO) {
                Logger::info("New user registered", ['username' => $username, 'email' => $email, 'user_id' => $user->id]);
                return $this->render('auth/login', [
                    'success' => 'Регистрация успешна! Теперь вы можете войти.',
                ]);
            }
            throw new \Exception('Failed to create user');
        } catch (ValidationException $e) {
            return $this->render('auth/register', [
                'error' => $e->getMessage(),
                'errors' => $e->getErrors(),
            ]);
        } catch (\Exception $e) {
            Logger::error("Registration error", ['error' => $e->getMessage()]);
            return $this->render('auth/register', [
                'error' => 'Произошла ошибка при регистрации. Попробуйте позже.',
            ]);
        }
    }

    #[Route('/logout', methods: 'POST')]
    public function logout(array $params): string
    {
        try {
            $userId = $_SESSION['user_id'] ?? null;
            $username = $_SESSION['username'] ?? null;

            session_destroy();

            Logger::info("User logged out", ['user_id' => $userId, 'username' => $username]);

            session_start();
            $_SESSION['flash_success'] = 'Вы успешно вышли из системы';
        } catch (\Exception $exception) {
            Logger::error("Logout error", ['error' => $exception->getMessage()]);
        }

        $this->redirect('/login');
        return '';
    }
}
