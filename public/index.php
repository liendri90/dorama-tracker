<?php

declare(strict_types=1);

use DoramaTracker\Core\Router;
use DoramaTracker\Core\Config;
use DoramaTracker\Core\Logger;

date_default_timezone_set('Europe/Moscow');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = Config::getInstance();
$config->load(__DIR__ . '/../config/config.php');

Logger::init($config);

if ($config->get('app.debug', false)) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) use ($config) {
    Logger::error("PHP Error", [
        'error' => $errstr,
        'file' => $errfile,
        'line' => $errline,
        'code' => $errno,
    ]);

    if ($config->get('app.debug', false)) {
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
});

set_exception_handler(function ($exception) use ($config) {
    Logger::critical("Unhandled exception", [
        'message' => $exception->getMessage(),
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
    ]);

    if ($config->get('app.debug', false)) {
        echo "<pre>";
        echo "Exception: " . get_class($exception) . "\n";
        echo "Message: " . $exception->getMessage() . "\n";
        echo "File: " . $exception->getFile() . ":" . $exception->getLine() . "\n";
        echo "Stack trace:\n" . $exception->getTraceAsString();
        echo "</pre>";
    } else {
        http_response_code(500);
        if (file_exists(__DIR__ . '/../views/errors/500.php')) {
            require __DIR__ . '/../views/errors/500.php';
        } else {
            echo "<h1>500 - Internal Server Error</h1>";
        }
    }
});

$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$path = str_replace($scriptName, '', $requestUri);
$path = trim(parse_url($path, PHP_URL_PATH), '/');
$_GET['url'] = $path ?: '/';

$router = new Router();

$router->register([
    \DoramaTracker\Controllers\AuthController::class,
    \DoramaTracker\Controllers\HomeController::class,
    \DoramaTracker\Controllers\ProfileController::class,
    \DoramaTracker\Controllers\MyListController::class,
    \DoramaTracker\Controllers\CatalogController::class,
    \DoramaTracker\Controllers\FriendsController::class,
    \DoramaTracker\Controllers\AdminController::class,
]);

$url = $_GET['url'] ?? '';
if (empty($url) && isset($_SERVER['PATH_INFO'])) {
    $url = ltrim($_SERVER['PATH_INFO'], '/');
}
if (empty($url)) {
    $url = '/';
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

$requestInfo = [
    'method' => $method,
    'path' => $url,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
    'user_id' => $_SESSION['user_id'] ?? null,
];

Logger::debug("Dispatching", $requestInfo);

$router->dispatch($url, $method, $requestInfo);