<?php

namespace App\Enums;

enum AlertPriority: string
{
    case CRITICAL = 'critical';
    case HIGH = 'high';
    case MEDIUM = 'medium';
    case LOW = 'low';

    public function label(): string
    {
        return match ($this) {
            self::CRITICAL => 'Critical',
            self::HIGH => 'High',
            self::MEDIUM => 'Medium',
            self::LOW => 'Low',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::CRITICAL => 'priority-critical',
            self::HIGH => 'priority-high',
            self::MEDIUM => 'priority-medium',
            self::LOW => 'priority-low',
        };
    }

    public function sortOrder(): int
    {
        return match ($this) {
            self::CRITICAL => 1,
            self::HIGH => 2,
            self::MEDIUM => 3,
            self::LOW => 4,
        };
    }
}
