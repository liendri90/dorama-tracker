<?php

require_once __DIR__ . '/../autoload.php';

use DoramaTracker\Core\Router;

$routes = require_once __DIR__ . '/../src/routes.php';

$router = new Router();

foreach ($routes as $route) {
    $router->addRoute($route['method'], $route['path'], $route['handler']);
}

$url = $_GET['url'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($url, $method);