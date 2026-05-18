<?php

declare(strict_types=1);

namespace DoramaTracker\Enums;

enum DramaStatus: string
{
    case WATCHED = 'Просмотрено';
    case IN_PROGRESS = 'В процессе';
    case PLANNING = 'В планах';
    case DROPPED = 'Брошено';

    public function label(): string
    {
        return $this->value;
    }
}