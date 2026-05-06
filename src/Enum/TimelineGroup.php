<?php

declare(strict_types=1);

namespace App\Enum;

enum TimelineGroup: string
{
    case Education = 'education';
    case Experience = 'experience';

    public function label(): string
    {
        return match ($this) {
            self::Education => 'Formation',
            self::Experience => 'Expérience',
        };
    }
}
