<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id',
        'received_by',
        'amount',
        'payment_method',
        'payment_date',
        'reference',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            'cash' => 'Cash',
            'jazzcash' => 'JazzCash',
            'easypaisa' => 'EasyPaisa',
            'bank_transfer' => 'Bank Transfer',
            default => 'Other',
        };
    }

    public function methodBadgeColor(): string
    {
        return match ($this->payment_method) {
            'cash' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'jazzcash' => 'bg-red-50 text-red-700 ring-red-600/20',
            'easypaisa' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            'bank_transfer' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }
}
