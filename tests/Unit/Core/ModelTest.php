<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Model;
use PHPUnit\Framework\TestCase;

class ModelTest extends TestCase
{
    protected function setUp(): void
    {
        // Мокаем логгер, чтобы не было ошибки
        $loggerMock = $this->createMock(\Monolog\Logger::class);
        $reflection = new \ReflectionClass(\DoramaTracker\Core\Logger::class);
        $loggerProperty = $reflection->getProperty('logger');
        $loggerProperty->setValue(null, $loggerMock);
    }


    public function testModelCanBeExtended(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name', 'value'];
        };

        $testModel->fill(['name' => 'test', 'value' => 123]);
        $this->assertEquals('test', $testModel->getAttribute('name'));
        $this->assertEquals(123, $testModel->getAttribute('value'));
    }

    public function testGetAndSetAttribute(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name'];
        };

        $testModel->setAttribute('name', 'test');
        $this->assertEquals('test', $testModel->getAttribute('name'));

        // Нефиллабельное поле не должно устанавливаться
        $testModel->setAttribute('not_fillable', 'value');
        $this->assertNull($testModel->getAttribute('not_fillable'));
    }

    public function testToArrayWithHiddenAttributes(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name', 'password'];
            protected array $hidden = ['password'];
        };

        $testModel->fill(['name' => 'test', 'password' => 'secret']);
        $array = $testModel->toArray();
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayNotHasKey('password', $array);
    }

    public function testMagicMethods(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name'];
        };

        $testModel->name = 'test';
        $this->assertEquals('test', $testModel->name);
        $this->assertTrue(isset($testModel->name));
        $this->assertFalse(isset($testModel->not_exists));
    }

    public function testFillWithInvalidData(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name'];
        };

        $testModel->fill(['name' => 'test', 'invalid' => 'value']);
        $this->assertEquals('test', $testModel->getAttribute('name'));
        $this->assertNull($testModel->getAttribute('invalid'));
    }

    public function testToArrayWithAllAttributes(): void
    {
        $testModel = new class extends Model {
            protected static string $table = 'test';
            protected array $fillable = ['name', 'value'];
        };

        $testModel->fill(['name' => 'test', 'value' => 123]);
        $array = $testModel->toArray();
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('value', $array);
        $this->assertEquals('test', $array['name']);
        $this->assertEquals(123, $array['value']);
    }
}