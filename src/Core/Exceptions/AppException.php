<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Exceptions;

use Exception;

class AppException extends Exception
{
    protected array $context = [];

    public function setContext(array $context): self
    {
        $this->context = $context;
        return $this;
    }

    public function getContext(): array
    {
        return $this->context;
    }
}
