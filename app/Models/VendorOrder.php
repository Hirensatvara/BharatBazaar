<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vendor_id',
        'subtotal',
        'commission_rate',
        'commission_amount',
        'vendor_earnings',
        'status',
        'tracking_number',
        'shipping_carrier',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'vendor_earnings' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'vendor_order_id');
    }

    public function replacements(): HasMany
    {
        return $this->hasMany(OrderReplacement::class);
    }

    public function isEligibleForReplacement(): bool
    {
        if ($this->status === 'cancelled') {
            return false;
        }

        return $this->order ? $this->order->isEligibleForReplacement() : now()->diffInDays($this->created_at) <= 7;
    }

    public function replacementDaysRemaining(): int
    {
        return $this->order ? $this->order->replacementDaysRemaining() : max(0, 7 - now()->diffInDays($this->created_at));
    }
}
