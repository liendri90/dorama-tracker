<?php

declare(strict_types=1);

namespace DoramaTracker\Middleware;

use Psr\Log\LoggerInterface;

class RequestLoggingMiddleware
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private array $requestInfo = []
    ) {
    }

    public function handle(callable $next): void
    {
        $path = $this->requestInfo['path'] ?? $_SERVER['REQUEST_URI'] ?? '/';
        $method = $this->requestInfo['method'] ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $this->logger->info('Request started', [
            'path' => $path,
            'method' => $method,
            ...$this->requestInfo
        ]);

        $next();

        $this->logger->info('Request finished', [
            'path' => $path,
            'method' => $method,
        ]);
    }
}