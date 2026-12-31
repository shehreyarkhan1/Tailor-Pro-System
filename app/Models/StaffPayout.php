<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffPayout extends Model
{
    protected $fillable = [
        'staff_id',
        'order_id',
        'recorded_by',
        'type',
        'amount',
        'payment_method',
        'payout_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payout_date' => 'date',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'salary' => 'Salary',
            'commission' => 'Commission',
            'advance' => 'Advance / Udhaar',
            'bonus' => 'Bonus',
            'deduction' => 'Deduction',
            default => ucfirst($this->type),
        };
    }

    public function typeBadgeColor(): string
    {
        return match ($this->type) {
            'salary' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            'commission' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'advance' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
            'bonus' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'deduction' => 'bg-red-50 text-red-700 ring-red-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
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
}
