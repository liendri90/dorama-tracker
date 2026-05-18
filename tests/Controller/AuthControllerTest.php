<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\AuthController;
use DoramaTracker\Repositories\UserRepository;
use DoramaTracker\Core\Database;
use DoramaTracker\Core\Config;
use PHPUnit\Framework\TestCase;

class AuthControllerTest extends TestCase
{
    private AuthController $controller;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $reflection = new \ReflectionClass(Config::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $reflection = new \ReflectionClass(Database::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $config = Config::getInstance();
        $reflection = new \ReflectionClass($config);
        $property = $reflection->getProperty('config');
        $property->setValue($config, [
            'database' => ['connection' => 'sqlite', 'path' => ':memory:']
        ]);

        $this->db = Database::getInstance();
        $this->createTables();
        $this->seedData();

        $this->userRepository = new UserRepository();
        $this->controller = new AuthController($this->userRepository);
    }

    private function createTables(): void
    {
        $this->db->execute("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                avatar VARCHAR(255),
                bio TEXT,
                role VARCHAR(20) DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");
    }

    private function seedData(): void
    {
        // Создаём пользователя с хешированным паролем
        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
        $this->db->execute(
            "INSERT INTO users (username, email, password_hash, role) 
             VALUES ('testuser', 'test@example.com', :password, 'user')",
            ['password' => $passwordHash]
        );
    }

    public function testLoginWithValidCredentialsRedirectsToDashboard(): void
    {
        $_SESSION['csrf_token'] = 'valid_token';

        $params = [
            '_request' => [
                'body' => [
                    'email' => 'test@example.com',
                    'password' => 'password123',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        // Перехватываем редирект
        ob_start();
        $response = $this->controller->login($params);
        ob_end_clean();

        // Проверяем, что сессия установлена
        $this->assertEquals(1, $_SESSION['user_id']);
        $this->assertEquals('testuser', $_SESSION['username']);
        $this->assertEquals('user', $_SESSION['role']);
    }

    public function testLoginWithInvalidCredentialsRendersError(): void
    {
        $_SESSION['csrf_token'] = 'valid_token';

        $params = [
            '_request' => [
                'body' => [
                    'email' => 'test@example.com',
                    'password' => 'wrongpassword',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->login($params);

        $this->assertIsString($response);
        $this->assertStringContainsString('Неверный email или пароль', $response);
    }
}