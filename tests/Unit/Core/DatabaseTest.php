<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Config;
use DoramaTracker\Core\Database;
use PHPUnit\Framework\TestCase;
use PDO;

class DatabaseTest extends TestCase
{
    private Database $db;

    protected function setUp(): void
    {
        $reflection = new \ReflectionClass(Config::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $reflection = new \ReflectionClass(Database::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $config = Config::getInstance();
        $reflection = new \ReflectionClass($config);
        $property = $reflection->getProperty('config');
        $property->setValue($config, [
            'database' => ['connection' => 'sqlite', 'path' => ':memory:']
        ]);

        $this->db = Database::getInstance();
    }

    protected function tearDown(): void
    {
        Database::reset();
    }

    public function testGetInstanceReturnsSingleton(): void
    {
        $db1 = Database::getInstance();
        $db2 = Database::getInstance();
        $this->assertSame($db1, $db2);
    }

    public function testGetConnectionReturnsPDO(): void
    {
        $connection = $this->db->getConnection();
        $this->assertInstanceOf(PDO::class, $connection);
    }

    public function testExecuteWithSelect(): void
    {
        $this->db->execute("CREATE TABLE test (id INTEGER PRIMARY KEY, name TEXT)");
        $this->db->execute("INSERT INTO test (name) VALUES ('test')");

        $stmt = $this->db->execute("SELECT * FROM test");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertEquals('test', $result['name']);
    }

    public function testTransactionsCommit(): void
    {
        $this->db->execute("CREATE TABLE test (id INTEGER PRIMARY KEY, name TEXT)");

        $this->db->beginTransaction();
        $this->db->execute("INSERT INTO test (name) VALUES ('test')");
        $this->db->commit();

        $stmt = $this->db->execute("SELECT COUNT(*) as count FROM test");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertEquals(1, $result['count']);
    }

    public function testTransactionsRollback(): void
    {
        $this->db->execute("CREATE TABLE test (id INTEGER PRIMARY KEY, name TEXT)");

        $this->db->beginTransaction();
        $this->db->execute("INSERT INTO test (name) VALUES ('rollback')");
        $this->db->rollBack();

        $stmt = $this->db->execute("SELECT COUNT(*) as count FROM test");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertEquals(0, $result['count']);
    }

    public function testLastInsertId(): void
    {
        $this->db->execute("CREATE TABLE test (id INTEGER PRIMARY KEY, name TEXT)");
        $this->db->execute("INSERT INTO test (name) VALUES ('test')");
        $id = $this->db->lastInsertId();
        $this->assertEquals(1, $id);
    }

    public function testQuote(): void
    {
        $quoted = $this->db->quote("test'quote");
        $this->assertStringContainsString("'test''quote'", $quoted);
    }

    public function testExecuteWithInvalidSQL(): void
    {
        $this->expectException(\PDOException::class);
        $this->db->execute("INVALID SQL");
    }
}