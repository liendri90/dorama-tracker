<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Exceptions;

class DatabaseException extends AppException
{
    public function __construct(string $message = "Database error", int $code = 500)
    {
        parent::__construct($message, $code);
    }
}
