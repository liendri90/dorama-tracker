<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Controller;
use PHPUnit\Framework\TestCase;

class ControllerTest extends TestCase
{
    private Controller $controller;

    protected function setUp(): void
    {
        // Создаём анонимный класс для тестирования абстрактного Controller
        $this->controller = new class extends Controller {
            public function testRender(string $view, array $data = []): string
            {
                return $this->render($view, $data);
            }

            public function testJson(array $data, int $statusCode = 200): string
            {
                return $this->json($data, $statusCode);
            }

            public function testRedirect(string $url): void
            {
                $this->redirect($url);
            }

            public function testRequireAuth(): void
            {
                $this->requireAuth();
            }

            public function testRequireAdmin(): void
            {
                $this->requireAdmin();
            }

            public function testValidateCsrfToken(string $token): void
            {
                $this->validateCsrfToken($token);
            }
        };
    }

    public function testRenderWithValidView(): void
    {
        // Создаём временную view
        $viewDir = __DIR__ . '/../../../views/';
        if (!is_dir($viewDir)) {
            mkdir($viewDir, 0777, true);
        }

        $testView = $viewDir . 'test.php';
        file_put_contents($testView, 'Hello <?php echo $name; ?>');

        $result = $this->controller->testRender('test', ['name' => 'World']);
        $this->assertStringContainsString('Hello World', $result);

        unlink($testView);
    }

    public function testJsonMethod(): void
    {
        $result = $this->controller->testJson(['key' => 'value']);
        $this->assertJson($result);
        $this->assertStringContainsString('"key":"value"', $result);
    }

    public function testRequireAdminThrowsExceptionWhenNotAdmin(): void
    {
        $controller = new class extends Controller {
            public function testRequireAdmin(): void
            {
                $this->requireAdmin();
            }
        };

        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'user';
        $_SESSION['username'] = 'testuser'; // Добавьте эту строку

        $this->expectException(\DoramaTracker\Core\Exceptions\AuthException::class);
        $controller->testRequireAdmin();
    }

    public function testValidateCsrfTokenWithInvalidToken(): void
    {
        $controller = new class extends Controller {
            public function testValidateCsrfToken(string $token): void
            {
                $this->validateCsrfToken($token);
            }
        };

        $_SESSION['csrf_token'] = 'valid_token';

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('CSRF token validation failed');
        $controller->testValidateCsrfToken('invalid_token');
    }

    public function testRequireAuthThrowsExceptionWhenNotLoggedIn(): void
    {
        $controller = new class extends Controller {
            public function testRequireAuth(): void
            {
                $this->requireAuth();
            }
        };

        $_SESSION = [];

        $this->expectException(\DoramaTracker\Core\Exceptions\AuthException::class);
        $controller->testRequireAuth();
    }
}