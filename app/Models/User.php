<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function roleRecord(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roleDisplayName(): string
    {
        return $this->roleRecord?->name ?? ucfirst($this->role);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->roleRecord?->slug === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager' || $this->roleRecord?->slug === 'manager';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff' || $this->roleRecord?->slug === 'staff';
    }

    public function hasRole(string ...$roles): bool
    {
        if (in_array($this->role, $roles, true)) {
            return true;
        }

        $slug = $this->roleRecord?->slug;

        return $slug !== null && in_array($slug, $roles, true);
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->roleRecord) {
            return $this->roleRecord->hasPermission($permissionSlug);
        }

        // Graceful fallback when role_id is not yet assigned
        $fallbackRole = Role::where('slug', $this->role)->first();
        if ($fallbackRole) {
            return $fallbackRole->hasPermission($permissionSlug);
        }

        return match ($this->role) {
            'manager' => ! in_array($permissionSlug, [
                'users.manage', 'roles.manage', 'settings.manage',
                'activity_logs.view', 'payments.delete', 'payouts.delete',
            ], true),
            'staff' => in_array($permissionSlug, [
                'customers.view', 'customers.manage',
                'orders.view', 'orders.create', 'orders.status',
                'invoices.view',
            ], true),
            default => false,
        };
    }
}
