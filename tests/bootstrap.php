<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use DoramaTracker\Core\Config;
use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;


// Сбрасываем синглтоны
$reflection = new \ReflectionClass(Config::class);
$instanceProperty = $reflection->getProperty('instance');
$instanceProperty->setValue(null, null);

Database::reset();

// Загружаем тестовую конфигурацию
$config = Config::getInstance();
$configData = [
    'database' => [
        'connection' => 'sqlite',
        'path' => ':memory:'
    ],
    'logger' => [
        'level' => 'error',
        'file' => null  // null = отключить запись в файл
    ]
];

$reflection = new \ReflectionClass($config);
$property = $reflection->getProperty('config');
$property->setValue($config, $configData);

// Настраиваем логгер для тестов
Logger::init($config);

// Устанавливаем тестовую сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

// Убеждаемся, что SQLite расширение загружено
if (!extension_loaded('pdo_sqlite')) {
    echo "SQLite extension not loaded!\n";
    exit(1);
}