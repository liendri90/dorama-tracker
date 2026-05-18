<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\CatalogController;
use DoramaTracker\Core\Database;
use DoramaTracker\Core\Config;
use PHPUnit\Framework\TestCase;

class CatalogControllerTest extends TestCase
{
    private CatalogController $controller;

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

        $this->controller = new CatalogController();
    }

    private function createTables(): void
    {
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
    }

    private function seedData(): void
    {
        $this->db->execute(
            "INSERT INTO dramas (title, country, country_flag, year, episodes) 
             VALUES ('Test Drama', 'Корея', 'kr', 2024, 16)"
        );
    }

    public function testIndexReturnsCatalog(): void
    {
        $_GET['page'] = '1';

        $response = $this->controller->index([]);

        $this->assertIsString($response);
        $this->assertStringContainsString('Test Drama', $response);
    }

    public function testShowReturnsDramaDetails(): void
    {
        $params = ['id' => '1'];

        $response = $this->controller->show($params);

        $this->assertIsString($response);
        $this->assertStringContainsString('Test Drama', $response);
    }
}