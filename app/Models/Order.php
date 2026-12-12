<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'postal_code',
        'subtotal',
        'shipping_fee',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_id',
        'payment_gateway',
        'payment_status',
        'paid_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendorOrders(): HasMany
    {
        return $this->hasMany(VendorOrder::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function replacements(): HasMany
    {
        return $this->hasMany(OrderReplacement::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function latestTransaction()
    {
        return $this->hasOne(PaymentTransaction::class)->latestOfMany();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * BharatBazaar 7-Day Replacement Policy Helper Methods:
     * Orders can only be replaced within 7 days of order placement / delivery.
     */
    public function replacementDeadline(): \Carbon\Carbon
    {
        return $this->created_at->copy()->addDays(7);
    }

    public function isEligibleForReplacement(): bool
    {
        // Cancelled orders cannot be replaced
        if ($this->status === 'cancelled') {
            return false;
        }

        // Must be within 7 days of order placement / delivery
        return now()->lessThanOrEqualTo($this->replacementDeadline());
    }

    public function replacementDaysRemaining(): int
    {
        if (!$this->isEligibleForReplacement()) {
            return 0;
        }

        return max(0, (int) ceil(now()->diffInRealHours($this->replacementDeadline(), false) / 24));
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(Str::random(4)) . '-' . date('ymd') . '-' . rand(100, 999);
    }

    /**
     * Unique Tax Invoice / Product Bill Number.
     */
    public function getInvoiceNumberAttribute(): string
    {
        $year = $this->created_at ? $this->created_at->format('Y') : date('Y');
        return 'INV-' . $year . '-' . str_pad((string)$this->id, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Convert Total Amount to Indian English Words for official tax invoice.
     */
    public function getAmountInWordsAttribute(): string
    {
        $amount = round($this->total_amount, 2);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $words = self::convertNumberToIndianWords($rupees) . ' Rupees';
        if ($paise > 0) {
            $words .= ' and ' . self::convertNumberToIndianWords($paise) . ' Paise';
        }
        return $words . ' Only';
    }

    private static function convertNumberToIndianWords(int $num): string
    {
        if ($num === 0) {
            return 'Zero';
        }

        $ones = [
            1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen'
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
        ];

        $result = '';

        if ($num >= 10000000) {
            $result .= self::convertNumberToIndianWords((int)($num / 10000000)) . ' Crore ';
            $num %= 10000000;
        }
        if ($num >= 100000) {
            $result .= self::convertNumberToIndianWords((int)($num / 100000)) . ' Lakh ';
            $num %= 100000;
        }
        if ($num >= 1000) {
            $result .= self::convertNumberToIndianWords((int)($num / 1000)) . ' Thousand ';
            $num %= 1000;
        }
        if ($num >= 100) {
            $result .= self::convertNumberToIndianWords((int)($num / 100)) . ' Hundred ';
            $num %= 100;
        }
        if ($num > 0) {
            if ($num < 20) {
                $result .= $ones[$num] . ' ';
            } else {
                $result .= $tens[(int)($num / 10)] . ' ';
                if ($num % 10 > 0) {
                    $result .= $ones[$num % 10] . ' ';
                }
            }
        }

        return trim($result);
    }
}
