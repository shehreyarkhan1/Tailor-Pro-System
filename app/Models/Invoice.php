<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;


class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'order_id',
        'amount',
        'paid_amount',
        'status',
        'issue_date',
    ];

    public function casts(): array
    {
        return ['issue_date' => 'date'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('payment_date')->orderByDesc('id');
    }

    public function syncPaymentTotals(): void
    {
        $paidAmount = (float) $this->payments()->sum('amount');
        $totalAmount = (float) $this->amount;

        $status = 'unpaid';
        if ($paidAmount >= $totalAmount && $totalAmount > 0) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'partial';
        }

        $this->update([
            'paid_amount' => $paidAmount,
            'status' => $status,
        ]);
    }

    public function balanceDue(): float
    {
        return (float) $this->amount - (float) $this->paid_amount;
    }

    public static function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $lastInvoiceNumber = static::where('invoice_number', 'like', "INV-{$year}-%")
            ->orderByDesc('id')
            ->value('invoice_number');

        if ($lastInvoiceNumber) {
            $nextNumber = (int) substr($lastInvoiceNumber, -4) + 1;
        } else {
            $nextNumber = 1;
        }

        return "INV-{$year}-".str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
