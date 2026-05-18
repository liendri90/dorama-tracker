<?php

declare(strict_types=1);

namespace DoramaTracker\Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Route
{
    public function __construct(
        public readonly string $path,
        public readonly string|array $methods = 'GET'
    ) {
    }
}
