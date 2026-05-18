<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use DoramaTracker\Core\Config;
use DoramaTracker\Core\Database;
use PHPUnit\Framework\TestCase;

abstract class BaseRepositoryTest extends TestCase
{
    protected Database $db;

    protected function setUp(): void
    {
        parent::setUp();

        // Сбрасываем синглтоны
        $this->resetSingletons();

        // Настраиваем конфиг
        $this->setupConfig();

        // Получаем экземпляр базы данных
        $this->db = Database::getInstance();

        // Создаём таблицы
        $this->createAllTables();
    }

    protected function tearDown(): void
    {
        $this->resetSingletons();
        Database::reset();
        parent::tearDown();
    }

    private function resetSingletons(): void
    {
        $reflection = new \ReflectionClass(Config::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $reflection = new \ReflectionClass(Database::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);
    }

    private function setupConfig(): void
    {
        $config = Config::getInstance();
        $reflection = new \ReflectionClass($config);
        $property = $reflection->getProperty('config');
        $property->setValue($config, [
            'database' => [
                'connection' => 'sqlite',
                'path' => ':memory:'
            ]
        ]);
    }

    protected function createAllTables(): void
    {
        // Сначала удаляем таблицы если есть
        $this->db->execute("DROP TABLE IF EXISTS friendships;");
        $this->db->execute("DROP TABLE IF EXISTS user_dramas;");
        $this->db->execute("DROP TABLE IF EXISTS reviews;");
        $this->db->execute("DROP TABLE IF EXISTS users;");
        $this->db->execute("DROP TABLE IF EXISTS dramas;");

        // Создаём таблицы по порядку
        $this->db->execute("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                avatar VARCHAR(255),
                bio TEXT,
                role VARCHAR(20) DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $this->db->execute("
            CREATE TABLE IF NOT EXISTS dramas (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title VARCHAR(200) NOT NULL UNIQUE,
                country VARCHAR(50) NOT NULL,
                country_flag VARCHAR(5) NOT NULL,
                poster VARCHAR(255),
                description TEXT,
                year INTEGER,
                episodes INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $this->db->execute("
            CREATE TABLE IF NOT EXISTS friendships (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                friend_id INTEGER NOT NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'pending',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (friend_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE(user_id, friend_id)
            );
        ");

        $this->db->execute("
            CREATE TABLE IF NOT EXISTS user_dramas (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                drama_id INTEGER NOT NULL,
                status VARCHAR(20) NOT NULL,
                rating INTEGER,
                review TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (drama_id) REFERENCES dramas(id) ON DELETE CASCADE
            );
        ");

        $this->db->execute("
            CREATE TABLE IF NOT EXISTS reviews (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                drama_id INTEGER NOT NULL,
                rating INTEGER NOT NULL,
                content TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (drama_id) REFERENCES dramas(id) ON DELETE CASCADE
            );
        ");
    }
}