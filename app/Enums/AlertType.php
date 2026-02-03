<?php

namespace App\Enums;

enum AlertType: string
{
    case TRANSFER_DUE = 'transfer_due';
    case MOTHER_EXPIRING = 'mother_expiring';
    case PLAN_EXPIRING = 'plan_expiring';
    case EMERGENCY_TRANSFER = 'emergency_transfer';
    case ACCOUNT_EXPIRED = 'account_expired';

    public function label(): string
    {
        return match ($this) {
            self::TRANSFER_DUE => 'Transfer Due',
            self::MOTHER_EXPIRING => 'Mother Expiring',
            self::PLAN_EXPIRING => 'Plan Expiring',
            self::EMERGENCY_TRANSFER => 'Emergency Transfer',
            self::ACCOUNT_EXPIRED => 'Account Expired',
        };
    }

    public function priority(): AlertPriority
    {
        return match ($this) {
            self::EMERGENCY_TRANSFER => AlertPriority::CRITICAL,
            self::TRANSFER_DUE => AlertPriority::HIGH,
            self::ACCOUNT_EXPIRED => AlertPriority::HIGH,
            self::MOTHER_EXPIRING => AlertPriority::MEDIUM,
            self::PLAN_EXPIRING => AlertPriority::MEDIUM,
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::TRANSFER_DUE => '🔄',
            self::MOTHER_EXPIRING => '⏰',
            self::PLAN_EXPIRING => '📅',
            self::EMERGENCY_TRANSFER => '🚨',
            self::ACCOUNT_EXPIRED => '⛔',
        };
    }
}
