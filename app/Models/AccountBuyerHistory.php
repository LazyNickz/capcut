<?php

namespace App\Models;

use App\Enums\PlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountBuyerHistory extends Model
{
    use HasFactory;

    protected $table = 'account_buyer_history';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'buyer_id',
        'order_id',
        'receipt_reference',
        'plan_type',
        'started_at',
        'ended_at',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'plan_type' => PlanType::class,
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }
}
