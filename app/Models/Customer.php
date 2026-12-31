<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Measurement;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Customer extends Model
{
    protected $fillable =[
        'customer_code',
        'name',
        'phone',
        'whatsapp',
        'address',
        'gender',
        'city',
        'notes',
        'is_vip',
    ];
    protected function casts(): array
    {
        return[
            'is_vip'=>'boolean',
        ];
    }
    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    public function latestMeasurement()
    {
        return $this->hasOne(Measurement::class)->latestOfMany();
    }
    public static function generateCode(): string
    {
        $lastCode = static::orderByDesc('id')->value('customer_code');

        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        } else {
            $nextNumber = 1;
        }

        return 'CUST-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $rawNumber = $this->whatsapp ?: $this->phone;
        if (! $rawNumber) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawNumber);
        if (! $digits) {
            return null;
        }

        // Normalize Pakistani local numbers (e.g. 03001234567 -> 923001234567)
        if (str_starts_with($digits, '0')) {
            $digits = '92'.substr($digits, 1);
        }

        $url = 'https://wa.me/'.$digits;

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }
}
