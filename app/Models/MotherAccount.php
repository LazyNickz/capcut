<?php

namespace App\Models;

use App\Enums\MotherAccountStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MotherAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'expires_at',
        'banned_at',
        'archived_at',
        'ban_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => MotherAccountStatus::class,
            'expires_at' => 'datetime',
            'banned_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (MotherAccount $mother) {
            // Set expires_at to exactly 7 days from now if not set
            if (!$mother->expires_at) {
                $mother->expires_at = Carbon::now()->addDays(7);
            }
        });
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function transfersFrom(): HasMany
    {
        return $this->hasMany(AccountTransfer::class, 'from_mother_id');
    }

    public function transfersTo(): HasMany
    {
        return $this->hasMany(AccountTransfer::class, 'to_mother_id');
    }

    /**
     * Get current account count
     */
    public function getAccountCountAttribute(): int
    {
        return $this->accounts()->whereNotIn('status', ['raw', 'expired', 'cooldown'])->count();
    }

    /**
     * Get available slots (max 30)
     */
    public function getAvailableSlotsAttribute(): int
    {
        return max(0, 30 - $this->account_count);
    }

    /**
     * Check if mother has free slots
     */
    public function hasFreeSlots(): bool
    {
        return $this->available_slots > 0;
    }

    /**
     * Check if expiring within 24 hours
     */
    public function isExpiringSoon(): bool
    {
        return $this->expires_at->diffInHours(now()) <= 24 && $this->expires_at->isFuture();
    }

    /**
     * Get time remaining as formatted string
     */
    public function getTimeRemainingAttribute(): string
    {
        if ($this->expires_at->isPast()) {
            return 'Expired';
        }

        $diff = $this->expires_at->diff(now());
        $days = $diff->d;
        $hours = $diff->h;

        if ($days > 0) {
            return "{$days}d {$hours}h";
        }
        return "{$hours}h";
    }

    /**
     * Check if mother can accept transfers
     */
    public function canAcceptTransfers(): bool
    {
        return $this->status->isUsable() && $this->hasFreeSlots();
    }

    /**
     * Ban mother account and trigger emergency transfers
     */
    public function ban(?string $reason = null): void
    {
        $this->update([
            'status' => MotherAccountStatus::BANNED,
            'banned_at' => now(),
            'ban_reason' => $reason,
        ]);
    }

    /**
     * Archive mother account
     */
    public function archive(): void
    {
        $this->update([
            'status' => MotherAccountStatus::ARCHIVED,
            'archived_at' => now(),
        ]);
    }
}
