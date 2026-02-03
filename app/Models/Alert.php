<?php

namespace App\Models;

use App\Enums\AlertType;
use App\Enums\AlertPriority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'priority',
        'alertable_type',
        'alertable_id',
        'message',
        'is_resolved',
        'resolved_at',
        'resolved_by',
        'escalated',
        'escalated_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => AlertType::class,
            'priority' => AlertPriority::class,
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
            'escalated' => 'boolean',
            'escalated_at' => 'datetime',
        ];
    }

    public function alertable(): MorphTo
    {
        return $this->morphTo();
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'resolved_by');
    }

    /**
     * Resolve the alert
     */
    public function resolve(Admin $admin): void
    {
        $this->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'resolved_by' => $admin->id,
        ]);
    }

    /**
     * Escalate the alert
     */
    public function escalate(): void
    {
        $this->update([
            'escalated' => true,
            'escalated_at' => now(),
        ]);
    }

    /**
     * Scope for unresolved alerts
     */
    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    /**
     * Scope for critical alerts
     */
    public function scopeCritical($query)
    {
        return $query->where('priority', AlertPriority::CRITICAL);
    }

    /**
     * Scope ordered by priority (SQLite/MySQL compatible)
     */
    public function scopeOrderByPriority($query)
    {
        return $query->orderByRaw("
            CASE priority 
                WHEN 'critical' THEN 1 
                WHEN 'high' THEN 2 
                WHEN 'medium' THEN 3 
                WHEN 'low' THEN 4 
                ELSE 5 
            END
        ");
    }
}
