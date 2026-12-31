<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $description, ?Model $subject = null): void
    {
        try {
            if (! Schema::hasTable('activity_logs')) {
                return;
            }

            static::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => $description,
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Never block business actions because of logging issues
        }
    }

    public function badgeColor(): string
    {
        return match (true) {
            str_contains($this->action, 'deleted') => 'bg-red-50 text-red-700 ring-red-600/20',
            str_contains($this->action, 'payment') => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            str_contains($this->action, 'created') => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            str_contains($this->action, 'status') => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            str_contains($this->action, 'settings') => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }
}
