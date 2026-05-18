<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use PDO;
use DoramaTracker\Core\Exceptions\DatabaseException;

abstract class Model
{
    protected static string $table = '';

    protected static string $primaryKey = 'id';

    protected array $attributes = [];

    protected array $fillable = [];

    protected array $hidden = [];

    protected bool $exists = false;

    protected static Database $db;

    public function __construct(array $attributes = [])
    {
        self::$db = Database::getInstance();
        $this->fill($attributes);
    }

    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if ($this->fillable === [] || in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }

        return $this;
    }

    public function getAttribute(string $key)
    {
        return $this->attributes[$key] ?? null;
    }

    public function setAttribute(string $key, $value): self
    {
        if ($this->fillable === [] || in_array($key, $this->fillable)) {
            $this->attributes[$key] = $value;
        }

        return $this;
    }

    public function save(): bool
    {
        try {
            if ($this->exists) {
                return $this->update();
            }

            return $this->insert();
        } catch (\Exception $exception) {
            Logger::error("Failed to save model", [
                'model' => static::class,
                'error' => $exception->getMessage()
            ]);
            throw new DatabaseException("Failed to save: " . $exception->getMessage());
        }
    }

    private function insert(): bool
    {
        $columns = array_keys($this->attributes);
        $placeholders = ':' . implode(', :', $columns);
        $columnsList = implode(', ', $columns);

        $sql = "INSERT INTO " . static::$table . sprintf(' (%s) VALUES (%s)', $columnsList, $placeholders);

        $stmt = self::$db->prepare($sql);
        $result = $stmt->execute($this->attributes);

        if ($result) {
            $this->attributes[static::$primaryKey] = (int)self::$db->lastInsertId();
            $this->exists = true;
        }

        return $result;
    }

    private function update(): bool
    {
        $columns = array_keys($this->attributes);
        $setClause = implode(' = :', $columns) . ' = :' . end($columns);

        $sql = "UPDATE " . static::$table . sprintf(' SET %s WHERE ', $setClause) . static::$primaryKey . " = :_pk";
        $this->attributes['_pk'] = $this->attributes[static::$primaryKey];

        $stmt = self::$db->prepare($sql);
        return $stmt->execute($this->attributes);
    }

    public function delete(): bool
    {
        if (!$this->exists) {
            return false;
        }

        $sql = "DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = :id";
        $stmt = self::$db->prepare($sql);
        $result = $stmt->execute(['id' => $this->attributes[static::$primaryKey]]);

        if ($result) {
            $this->exists = false;
        }

        return $result;
    }

    public static function find(int $id): ?static
    {
        try {
            $sql = "SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = :id LIMIT 1";
            $stmt = self::$db->execute($sql, ['id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $model = new static($result);
                $model->exists = true;
                return $model;
            }

            return null;
        } catch (\Exception $exception) {
            Logger::error("Failed to find model", [
                'model' => static::class,
                'id' => $id,
                'error' => $exception->getMessage()
            ]);
            return null;
        }
    }

    public static function where(string $column, string $operator, $value): array
    {
        try {
            $sql = "SELECT * FROM " . static::$table . sprintf(' WHERE %s %s :value', $column, $operator);
            $stmt = self::$db->execute($sql, ['value' => $value]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $models = [];
            foreach ($results as $result) {
                $model = new static($result);
                $model->exists = true;
                $models[] = $model;
            }

            return $models;
        } catch (\Exception $exception) {
            Logger::error("Failed to execute where query", [
                'model' => static::class,
                'error' => $exception->getMessage()
            ]);
            return [];
        }
    }

    public static function all(): array
    {
        try {
            $sql = "SELECT * FROM " . static::$table;
            $stmt = self::$db->execute($sql);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $models = [];
            foreach ($results as $result) {
                $model = new static($result);
                $model->exists = true;
                $models[] = $model;
            }

            return $models;
        } catch (\Exception $exception) {
            Logger::error("Failed to fetch all models", [
                'model' => static::class,
                'error' => $exception->getMessage()
            ]);
            return [];
        }
    }

    public function toArray(): array
    {
        $data = $this->attributes;
        foreach ($this->hidden as $hidden) {
            unset($data[$hidden]);
        }

        return $data;
    }

    public function __get(string $key)
    {
        return $this->getAttribute($key);
    }

    public function __set(string $key, $value)
    {
        $this->setAttribute($key, $value);
    }

    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }
}
