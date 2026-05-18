<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use DoramaTracker\Core\Attributes\Route as RouteAttribute;
use DoramaTracker\Core\Exceptions\AppException;
use DoramaTracker\Core\Exceptions\NotFoundException;
use DoramaTracker\Core\Exceptions\ValidationException;
use DoramaTracker\Core\Exceptions\AuthException;
use DoramaTracker\Middleware\RequestLoggingMiddleware;
use ReflectionClass;

class Router
{
    private array $routes = [];

    private readonly Config $config;

    private readonly array $skipPaths;

    public function __construct()
    {
        $this->config = Config::getInstance();

        $this->skipPaths = $this->config->get('logging.skip_log_paths', [
            '/assets/',
            '/uploads/',
            '/favicon.ico',
            '/robots.txt',
        ]);
    }

    public function register(array $controllerClasses): void
    {
        foreach ($controllerClasses as $controllerClass) {
            $this->registerControllerRoutes($controllerClass);
        }
    }

    private function registerControllerRoutes(string $controllerClass): void
    {
        $reflection = new ReflectionClass($controllerClass);

        foreach ($reflection->getMethods() as $method) {
            $attributes = $method->getAttributes(RouteAttribute::class);

            foreach ($attributes as $attribute) {
                $route = $attribute->newInstance();

                $methods = (array) $route->methods;

                foreach ($methods as $httpMethod) {
                    $this->addRoute(
                        strtoupper((string) $httpMethod),
                        $route->path,
                        [$controllerClass, $method->getName()]
                    );
                }
            }
        }
    }

    public function addRoute(string $method, string $path, callable|array $handler): void
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    private function getRequestMethod(): string
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'POST' && isset($_POST['_method'])) {
            return strtoupper((string) $_POST['_method']);
        }

        return strtoupper($method);
    }

    private function getRequestParams(): array
    {
        $params = [];
        $method = $this->getRequestMethod();

        if ($method === 'GET') {
            $params = $_GET;
        }

        if ($method === 'POST') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (str_contains((string) $contentType, 'application/json')) {
                $input = file_get_contents('php://input');
                $params = json_decode($input, true) ?? [];
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new ValidationException("Invalid JSON data");
                }
            } else {
                $params = $_POST;
                unset($params['_method']);
            }
        }

        if (in_array($method, ['PUT', 'DELETE', 'PATCH'])) {
            $input = file_get_contents('php://input');

            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (str_contains((string) $contentType, 'application/json')) {
                $params = json_decode($input, true) ?? [];
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new ValidationException("Invalid JSON data");
                }
            } else {
                parse_str($input, $params);
            }
        }

        return $params;
    }

    public function shouldSkipLogging(string $path): bool
    {
        foreach ($this->skipPaths as $skipPath) {
            if (str_starts_with($path, (string) $skipPath)) {
                return true;
            }
        }

        return false;
    }

    public function dispatch(string $url, string $method, array $requestInfo = []): void
    {
        $url = '/' . trim($url, '/');
        if ($url === '') {
            $url = '/';
        }

        if ($this->shouldSkipLogging($url)) {
            $this->executeRoute($url, $method);
        } else {
            $loggingMiddleware = new RequestLoggingMiddleware(
                Logger::getLogger(),
                $requestInfo
            );

            $loggingMiddleware->handle(function () use ($url, $method): void {
                $this->executeRoute($url, $method);
            });
        }
    }

    private function executeRoute(string $url, string $method): void
    {
        try {
            $method = $method === 'POST' && isset($_POST['_method']) ? strtoupper((string) $_POST['_method']) : strtoupper($method);

            Logger::info("Route dispatch", ['url' => $url, 'method' => $method]);

            foreach ($this->routes as $route) {
                if ($route['method'] !== $method) {
                    continue;
                }

                if (preg_match($route['pattern'], $url, $matches)) {
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    $requestParams = $this->getRequestParams();
                    $params['_request'] = [
                        'method' => $method,
                        'uri' => $url,
                        'query' => $_GET,
                        'body' => $requestParams,
                    ];

                    $handler = $route['handler'];

                    if (is_callable($handler)) {
                        echo call_user_func($handler, $params);
                    } elseif (is_array($handler) && count($handler) === 2) {
                        $controller = new $handler[0]();
                        $methodName = $handler[1];
                        echo $controller->$methodName($params);
                    }

                    return;
                }
            }

            throw new NotFoundException(sprintf('Route not found: %s %s', $method, $url));
        } catch (NotFoundException $e) {
            $this->handleError($e, 404);
        } catch (ValidationException $e) {
            $this->handleError($e, 400);
        } catch (AuthException $e) {
            if ($e->getCode() === 401) {
                $this->redirectToLogin();
            } else {
                $this->handleError($e, $e->getCode());
            }
        } catch (AppException $e) {
            $this->handleError($e, $e->getCode() ?: 500);
        } catch (\Exception $e) {
            $this->handleError($e, 500);
        }
    }

    private function handleError(\Throwable $e, int $statusCode): void
    {
        $isDebug = $this->config->get('app.debug', false);

        Logger::error($e->getMessage(), [
            'exception' => $e::class,
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        http_response_code($statusCode);

        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode([
                'error' => $e->getMessage(),
                'code' => $statusCode,
                'debug' => $isDebug ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ] : null,
            ]);
            return;
        }

        if ($isDebug) {
            $debugView = __DIR__ . "/../../views/errors/debug.php";
            if (file_exists($debugView)) {
                $exception = $e;
                $errorCode = $statusCode;
                require $debugView;
                return;
            }
        }

        $errorView = __DIR__ . sprintf('/../../views/errors/%d.php', $statusCode);
        if (!file_exists($errorView)) {
            $errorView = __DIR__ . "/../../views/errors/error.php";
        }

        if (file_exists($errorView)) {
            $errorMessage = $isDebug ? $e->getMessage() : $this->getErrorMessage($statusCode);
            $errorCode = $statusCode;
            require $errorView;
        } else {
            echo sprintf('<h1>Error %d</h1>', $statusCode);
            echo sprintf('<p>%s</p>', $e->getMessage());
        }
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    private function getErrorMessage(int $code): string
    {
        $messages = [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Page Not Found',
            500 => 'Internal Server Error',
        ];

        return $messages[$code] ?? 'An error occurred';
    }

    private function redirectToLogin(): void
    {
        header('Location: /login');
        exit;
    }
}