<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Buyer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_info',
        'notes',
    ];

    public function currentAccounts(): HasMany
    {
        return $this->hasMany(Account::class, 'current_buyer_id');
    }

    public function accountHistory(): HasMany
    {
        return $this->hasMany(AccountBuyerHistory::class);
    }

    /**
     * Get all accounts this buyer has ever owned
     */
    public function allAccounts(): BelongsToMany
    {
        return $this->belongsToMany(Account::class, 'account_buyer_history')
            ->withPivot(['order_id', 'receipt_reference', 'plan_type', 'started_at', 'ended_at', 'notes'])
            ->withTimestamps();
    }

    /**
     * Get active accounts count
     */
    public function getActiveAccountsCountAttribute(): int
    {
        return $this->currentAccounts()->whereIn('status', ['active', 'transfer_due'])->count();
    }
}
