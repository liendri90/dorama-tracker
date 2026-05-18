#!/usr/bin/env php
<?php

declare(strict_types=1)

require_once __DIR__ . '/../vendor/autoload.php';

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Config;
use DoramaTracker\Core\Logger;
use Dotenv\Dotenv;

// Загружаем .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Инициализируем конфиг
$config = Config::getInstance();
$config->load(__DIR__ . '/../config/config.php');


Logger::init($config);

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();



    $connection->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        avatar VARCHAR(255),
        bio TEXT,
        role VARCHAR(20) DEFAULT 'user',
        created_at DATETIME DEFAULT (datetime('now', 'localtime')),
        updated_at DATETIME DEFAULT (datetime('now', 'localtime'))
    )
");

    $connection->exec("
    CREATE TABLE IF NOT EXISTS dramas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(200) NOT NULL UNIQUE,
        country VARCHAR(50) NOT NULL,
        country_flag VARCHAR(5) NOT NULL,
        poster VARCHAR(255),
        description TEXT,
        year INTEGER,
        episodes INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT (datetime('now', 'localtime')),
        updated_at DATETIME DEFAULT (datetime('now', 'localtime'))
    )
");

    $connection->exec("
    CREATE TABLE IF NOT EXISTS user_dramas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        drama_id INTEGER NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'В планах',
        rating INTEGER CHECK (rating >= 1 AND rating <= 10),
        review TEXT,
        created_at DATETIME DEFAULT (datetime('now', 'localtime')),
        updated_at DATETIME DEFAULT (datetime('now', 'localtime')),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (drama_id) REFERENCES dramas(id) ON DELETE CASCADE,
        UNIQUE(user_id, drama_id)
    )
");

    $connection->exec("
    CREATE TABLE IF NOT EXISTS friendships (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        friend_id INTEGER NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'pending',
        created_at DATETIME DEFAULT (datetime('now', 'localtime')),
        updated_at DATETIME DEFAULT (datetime('now', 'localtime')),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (friend_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE(user_id, friend_id)
    )
");

    $connection->exec("
    CREATE TABLE IF NOT EXISTS reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        drama_id INTEGER NOT NULL,
        rating INTEGER CHECK (rating >= 1 AND rating <= 10),
        content TEXT NOT NULL,
        created_at DATETIME DEFAULT (datetime('now', 'localtime')),
        updated_at DATETIME DEFAULT (datetime('now', 'localtime')),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (drama_id) REFERENCES dramas(id) ON DELETE CASCADE
    )
");

    $connection->exec("CREATE INDEX IF NOT EXISTS idx_users_username ON users(username)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_dramas_title ON dramas(title)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_dramas_country ON dramas(country_flag)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_user_dramas_user ON user_dramas(user_id)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_user_dramas_drama ON user_dramas(drama_id)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_friendships_user ON friendships(user_id)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_friendships_friend ON friendships(friend_id)");
    $connection->exec("CREATE INDEX IF NOT EXISTS idx_reviews_drama ON reviews(drama_id)");

    echo "\n=== All tables created successfully! ===\n";

} catch (Exception $e) {
    echo " Error: " . $e->getMessage() . "\n";
    exit(1);
}