<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories;

use DoramaTracker\Core\Database;
use DoramaTracker\DTO\DramaDTO;
use DoramaTracker\Repositories\DramaRepository;
use PHPUnit\Framework\TestCase;
use PDOStatement;

class DramaRepositoryTest extends TestCase
{
    private DramaRepository $repository;
    private Database $dbMock;

    protected function setUp(): void
    {
        $this->dbMock = $this->createMock(Database::class);

        // Подменяем синглтон через рефлексию
        $reflection = new \ReflectionClass(DramaRepository::class);
        $property = $reflection->getProperty('db');
        $property->setAccessible(true);

        $this->repository = new DramaRepository();
        $property->setValue($this->repository, $this->dbMock);
    }

    public function testFindByIdReturnsDramaDTO(): void
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->method('fetch')->willReturn([
            'id' => 1,
            'title' => 'Test Drama',
            'country' => 'Корея',
            'country_flag' => 'kr',
            'poster' => null,
            'description' => null,
            'year' => 2024,
            'episodes' => 16,
            'avg_rating' => 0
        ]);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with($this->stringContains('SELECT'), ['id' => 1])
            ->willReturn($stmtMock);

        $result = $this->repository->findById(1);

        $this->assertInstanceOf(DramaDTO::class, $result);
        $this->assertEquals('Test Drama', $result->title);
    }

    public function testFindByIdReturnsNullWhenNotFound(): void
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->method('fetch')->willReturn(false);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with($this->stringContains('SELECT'), ['id' => 999])
            ->willReturn($stmtMock);

        $result = $this->repository->findById(999);

        $this->assertNull($result);
    }
}