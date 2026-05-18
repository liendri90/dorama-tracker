<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => $_ENV['APP_NAME'] ?? 'DoramaTracker',
        'env' => $_ENV['APP_ENV'] ?? 'production',
        'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    ],
    'database' => [
        'connection' => $_ENV['DB_CONNECTION'] ?? 'sqlite',
        'path' => $_ENV['DB_PATH'] ?? __DIR__ . '/../database/dorama_tracker.sqlite',
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => $_ENV['DB_PORT'] ?? 5432,
        'name' => $_ENV['DB_NAME'] ?? 'dorama_tracker',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'pass' => $_ENV['DB_PASS'] ?? '',
        'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
    ],
    'upload' => [
        'max_size' => (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 2097152),
        'allowed_extensions' => explode(',', $_ENV['ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif,webp'),
    ],
    'logging' => [
        'path' => $_ENV['LOG_PATH'] ?? __DIR__ . '/../logs/app.log',
        'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
        'request_logging' => filter_var($_ENV['LOG_REQUESTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
        'request_log_level' => $_ENV['LOG_REQUEST_LEVEL'] ?? 'info',
        'skip_log_paths' => [
            '/assets/',
            '/uploads/',
            '/favicon.ico',
            '/robots.txt',
        ],
    ],
];