<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'display_name',
        'job_title',
        'email',
        'password',
        'role',
        'permissions',
        'status',
        'phone',
        'website',
        'country',
        'address',
        'bio',
        'avatar',
        'theme_preference',
        'display_mode',
        'custom_admin_colors',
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
            'notify_inquiries' => 'boolean',
            'custom_admin_colors' => 'array',
            'permissions' => 'array',
        ];
    }

    public function getDisplayNameAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }
        if (!empty($this->first_name) || !empty($this->last_name)) {
            return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        }
        return $this->name ?? 'User';
    }

    public function getInitialsAttribute(): string
    {
        return \Illuminate\Support\Str::of($this->display_name)->explode(' ')->filter()->take(2)
            ->map(fn ($word) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($word, 0, 1)))
            ->join('');
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->avatar)) {
            return str_starts_with($this->avatar, 'http') ? $this->avatar : asset($this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&background=143e38&color=dce995&bold=true';
    }

    public function adminTheme(): string
    {
        $key = $this->theme_preference === 'brand-lime' ? 'brand-ink' : $this->theme_preference;

        return array_key_exists($key, array_merge(...array_values(config('admin-themes'))))
            || ($key === 'custom' && $this->custom_admin_colors) ? $key : 'default';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin']);
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'editor', 'author']) && $this->status === 'active';
    }

    public function canAccessModule(string $module): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($module === 'acf') {
            return false;
        }

        if (!is_array($this->permissions)) {
            return true;
        }

        if (str_contains($module, '.')) {
            [$parent] = explode('.', $module, 2);
            if (array_key_exists($parent, $this->permissions) && !$this->permissions[$parent]) {
                return false;
            }
        }

        return (bool) ($this->permissions[$module] ?? true);
    }
}
