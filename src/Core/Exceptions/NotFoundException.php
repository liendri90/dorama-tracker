<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Exceptions;

class NotFoundException extends AppException
{
    public function __construct(string $message = "Resource not found", int $code = 404)
    {
        parent::__construct($message, $code);
    }
}
