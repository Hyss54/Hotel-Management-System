<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemModificationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_type',
        'item_id',
        'action',
        'payload',
        'requested_by',
        'reviewed_by',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getItem()
    {
        if (!$this->item_id) {
            return null;
        }

        if ($this->item_type === 'food') {
            return FoodItem::find($this->item_id);
        }

        if ($this->item_type === 'bar') {
            return BarItem::find($this->item_id);
        }

        return null;
    }
}
