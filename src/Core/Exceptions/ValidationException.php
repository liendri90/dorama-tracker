<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Exceptions;

class ValidationException extends AppException
{
    public function __construct(string $message = "Validation failed", protected array $errors = [], int $code = 400)
    {
        parent::__construct($message, $code);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
