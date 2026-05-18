<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use DoramaTracker\DTO\UserDTO;
use DoramaTracker\Repositories\UserRepository;

class UserRepositoryTest extends BaseRepositoryTest
{
    private UserRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new UserRepository();
    }

    public function testCreateAndFindByEmail(): void
    {
        $userData = [
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password123'
        ];

        $user = $this->repository->create($userData);
        $this->assertNotNull($user);
        $this->assertInstanceOf(UserDTO::class, $user);
    }

    public function testUpdateAvatar(): void
    {
        $user = $this->repository->create([
            'username' => 'avataruser',
            'email' => 'avatar@example.com',
            'password' => 'password123'
        ]);

        $avatarPath = 'public/assets/uploads/avatars/avatar.jpg';
        $success = $this->repository->updateAvatar($user->id, $avatarPath);
        $this->assertTrue($success);

        $updated = $this->repository->findById($user->id);
        $this->assertEquals($avatarPath, $updated->avatar);
    }

    public function testSearchUsers(): void
    {
        $user = $this->repository->create([
            'username' => 'searchuser',
            'email' => 'search@example.com',
            'password' => 'password123'
        ]);

        $users = $this->repository->search('search', $user->id);
        $this->assertIsArray($users);
    }

    public function testFindById(): void
    {
        $user = $this->repository->create([
            'username' => 'finduser',
            'email' => 'find@example.com',
            'password' => 'password123'
        ]);

        $found = $this->repository->findById($user->id);
        $this->assertInstanceOf(UserDTO::class, $found);
        $this->assertEquals($user->id, $found->id);
    }

    public function testUpdateUser(): void
    {
        $user = $this->repository->create([
            'username' => 'updateuser',
            'email' => 'update@example.com',
            'password' => 'password123'
        ]);

        $success = $this->repository->update($user->id, ['username' => 'updated', 'bio' => 'New bio']);
        $this->assertTrue($success);

        $updated = $this->repository->findById($user->id);
        $this->assertEquals('updated', $updated->username);
        $this->assertEquals('New bio', $updated->bio);
    }

    public function testFindByEmailNotFound(): void
    {
        $user = $this->repository->findByEmail('nonexistent@example.com');
        $this->assertNull($user);
    }

    public function testCreateUserWithDuplicateEmail(): void
    {
        $this->repository->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $this->expectException(\PDOException::class);
        $this->repository->create([
            'username' => 'anotheruser',
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);
    }

    public function testVerifyPasswordWithCorrectPassword(): void
    {
        $this->repository->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $user = $this->repository->verifyPassword('test@example.com', 'password123');
        $this->assertInstanceOf(UserDTO::class, $user);
        $this->assertEquals('testuser', $user->username);
    }

    public function testVerifyPasswordWithWrongPassword(): void
    {
        $this->repository->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $user = $this->repository->verifyPassword('test@example.com', 'wrongpassword');
        $this->assertNull($user);
    }
}