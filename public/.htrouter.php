<?php

declare(strict_types=1)

error_reporting(E_ALL);
ini_set('display_errors', 1);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

file_put_contents(__DIR__ . '/../logs/router_debug.log',
    date('Y-m-d H:i:s') . " - URI: " . $uri . "\n",
    FILE_APPEND
);

if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

$_GET['url'] = ltrim($uri, '/');
require_once __DIR__ . '/index.php';