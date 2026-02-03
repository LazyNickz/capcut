<?php

namespace App\Enums;

enum TransferReason: string
{
    case MOTHER_EXPIRED = 'mother_expired';
    case MOTHER_EXPIRING = 'mother_expiring';
    case MOTHER_BANNED = 'mother_banned';
    case OPTIMIZATION = 'optimization';
    case MANUAL = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::MOTHER_EXPIRED => 'Mother Account Expired',
            self::MOTHER_EXPIRING => 'Mother Account Expiring Soon',
            self::MOTHER_BANNED => 'Mother Account Banned',
            self::OPTIMIZATION => 'Optimization / Reorganization',
            self::MANUAL => 'Manual Transfer',
        };
    }
}
