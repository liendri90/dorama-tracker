<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\AdminController;
use DoramaTracker\Repositories\DramaRepository;
use DoramaTracker\Core\Database;
use DoramaTracker\Core\Config;
use PHPUnit\Framework\TestCase;

class AdminControllerTest extends TestCase
{
    private AdminController $controller;
    private DramaRepository $dramaRepository;

    protected function setUp(): void
    {
        // Сбрасываем синглтоны
        $reflection = new \ReflectionClass(Config::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $reflection = new \ReflectionClass(Database::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        // Настраиваем тестовую БД
        $config = Config::getInstance();
        $reflection = new \ReflectionClass($config);
        $property = $reflection->getProperty('config');
        $property->setValue($config, [
            'database' => ['connection' => 'sqlite', 'path' => ':memory:']
        ]);

        $this->db = Database::getInstance();
        $this->createTables();
        $this->seedData();

        // Создаём реальный контроллер
        $this->dramaRepository = new DramaRepository();
        $this->controller = new AdminController($this->dramaRepository);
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
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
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

    private function seedData(): void
    {
        // Создаём админа
        $this->db->execute(
            "INSERT INTO users (username, email, password_hash, role) 
             VALUES ('admin', 'admin@test.com', 'hash', 'admin')"
        );

        // Создаём дораму
        $this->db->execute(
            "INSERT INTO dramas (title, country, country_flag, year, episodes) 
             VALUES ('Test Drama', 'Корея', 'kr', 2024, 16)"
        );
    }

    public function testIndexReturnsDashboardWithStats(): void
    {
        $_SESSION = [
            'user_id' => 1,
            'username' => 'admin',
            'role' => 'admin'
        ];

        $response = $this->controller->index([]);

        $this->assertIsString($response);
        $this->assertStringContainsString('totalUsers', $response);
        $this->assertStringContainsString('totalDramas', $response);
    }

    public function testAddDramaActuallyInsertsDrama(): void
    {
        $_SESSION = [
            'user_id' => 1,
            'username' => 'admin',
            'role' => 'admin',
            'csrf_token' => 'valid_token'
        ];

        $params = [
            '_request' => [
                'body' => [
                    'title' => 'New Test Drama',
                    'country' => 'Корея',
                    'country_flag' => 'kr',
                    'year' => '2024',
                    'episodes' => '16',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        ob_start();
        $this->controller->addDrama($params);
        ob_end_clean();

        // Проверяем, что дорама появилась в БД
        $stmt = $this->db->execute("SELECT * FROM dramas WHERE title = 'New Test Drama'");
        $result = $stmt->fetch();
        $this->assertNotEmpty($result);
        $this->assertEquals('New Test Drama', $result['title']);
    }

    public function testDeleteDramaActuallyDeletesDrama(): void
    {
        $_SESSION = [
            'user_id' => 1,
            'username' => 'admin',
            'role' => 'admin',
            'csrf_token' => 'valid_token'
        ];

        $params = [
            'id' => '1',
            '_request' => [
                'body' => ['csrf_token' => 'valid_token']
            ]
        ];

        ob_start();
        $this->controller->deleteDrama($params);
        ob_end_clean();

        // Проверяем, что дорама удалена
        $stmt = $this->db->execute("SELECT * FROM dramas WHERE id = 1");
        $result = $stmt->fetch();
        $this->assertEmpty($result);
    }

    public function testDramasReturnsListOfDramas(): void
    {
        $_SESSION = [
            'user_id' => 1,
            'username' => 'admin',
            'role' => 'admin'
        ];
        $_GET['page'] = '1';

        $response = $this->controller->dramas([]);

        $this->assertIsString($response);
        $this->assertStringContainsString('Test Drama', $response);
    }
}