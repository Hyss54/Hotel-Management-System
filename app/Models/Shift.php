<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'user_id',
        'shift_name',
        'opened_at',
        'closed_at',
        'opening_float',
        'expected_cash',
        'actual_cash',
        'cash_difference',
        'handover_notes',
        'status',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_float' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'cash_difference' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Total cash payments collected during this shift.
     */
    public function getCashCollectedAttribute(): float
    {
        return (float) $this->payments()->where('method', 'cash')->sum('amount');
    }

    /**
     * Breakdown of payments by method.
     */
    public function getPaymentBreakdownAttribute(): array
    {
        return [
            'cash' => (float) $this->payments()->where('method', 'cash')->sum('amount'),
            'mobile_money' => (float) $this->payments()->where('method', 'mobile_money')->sum('amount'),
            'card' => (float) $this->payments()->where('method', 'card')->sum('amount'),
            'bank_transfer' => (float) $this->payments()->where('method', 'bank_transfer')->sum('amount'),
        ];
    }

    /**
     * Total revenue collected across all payment methods in this shift.
     */
    public function getTotalCollectedAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * Calculate what physical cash should be in drawer.
     */
    public function calculateExpectedCash(): float
    {
        return (float) ($this->opening_float + $this->cash_collected);
    }

    /**
     * Check if shift is currently open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
