<?php

declare(strict_types=1);

namespace Tests\Controller;

use DoramaTracker\Controllers\ProfileController;
use DoramaTracker\Repositories\UserRepository;
use PHPUnit\Framework\TestCase;

class ProfileControllerTest extends TestCase
{
    private ProfileController $controller;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->controller = $this->getMockBuilder(ProfileController::class)
            ->setConstructorArgs([$this->userRepository])
            ->onlyMethods(['requireAuth', 'render', 'redirect', 'validateCsrfToken'])
            ->getMock();
    }

    public function testShowExistingUser(): void
    {
        $this->controller->expects($this->once())
            ->method('render')
            ->with('profile/show', $this->arrayHasKey('user'));

        $params = ['username' => 'testuser'];
        $response = $this->controller->show($params);
        $this->assertIsString($response);
    }

    public function testShowNonExistingUser(): void
    {
        $this->controller->expects($this->once())
            ->method('render')
            ->with('profile/show', $this->arrayHasKey('error'));

        $params = ['username' => 'nonexistent'];
        $response = $this->controller->show($params);
        $this->assertIsString($response);
    }

    public function testUpdateWithValidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/profile/testuser');

        $params = [
            '_request' => [
                'body' => [
                    'username' => 'newusername',
                    'bio' => 'New bio',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->update($params);
        $this->assertSame('', $response);
    }

    public function testUpdateWithInvalidData(): void
    {
        $_SESSION['user_id'] = 1;

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('validateCsrfToken')
            ->with('valid_token');

        $this->controller->expects($this->once())
            ->method('render')
            ->with('profile/edit', $this->arrayHasKey('error'));

        $params = [
            '_request' => [
                'body' => [
                    'username' => '',
                    'bio' => 'New bio',
                    'csrf_token' => 'valid_token'
                ]
            ]
        ];

        $response = $this->controller->update($params);
        $this->assertIsString($response);
    }

    public function testMyProfileRedirectsToProfile(): void
    {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'testuser';

        $this->controller->expects($this->once())
            ->method('requireAuth');

        $this->controller->expects($this->once())
            ->method('redirect')
            ->with('/profile/testuser');

        $response = $this->controller->myProfile([]);
        $this->assertSame('', $response);
    }
}