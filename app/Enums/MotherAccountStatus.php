<?php

namespace App\Enums;

enum MotherAccountStatus: string
{
    case ACTIVE = 'active';
    case EXPIRING = 'expiring';
    case EXPIRED = 'expired';
    case ARCHIVED = 'archived';
    case BANNED = 'banned';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::EXPIRING => 'Expiring Soon',
            self::EXPIRED => 'Expired',
            self::ARCHIVED => 'Archived',
            self::BANNED => 'Banned',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIVE => 'green',
            self::EXPIRING => 'orange',
            self::EXPIRED => 'red',
            self::ARCHIVED => 'gray',
            self::BANNED => 'black',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::ACTIVE => 'status-active',
            self::EXPIRING => 'status-expiring',
            self::EXPIRED => 'status-expired',
            self::ARCHIVED => 'status-archived',
            self::BANNED => 'status-banned',
        };
    }

    public function isUsable(): bool
    {
        return $this === self::ACTIVE || $this === self::EXPIRING;
    }
}
