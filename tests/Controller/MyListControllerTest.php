<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\MyListController;
use DoramaTracker\Repositories\UserDramaRepository;
use PHPUnit\Framework\TestCase;

class MyListControllerTest extends TestCase
{
    private MyListController $controller;
    private UserDramaRepository $userDramaRepository;

    protected function setUp(): void
    {
        $this->userDramaRepository = $this->createMock(UserDramaRepository::class);
        $this->controller = $this->getMockBuilder(MyListController::class)
            ->setConstructorArgs([$this->userDramaRepository])
            ->onlyMethods(['requireAuth', 'render', 'redirect', 'validateCsrfToken'])
            ->getMock();
    }

    public function testIndexWithLoggedInUser(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('render')
            ->with('my-list/index', $this->arrayHasKey('dramas'));

        $response = $this->controller->index([]);
        $this->assertIsString($response);
    }

    public function testAddDramaWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/my-list');

        $params = [
            '_request' => [
                'body' => [
                    'drama_id' => '1',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->add($params);
        $this->assertSame('', $response);
    }

    public function testUpdateStatusWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/my-list');

        $params = [
            'id' => '1',
            '_request' => [
                'body' => [
                    'status' => 'Просмотрено',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->updateStatus($params);
        $this->assertSame('', $response);
    }

    public function testUpdateRatingWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/my-list');

        $params = [
            'id' => '1',
            '_request' => [
                'body' => [
                    'rating' => '9',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->updateRating($params);
        $this->assertSame('', $response);
    }

    public function testRemoveDramaWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/my-list');

        $params = ['id' => '1'];

        $response = $this->controller->remove($params);
        $this->assertSame('', $response);
    }
}