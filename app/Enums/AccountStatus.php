<?php

namespace App\Enums;

enum AccountStatus: string
{
    case RAW = 'raw';
    case ACTIVE = 'active';
    case TRANSFER_DUE = 'transfer_due';
    case EXPIRED = 'expired';
    case COOLDOWN = 'cooldown';
    case BANNED = 'banned';
    case EMERGENCY_TRANSFER = 'emergency_transfer';

    public function label(): string
    {
        return match ($this) {
            self::RAW => 'Raw',
            self::ACTIVE => 'Active',
            self::TRANSFER_DUE => 'Transfer Due',
            self::EXPIRED => 'Expired',
            self::COOLDOWN => 'Cooldown',
            self::BANNED => 'Banned',
            self::EMERGENCY_TRANSFER => 'Emergency Transfer',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::RAW => 'gray',
            self::ACTIVE => 'green',
            self::TRANSFER_DUE => 'orange',
            self::EXPIRED => 'red',
            self::COOLDOWN => 'blue',
            self::BANNED => 'black',
            self::EMERGENCY_TRANSFER => 'purple',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::RAW => 'status-raw',
            self::ACTIVE => 'status-active',
            self::TRANSFER_DUE => 'status-transfer-due',
            self::EXPIRED => 'status-expired',
            self::COOLDOWN => 'status-cooldown',
            self::BANNED => 'status-banned',
            self::EMERGENCY_TRANSFER => 'status-emergency',
        };
    }

    /**
     * Get valid transitions from current status
     */
    public function validTransitions(): array
    {
        return match ($this) {
            self::RAW => [self::ACTIVE],
            self::ACTIVE => [self::TRANSFER_DUE, self::EXPIRED, self::BANNED, self::EMERGENCY_TRANSFER],
            self::TRANSFER_DUE => [self::ACTIVE, self::EXPIRED, self::BANNED],
            self::EXPIRED => [self::COOLDOWN],
            self::COOLDOWN => [self::RAW, self::ACTIVE],
            self::BANNED => [self::RAW],
            self::EMERGENCY_TRANSFER => [self::ACTIVE],
        };
    }

    public function canTransitionTo(AccountStatus $status): bool
    {
        return in_array($status, $this->validTransitions());
    }
}
