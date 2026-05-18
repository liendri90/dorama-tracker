<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Exceptions;

class AuthException extends AppException
{
    public function __construct(string $message = "Authentication required", int $code = 401)
    {
        parent::__construct($message, $code);
    }
}
