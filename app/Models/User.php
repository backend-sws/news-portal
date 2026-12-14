<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use App\Traits\HasRoles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'role',
    'designation',
    'experience',
    'district',
    'bio',
    'avatar',
    'is_active',
    'application_status',
    'rejection_reason',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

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
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function approvedArticles(): HasMany
    {
        return $this->hasMany(Article::class, 'approved_by');
    }

    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->avatar)) {
            $disk = \App\Services\MediaStorageService::disk();

            if ($disk !== 'public' || str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://') || \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
                return \App\Services\MediaStorageService::url($this->avatar) ?? '';
            }
        }

        $initials = urlencode($this->name);

        return "https://ui-avatars.com/api/?name={$initials}&background=C8102E&color=fff&bold=true";
    }
}
