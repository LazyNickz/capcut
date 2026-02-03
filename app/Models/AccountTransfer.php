<?php

namespace App\Models;

use App\Enums\TransferReason;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountTransfer extends Model
{
    use HasFactory;

    protected $table = 'account_transfers';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'from_mother_id',
        'to_mother_id',
        'transfer_reason',
        'transferred_at',
        'transferred_by',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            // Note: transfer_reason is NOT cast to enum because the database
            // might contain old enum values or new string values
            'transferred_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the transfer reason as enum, or return the raw value if not a valid enum
     */
    public function getTransferReasonEnumAttribute(): ?TransferReason
    {
        if (!$this->transfer_reason) {
            return null;
        }

        return TransferReason::tryFrom($this->transfer_reason);
    }

    /**
     * Get the display label for the transfer reason
     */
    public function getTransferReasonLabelAttribute(): string
    {
        $enum = $this->transfer_reason_enum;
        if ($enum) {
            return $enum->label();
        }

        // Fallback for old values
        return match ($this->transfer_reason) {
            'scheduled' => 'Scheduled Transfer',
            'emergency' => 'Emergency Transfer',
            'replacement' => 'Replacement',
            'manual' => 'Manual Transfer',
            default => ucfirst(str_replace('_', ' ', $this->transfer_reason ?? 'Unknown')),
        };
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function fromMother(): BelongsTo
    {
        return $this->belongsTo(MotherAccount::class, 'from_mother_id');
    }

    public function toMother(): BelongsTo
    {
        return $this->belongsTo(MotherAccount::class, 'to_mother_id');
    }

    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'transferred_by');
    }
}
