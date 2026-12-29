<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'password',
        'role',
        'role_id',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
            'is_active' => 'boolean',
        ];
    }

    public function roleRecord(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function getRoleSlugAttribute(): string
    {
        if ($this->role_id && $this->relationLoaded('roleRecord') && $this->roleRecord) {
            return $this->roleRecord->name;
        }
        if ($this->role_id && ($r = $this->roleRecord()->first())) {
            return $r->name;
        }

        return match ($this->role) {
            'admin' => 'super_admin',
            'client' => 'cashier',
            default => (string) ($this->role ?? 'customer'),
        };
    }

    public function getRoleDisplayNameAttribute(): string
    {
        if ($this->role_id && ($r = $this->roleRecord()->first())) {
            return $r->display_name;
        }

        return ucwords(str_replace('_', ' ', $this->role_slug));
    }

    public function getInitialsAttribute(): string
    {
        $name = trim((string) $this->name);
        if ($name === '') {
            return 'IC';
        }
        $parts = preg_split('/\s+/', $name);
        return strtoupper(
            substr($parts[0], 0, 1) .
            (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1))
        );
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! empty($this->avatar) && file_exists(public_path($this->avatar))) {
            return asset($this->avatar);
        }

        return null;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role_slug === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role_slug, ['super_admin', 'admin'], true) || $this->role === 'admin';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function isStaff(): bool
    {
        return in_array($this->role_slug, [
            'super_admin', 'admin', 'manager', 'cashier',
            'waiter', 'kitchen_staff', 'inventory_manager',
            'accountant', 'delivery_staff',
        ], true) || in_array($this->role, ['admin', 'client'], true);
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        return in_array($this->role_slug, $roles, true);
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if (!($this->is_active ?? true)) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        $role = $this->relationLoaded('roleRecord')
            ? $this->roleRecord
            : $this->roleRecord()->with('permissions')->first();

        if ($role) {
            return $role->permissions->contains('slug', $permissionSlug);
        }

        // Fallback if role_id not yet assigned
        return $this->role === 'admin';
    }

    public function hasAnyPermission(array $slugs): bool
    {
        foreach ($slugs as $slug) {
            if ($this->hasPermission($slug)) {
                return true;
            }
        }
        return false;
    }
}
