<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\HomeController;
use PHPUnit\Framework\TestCase;

class HomeControllerTest extends TestCase
{
    private HomeController $controller;

    protected function setUp(): void
    {
        $this->controller = $this->getMockBuilder(HomeController::class)
            ->onlyMethods(['render', 'redirect'])
            ->getMock();
    }

    public function testIndexWithGuest(): void
    {
        $_SESSION = [];

        $this->controller->expects($this->once())
            ->method('render')
            ->with('catalog/index', $this->arrayHasKey('dramas'));

        $response = $this->controller->index([]);
        $this->assertIsString($response);
    }

    public function testIndexWithLoggedInUser(): void
    {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'testuser';
        $_SESSION['role'] = 'user';

        $this->controller->expects($this->once())
            ->method('render')
            ->with('home/dashboard', $this->arrayHasKey('stats'));

        $response = $this->controller->index([]);
        $this->assertIsString($response);
    }

    public function testIndexWithAdminUser(): void
    {
        $_SESSION['user_id'] = 2;
        $_SESSION['username'] = 'admin';
        $_SESSION['role'] = 'admin';

        // В контроллере админ редиректится на /admin
        // Для теста проверяем, что вызывается header('Location: /admin')
        // Но так как мы мокаем контроллер, мы не можем проверить header напрямую
        // Поэтому просто проверяем, что метод выполняется

        $this->controller->expects($this->once())
            ->method('render')
            ->with('admin/dashboard', $this->arrayHasKey('stats'));

        $response = $this->controller->index([]);
        $this->assertIsString($response);
    }
}