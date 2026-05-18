<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Router;
use PHPUnit\Framework\TestCase;
use DoramaTracker\Core\Config; // Добавьте эту строку


class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        // Сохраняем оригинальные значения $_SERVER
        $this->originalServer = $_SERVER;

        // Настраиваем тестовое окружение
        $_SERVER['REQUEST_METHOD'] = 'GET';

        $this->router = new Router();
    }

    protected function tearDown(): void
    {
        // Восстанавливаем оригинальные значения
        $_SERVER = $this->originalServer;
    }

    public function testAddRouteAndDispatch(): void
    {
        $this->router->addRoute('GET', '/test', function($params) {
            echo 'test';
        });

        $this->expectOutputString('test');
        $this->router->dispatch('/test', 'GET');
    }

    public function testRouteWithParams(): void
    {
        $this->router->addRoute('GET', '/user/{id}', function($params) {
            echo "User ID: " . ($params['id'] ?? 'none');
        });

        $this->expectOutputString('User ID: 123');
        $this->router->dispatch('/user/123', 'GET');
    }

    public function testRouteNotFound(): void
    {
        // Создаём новый роутер с отключённым debug режимом
        $config = \DoramaTracker\Core\Config::getInstance(); // Добавьте полный путь
        $reflection = new \ReflectionClass($config);
        $property = $reflection->getProperty('config');
        $configData = $property->getValue($config);
        $configData['app']['debug'] = false;
        $property->setValue($config, $configData);

        $router = new \DoramaTracker\Core\Router(); // Добавьте полный путь

        // Проверяем, что выводится 404 страница
        $this->expectOutputRegex('/404|Page Not Found/');
        $router->dispatch('/not-found', 'GET');
    }

    public function testDispatchWithPostMethod(): void
    {
        $this->router->addRoute('POST', '/test', function($params) {
            echo 'post test';
        });

        $this->expectOutputString('post test');
        $this->router->dispatch('/test', 'POST');
    }

    public function testDispatchWithMultipleParams(): void
    {
        $this->router->addRoute('GET', '/user/{id}/post/{postId}', function($params) {
            echo "User: {$params['id']}, Post: {$params['postId']}";
        });

        $this->expectOutputString('User: 123, Post: 456');
        $this->router->dispatch('/user/123/post/456', 'GET');
    }
}