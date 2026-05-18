<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\FriendsController;
use PHPUnit\Framework\TestCase;

class FriendsControllerTest extends TestCase
{
    public function testIndexRedirectsWhenNotLoggedIn(): void
    {
        $_SESSION = [];

        // Создаём частичный мок контроллера
        $controller = $this->getMockBuilder(FriendsController::class)
            ->onlyMethods(['render', 'requireAuth'])
            ->getMock();

        // Ожидаем, что requireAuth выбросит исключение
        $controller->expects($this->once())
            ->method('requireAuth')
            ->willThrowException(new \DoramaTracker\Core\Exceptions\AuthException('Authentication required'));

        // Ожидаем, что render не будет вызван
        $controller->expects($this->never())
            ->method('render');

        // Проверяем, что исключение выбрасывается
        $this->expectException(\DoramaTracker\Core\Exceptions\AuthException::class);
        $this->expectExceptionMessage('Authentication required');

        $controller->index([]);
    }

    public function testIndexWithLoggedInUser(): void
    {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'testuser';
        $_SESSION['role'] = 'user';

        // Создаём контроллер с моками через конструктор
        $controller = $this->getMockBuilder(FriendsController::class)
            ->onlyMethods(['render'])
            ->getMock();

        // Мокаем render чтобы вернуть строку
        $controller->expects($this->once())
            ->method('render')
            ->with('friends/index', $this->arrayHasKey('friends'))
            ->willReturn('rendered content');

        $result = $controller->index([]);
        $this->assertEquals('rendered content', $result);
    }

    public function testSendRequestWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $controller = $this->getMockBuilder(FriendsController::class)
            ->onlyMethods(['requireAuth', 'render', 'redirect', 'validateCsrfToken'])
            ->getMock();

        $controller->expects($this->once())
            ->method('requireAuth');

        $controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $controller->expects($this->once())
            ->method('redirect')
            ->with('/friends');

        $params = [
            'userId' => '2',
            '_request' => [
                'body' => [
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $controller->sendRequest($params);
        $this->assertSame('', $response);
    }

    public function testAcceptRequestWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $controller = $this->getMockBuilder(FriendsController::class)
            ->onlyMethods(['requireAuth', 'render', 'redirect', 'validateCsrfToken'])
            ->getMock();

        $controller->expects($this->once())
            ->method('requireAuth');

        $controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $controller->expects($this->once())
            ->method('redirect')
            ->with('/friends');

        $params = [
            'requestId' => '1',
            '_request' => [
                'body' => [
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $controller->acceptRequest($params);
        $this->assertSame('', $response);
    }
}