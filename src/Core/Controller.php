<?php

namespace DoramaTracker\Core;

abstract class Controller
{
    protected ?array $currentUser = null;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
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

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            return "View not found: $view";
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
        return $this->json(['error' => $message], $code);
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function requireAuth(): void
    {
        if (!$this->currentUser) {
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if ($this->currentUser['role'] !== 'admin') {
            $this->redirect('/dashboard');
        }
    }
}