<?php

namespace App\Enums;

enum PlanType: string
{
    case SEVEN_DAYS = '7d';
    case THIRTY_DAYS = '30d';
    case THREE_MONTHS = '3mo';

    public function label(): string
    {
        return match ($this) {
            self::SEVEN_DAYS => '7 Days',
            self::THIRTY_DAYS => '30 Days',
            self::THREE_MONTHS => '3 Months',
        };
    }

    /**
     * Get duration in days
     */
    public function days(): int
    {
        return match ($this) {
            self::SEVEN_DAYS => 7,
            self::THIRTY_DAYS => 30,
            self::THREE_MONTHS => 90,
        };
    }

    /**
     * Get duration in hours (for precise countdown)
     */
    public function hours(): int
    {
        return $this->days() * 24;
    }
}
