<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use DoramaTracker\Repositories\FriendshipRepository;

class FriendshipRepositoryTest extends BaseRepositoryTest
{
    private FriendshipRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new FriendshipRepository();
        $this->seedUsers();
    }

    private function seedUsers(): void
    {
        // Очищаем таблицы перед заполнением
        $this->db->execute("DELETE FROM friendships");
        $this->db->execute("DELETE FROM users");
        $this->db->execute("DELETE FROM sqlite_sequence WHERE name='users'");

        $users = [
            ['username' => 'user1', 'email' => 'user1@test.com', 'password_hash' => 'hash1'],
            ['username' => 'user2', 'email' => 'user2@test.com', 'password_hash' => 'hash2'],
            ['username' => 'user3', 'email' => 'user3@test.com', 'password_hash' => 'hash3'],
        ];

        foreach ($users as $user) {
            $sql = "INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)";
            $this->db->execute($sql, $user);
        }
    }

    public function testSendAndAcceptRequest(): void
    {
        // Проверяем, что пользователи созданы
        $stmt = $this->db->execute("SELECT COUNT(*) as count FROM users");
        $count = $stmt->fetch()['count'];
        $this->assertGreaterThanOrEqual(3, $count, 'Users not seeded properly');

        // Отправляем заявку
        $success = $this->repository->sendRequest(1, 2);
        $this->assertTrue($success);

        // Проверяем, что заявка появилась
        $pendingRequests = $this->repository->getPendingRequests(2);
        $this->assertCount(1, $pendingRequests);
        $this->assertEquals(1, $pendingRequests[0]->user_id);

        // Принимаем заявку
        $success = $this->repository->acceptRequest($pendingRequests[0]->id);
        $this->assertTrue($success);

        // Проверяем, что они друзья
        $areFriends = $this->repository->areFriends(1, 2);
        $this->assertTrue($areFriends);

        // Проверяем список друзей
        $friends = $this->repository->getUserFriends(1);
        $this->assertCount(1, $friends);
        $this->assertEquals('user2', $friends[0]['username']);
    }

    public function testRejectRequest(): void
    {
        $this->repository->sendRequest(1, 2);
        $pendingRequests = $this->repository->getPendingRequests(2);
        $this->assertCount(1, $pendingRequests);

        $success = $this->repository->rejectRequest($pendingRequests[0]->id);
        $this->assertTrue($success);

        $pendingRequests = $this->repository->getPendingRequests(2);
        $this->assertCount(0, $pendingRequests);
    }
}