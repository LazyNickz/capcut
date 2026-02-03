<?php

namespace App\Enums;

enum AdminRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case OPERATOR = 'operator';
    case VIEWER = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::OPERATOR => 'Operator',
            self::VIEWER => 'Viewer',
        };
    }

    /**
     * Check if role can manage other admins
     */
    public function canManageAdmins(): bool
    {
        return $this === self::SUPER_ADMIN;
    }

    /**
     * Check if role can modify data
     */
    public function canModify(): bool
    {
        return $this === self::SUPER_ADMIN || $this === self::OPERATOR;
    }

    /**
     * Check if role can view data
     */
    public function canView(): bool
    {
        return true;
    }
}
