<?php

declare(strict_types=1);

namespace Tests\Integration\Database;

use DoramaTracker\Repositories\ReviewRepository;

class ReviewRepositoryTest extends BaseRepositoryTest
{
    private ReviewRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ReviewRepository();
        $this->seedData();
    }

    private function seedData(): void
    {
        // Создаем пользователя
        $this->db->execute(
            "INSERT INTO users (username, email, password_hash) VALUES ('testuser', 'test@test.com', 'hash')"
        );

        // Создаем дораму
        $this->db->execute(
            "INSERT INTO dramas (title, country, country_flag) VALUES ('Test Drama', 'Корея', 'kr')"
        );
    }

    public function testAddAndGetReview(): void
    {
        $success = $this->repository->addReview(1, 1, 8, 'Great drama!');
        $this->assertTrue($success);

        $reviews = $this->repository->getDramaReviews(1);
        $this->assertCount(1, $reviews);
        $this->assertEquals('Great drama!', $reviews[0]['content']);
        $this->assertEquals(8, $reviews[0]['rating']);
        $this->assertEquals('testuser', $reviews[0]['username']);
    }

    public function testGetUserReviewForDrama(): void
    {
        $this->repository->addReview(1, 1, 8, 'Great drama!');

        $review = $this->repository->getUserReviewForDrama(1, 1);
        $this->assertNotNull($review);
        $this->assertEquals(8, $review['rating']);
        $this->assertEquals('Great drama!', $review['content']);

        $noReview = $this->repository->getUserReviewForDrama(1, 999);
        $this->assertNull($noReview);
    }

    public function testAddReviewWithInvalidData(): void
    {
        // Попытка добавить отзыв с несуществующим пользователем
        $success = $this->repository->addReview(999, 1, 8, 'Test');
        $this->assertFalse($success);
    }
}