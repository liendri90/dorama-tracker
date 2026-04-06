<?php

namespace DoramaTracker\Core;

class Router {
    private array $routes = [];

    public function addRoute(string $method, string $path, callable|array $handler): void {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    private function getRequestParams(): array {
        $params = [];
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $params = $_GET;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (strpos($contentType, 'application/json') !== false) {
                $input = file_get_contents('php://input');
                $params = json_decode($input, true) ?? [];
            } else {
                $params = $_POST;
            }
        }
        if (in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'DELETE', 'PATCH'])) {
            $input = file_get_contents('php://input');
            parse_str($input, $params);
        }
        return $params;
    }

    public function dispatch(string $url, string $method): void {
        $url = '/' . trim($url, '/');
        if ($url === '') $url = '/';
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (preg_match($route['pattern'], $url, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $requestParams = $this->getRequestParams();
                $params['_request'] = [
                    'method' => $method,
                    'uri' => $url,
                    'query' => $_GET,
                    'body' => $requestParams
                ];
                $handler = $route['handler'];
                if (is_callable($handler)) {
                    echo call_user_func($handler, $params);
                } elseif (is_array($handler) && count($handler) === 2) {
                    $controller = new $handler[0]();
                    $method = $handler[1];
                    echo $controller->$method($params);
                }
                return;
            }
        }
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
}