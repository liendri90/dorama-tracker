<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use DoramaTracker\DTO\UserDramaDTO;
use DoramaTracker\Repositories\UserDramaRepository;

class UserDramaRepositoryTest extends BaseRepositoryTest
{
    private UserDramaRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new UserDramaRepository();
        $this->seedData();
    }

    private function seedData(): void
    {
        $this->db->execute(
            "INSERT INTO users (username, email, password_hash) VALUES ('testuser', 'test@test.com', 'hash')"
        );
        $this->db->execute(
            "INSERT INTO dramas (title, country, country_flag) VALUES ('Test Drama', 'Корея', 'kr')"
        );
    }

    public function testAddUserDrama(): void
    {
        $success = $this->repository->addUserDrama(1, 1, 'В планах');
        $this->assertTrue($success);

        $dramas = $this->repository->getUserDramas(1);
        $this->assertCount(1, $dramas);
        $this->assertEquals('В планах', $dramas[0]->status);
    }

    public function testUpdateStatus(): void
    {
        $this->repository->addUserDrama(1,  'В планах');

        $success = $this->repository->updateStatus(1,  'Просмотрено');
        $this->assertTrue($success);

        $dramas = $this->repository->getUserDramas(1);
        $this->assertEquals('Просмотрено', $dramas[0]->status);
    }

    public function testUpdateRating(): void
    {
        $this->repository->addUserDrama(1, 1, 'В планах');

        $success = $this->repository->updateRating(1, 1, 9);
        $this->assertTrue($success);

        $dramas = $this->repository->getUserDramas(1);
        $this->assertEquals(9, $dramas[0]->rating);
    }

    public function testRemoveUserDrama(): void
    {
        $this->repository->addUserDrama(1, 1, 'В планах');

        $success = $this->repository->removeUserDrama(1, 1);
        $this->assertTrue($success);

        $dramas = $this->repository->getUserDramas(1);
        $this->assertCount(0, $dramas);
    }

    public function testGetUserDrama(): void
    {
        $this->repository->addUserDrama(1, 1, 'В планах');

        $drama = $this->repository->getUserDrama(1, 1);
        $this->assertNotNull($drama);
        $this->assertEquals('В планах', $drama->status);

        $noDrama = $this->repository->getUserDrama(1, 999);
        $this->assertNull($noDrama);
    }
}