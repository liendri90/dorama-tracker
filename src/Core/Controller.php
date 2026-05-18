<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use DoramaTracker\Core\Exceptions\AuthException;
use DoramaTracker\Core\Exceptions\NotFoundException;
use DoramaTracker\Enums\UserRole;

abstract class Controller
{
    protected ?array $currentUser = null;

    protected Config $config;

    public function __construct()
    {
        $this->config = Config::getInstance();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if (isset($_SESSION['user_id'])) {
            $this->currentUser = [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'] ?? '',
                'email' => $_SESSION['email'] ?? '',
                'avatar' => $_SESSION['avatar'] ?? null,
                'role' => $_SESSION['role'] ?? 'user'
            ];
        }
    }

    protected function render(string $view, array $data = []): string
    {
        extract($data);

        $currentUser = $this->currentUser;
        $config = $this->config;

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            Logger::error("View not found", ['view' => $view]);
            throw new NotFoundException('View not found: ' . $view);
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . '/../../views/layouts/main.php';
        if (file_exists($layoutFile)) {
            ob_start();
            require $layoutFile;
            return ob_get_clean();
        }

        return $content;
    }

    protected function json(array $data, int $statusCode = 200): string
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }

    protected function error(string $message, int $code = 400): string
    {
        Logger::warning($message, ['code' => $code]);
        return $this->json(['error' => $message], $code);
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!$this->currentUser) {
            Logger::warning("Unauthorized access attempt");
            throw new AuthException("Authentication required");
        }
    }

    protected function requireAdmin(): void
    {
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
            Logger::warning("Admin access denied - not logged in");
            header('Location: /login');
            exit;
        }

        if ($_SESSION['role'] !== UserRole::ADMIN->value) {
            Logger::warning("Admin access denied - wrong role", ['user' => $_SESSION['username'], 'role' => $_SESSION['role']]);
            header('Location: /dashboard');
            exit;
        }

        if ($this->currentUser === null) {
            $this->currentUser = [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'] ?? '',
                'email' => $_SESSION['email'] ?? '',
                'avatar' => $_SESSION['avatar'] ?? null,
                'role' => $_SESSION['role'] ?? 'user'
            ];
        }
    }

    protected function validateCsrfToken(string $token): void
    {
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            Logger::warning("CSRF validation failed");
            throw new \Exception("CSRF token validation failed", 403);
        }
    }
}
