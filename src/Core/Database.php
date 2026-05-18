<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use PDO;
use PDOException;
use DoramaTracker\Core\Exceptions\DatabaseException;

class Database
{
    private static ?Database $instance = null;

    private ?PDO $connection = null;

    private readonly Config $config;

    private function __construct()
    {
        $this->config = Config::getInstance();
        $this->connect();
    }

    public static function getInstance(): self
    {
        if (!self::$instance instanceof \DoramaTracker\Core\Database) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function connect(): void
    {
        try {
            $driver = $this->config->get('database.connection', 'sqlite');

            if ($driver === 'sqlite') {
                $dbPath = $this->config->get('database.path', ':memory:');

                // Для in-memory используем специальный DSN
                $dsn = 'sqlite:' . $dbPath;
                $this->connection = new \PDO($dsn);
                $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                $this->connection->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
                $this->connection->exec("PRAGMA foreign_keys = ON");

                Logger::info("Database connected successfully", ['driver' => $driver, 'path' => $dbPath]);
            } else {
                throw new \Exception('Unsupported database driver: ' . $driver);
            }
        } catch (\PDOException $e) {
            Logger::error("Database connection failed", ['error' => $e->getMessage()]);
            throw new \Exception("Failed to connect to database: " . $e->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        if (!$this->connection instanceof PDO) {
            $this->connect();
        }

        return $this->connection;
    }

    public function beginTransaction(): void
    {
        $this->getConnection()->beginTransaction();
    }

    public function commit(): void
    {
        $this->getConnection()->commit();
    }

    public function rollBack(): void
    {
        $this->getConnection()->rollBack();
    }

    public function prepare(string $sql): \PDOStatement
    {
        return $this->getConnection()->prepare($sql);
    }

    public function execute(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lastInsertId(): string
    {
        return $this->getConnection()->lastInsertId();
    }

    public function quote(string $value): string
    {
        return $this->getConnection()->quote($value);
    }

    public static function reset(): void
    {
        self::$instance = null;
    }
}