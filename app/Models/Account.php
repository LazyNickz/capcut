<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\PlanType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'password',
        'tiktok_id',
        'status',
        'plan_type',
        'plan_activated_at',
        'plan_expires_at',
        'transfer_due_at',
        'countdown_paused_at',
        'mother_account_id',
        'current_buyer_id',
        'imported_at',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => AccountStatus::class,
            'plan_type' => PlanType::class,
            'plan_activated_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'transfer_due_at' => 'datetime',
            'countdown_paused_at' => 'datetime',
            'imported_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function motherAccount(): BelongsTo
    {
        return $this->belongsTo(MotherAccount::class);
    }

    public function currentBuyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class, 'current_buyer_id');
    }

    public function buyerHistory(): HasMany
    {
        return $this->hasMany(AccountBuyerHistory::class);
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(AccountTransfer::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(AccountStatusHistory::class);
    }

    public function alerts(): MorphMany
    {
        return $this->morphMany(Alert::class, 'alertable');
    }

    /**
     * Get countdown remaining as formatted string
     */
    public function getCountdownAttribute(): ?string
    {
        if (!$this->plan_expires_at) {
            return null;
        }

        // If countdown is paused, calculate from paused time
        if ($this->countdown_paused_at) {
            $remaining = $this->plan_expires_at->diff($this->countdown_paused_at);
            return $this->formatDiff($remaining);
        }

        if ($this->plan_expires_at->isPast()) {
            return 'Expired';
        }

        $diff = $this->plan_expires_at->diff(now());
        return $this->formatDiff($diff);
    }

    private function formatDiff(\DateInterval $diff): string
    {
        $days = $diff->days;
        $hours = $diff->h;

        if ($days > 0) {
            return "{$days}d {$hours}h";
        }
        return "{$hours}h";
    }

    /**
     * Check if transfer is due
     */
    public function isTransferDue(): bool
    {
        return $this->transfer_due_at && $this->transfer_due_at->isPast();
    }

    /**
     * Check if account is expiring today
     */
    public function isExpiringToday(): bool
    {
        return $this->plan_expires_at && $this->plan_expires_at->isToday();
    }

    /**
     * Calculate transfer_due_at based on mother account expiry
     */
    public function calculateTransferDue(): ?Carbon
    {
        if (!$this->motherAccount || !$this->plan_expires_at) {
            return null;
        }

        $motherExpiry = $this->motherAccount->expires_at;

        // If plan expires before mother, no transfer needed
        if ($this->plan_expires_at <= $motherExpiry) {
            return null;
        }

        // Transfer due 24 hours before mother expires
        return $motherExpiry->copy()->subHours(24);
    }

    /**
     * Check if status transition is valid
     */
    public function canTransitionTo(AccountStatus $newStatus): bool
    {
        return $this->status->canTransitionTo($newStatus);
    }

    /**
     * Pause countdown (for emergency/banned)
     */
    public function pauseCountdown(): void
    {
        if (!$this->countdown_paused_at) {
            $this->update(['countdown_paused_at' => now()]);
        }
    }

    /**
     * Resume countdown (after transfer to new mother)
     */
    public function resumeCountdown(): void
    {
        if ($this->countdown_paused_at && $this->plan_expires_at) {
            // Calculate remaining time and extend plan_expires_at
            $pausedFor = $this->countdown_paused_at->diffInSeconds(now());
            $this->update([
                'plan_expires_at' => $this->plan_expires_at->addSeconds($pausedFor),
                'countdown_paused_at' => null,
            ]);
        }
    }

    /**
     * Scope for raw accounts
     */
    public function scopeRaw($query)
    {
        return $query->where('status', AccountStatus::RAW);
    }

    /**
     * Scope for active accounts
     */
    public function scopeActive($query)
    {
        return $query->where('status', AccountStatus::ACTIVE);
    }

    /**
     * Scope for accounts needing transfer
     */
    public function scopeTransferDue($query)
    {
        return $query->where('status', AccountStatus::TRANSFER_DUE);
    }

    /**
     * Scope for emergency transfers
     */
    public function scopeEmergencyTransfer($query)
    {
        return $query->where('status', AccountStatus::EMERGENCY_TRANSFER);
    }

    /**
     * Scope for expired accounts
     */
    public function scopeExpired($query)
    {
        return $query->where('status', AccountStatus::EXPIRED);
    }

    /**
     * Scope for cooldown accounts
     */
    public function scopeCooldown($query)
    {
        return $query->where('status', AccountStatus::COOLDOWN);
    }
}
