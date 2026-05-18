<?php

declare(strict_types=1);

namespace Tests\Unit\Middleware;

use DoramaTracker\Middleware\RequestLoggingMiddleware;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class RequestLoggingMiddlewareTest extends TestCase
{
    public function testHandleCallsNextAndLogs(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->exactly(2))
            ->method('info');

        $middleware = new RequestLoggingMiddleware($logger, [
            'path' => '/test',
            'method' => 'GET'
        ]);

        $called = false;
        $middleware->handle(function() use (&$called) {
            $called = true;
        });

        $this->assertTrue($called);
    }

    public function testHandleWithEmptyRequestInfo(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->exactly(2))
            ->method('info');

        $middleware = new RequestLoggingMiddleware($logger);

        $called = false;
        $middleware->handle(function() use (&$called) {
            $called = true;
        });

        $this->assertTrue($called);
    }
}