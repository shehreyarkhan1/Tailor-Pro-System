<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'tracking_token',
        'customer_id',
        'measurement_id',
        'assigned_staff_id',
        'order_date',
        'delivery_date',
        'status',
        'priority',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total_amount',
        'advance_paid',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'delivery_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (empty($order->tracking_token)) {
                $order->tracking_token = static::generateTrackingToken();
            }
        });
    }

    public static function generateTrackingToken(): string
    {
        do {
            $token = Str::random(32);
        } while (static::where('tracking_token', $token)->exists());

        return $token;
    }

    public function ensureTrackingToken(): string
    {
        if (empty($this->tracking_token)) {
            $this->tracking_token = static::generateTrackingToken();
            $this->saveQuietly();
        }

        return $this->tracking_token;
    }

    public function trackingUrl(): string
    {
        return route('orders.track', $this->ensureTrackingToken());
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function measurement(): BelongsTo
    {
        return $this->belongsTo(Measurement::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'assigned_staff_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function selectedOption(string $categoryCode): ?StyleOption
    {
        return $this->styleSelections
            ->first(fn ($sel) => $sel->category->code === $categoryCode)
            ?->option;
    }

    public function styleSelections(): HasMany
    {
        return $this->hasMany(OrderStyleSelection::class);
    }

    public function remainingAmount(): float
    {
        return (float) $this->total_amount - (float) $this->advance_paid;
    }

    /**
     * @return array{subtotal: float, discount_amount: float, tax_amount: float, total_amount: float}
     */
    public static function calculateTotals(
        float $subtotal,
        string $discountType = 'fixed',
        float $discountValue = 0,
        float $taxPercent = 0
    ): array {
        $subtotal = max(0, $subtotal);
        $discountValue = max(0, $discountValue);
        $taxPercent = min(100, max(0, $taxPercent));

        $discountAmount = $discountType === 'percent'
            ? round($subtotal * min(100, $discountValue) / 100, 2)
            : round(min($subtotal, $discountValue), 2);

        $taxableAmount = max(0, $subtotal - $discountAmount);
        $taxAmount = round($taxableAmount * $taxPercent / 100, 2);
        $totalAmount = round($taxableAmount + $taxAmount, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ];
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'bg-slate-100 text-slate-700 ring-slate-600/20',
            'cutting' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'stitching' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'finishing' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'ready' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'delivered' => 'bg-teal-50 text-teal-700 ring-teal-600/30',
            'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }

    public static function generateOrderNumber(): string
    {
        $year = now()->format('Y');

        $lastOrderNumber = static::where('order_number', 'like', "ORD-{$year}-%")
            ->orderByDesc('id')
            ->value('order_number');

        if ($lastOrderNumber) {
            $lastNumber = (int) substr($lastOrderNumber, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return "ORD-{$year}-".str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
