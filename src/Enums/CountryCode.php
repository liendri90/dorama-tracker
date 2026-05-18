<?php

declare(strict_types=1);

namespace DoramaTracker\Enums;

enum CountryCode: string
{
    case KOREA = 'kr';
    case THAILAND = 'th';
    case JAPAN = 'jp';
    case CHINA = 'cn';
    case TAIWAN = 'tw';

    public function name(): string
    {
        return match($this) {
            self::KOREA => 'Корея',
            self::THAILAND => 'Таиланд',
            self::JAPAN => 'Япония',
            self::CHINA => 'Китай',
            self::TAIWAN => 'Тайвань',
        };
    }
}