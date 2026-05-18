<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use DoramaTracker\Core\Config;
use DoramaTracker\Core\Logger;
use PHPUnit\Framework\TestCase;

class LoggerTest extends TestCase
{
    private Config $config;

    protected function setUp(): void
    {
        $reflection = new \ReflectionClass(Logger::class);
        $loggerProperty = $reflection->getProperty('logger');
        $loggerProperty->setValue(null, null);

        $configReflection = new \ReflectionClass(Config::class);
        $instanceProperty = $configReflection->getProperty('instance');
        $instanceProperty->setValue(null, null);

        $this->config = Config::getInstance();
        $reflection = new \ReflectionClass($this->config);
        $property = $reflection->getProperty('config');
        $property->setValue($this->config, [
            'app' => ['name' => 'DoramaTrackerTest', 'debug' => true],
            'logging' => ['path' => null, 'level' => 'debug']
        ]);
    }

    /**
     * @dataProvider logLevelDataProvider
     */
    public function testLogMethods(string $method, string $message, array $context): void
    {
        $loggerMock = $this->createMock(\Monolog\Logger::class);
        $loggerMock->expects($this->once())
            ->method($method)
            ->with($message, $context);

        $reflection = new \ReflectionClass(Logger::class);
        $loggerProperty = $reflection->getProperty('logger');
        $loggerProperty->setValue(null, $loggerMock);

        Logger::$method($message, $context);
    }

    public static function logLevelDataProvider(): array
    {
        return [
            'debug' => ['debug', 'Test debug', ['context' => 'value']],
            'info' => ['info', 'Test info', ['user_id' => 1]],
            'warning' => ['warning', 'Test warning', ['error' => 'something']],
            'error' => ['error', 'Test error', ['exception' => 'ErrorException']],
            'critical' => ['critical', 'Test critical', ['message' => 'Critical error']]
        ];
    }

    public function testInitCreatesLogger(): void
    {
        $reflection = new \ReflectionClass(Logger::class);
        $loggerProperty = $reflection->getProperty('logger');
        $loggerProperty->setValue(null, null);

        Logger::init($this->config);
        $this->assertTrue(Logger::getLogger() instanceof \Monolog\Logger);
    }

    public function testGetLoggerThrowsExceptionWhenNotInitialized(): void
    {
        $this->expectException(\DoramaTracker\Core\Exceptions\AppException::class);
        $this->expectExceptionMessage('Logger not initialized');

        Logger::getLogger();
    }
}