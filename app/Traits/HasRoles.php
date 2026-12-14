<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;

trait HasRoles
{
    public function hasRole(UserRole|string $role): bool
    {
        $roleValue = $role instanceof UserRole ? $role->value : $role;
        $currentRole = $this->role instanceof UserRole ? $this->role->value : $this->role;

        return $currentRole === $roleValue;
    }

    /**
     * @param  array<int, UserRole|string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin);
    }

    public function isEditor(): bool
    {
        return $this->hasRole(UserRole::Editor);
    }

    public function isAuthor(): bool
    {
        return $this->hasRole(UserRole::Author);
    }

    public function canPublishDirectly(): bool
    {
        if ($this->role instanceof UserRole) {
            return $this->role->canPublishDirectly();
        }

        return in_array($this->role, [UserRole::Admin->value, UserRole::Editor->value], true);
    }

    public function canManageUsers(): bool
    {
        return $this->isAdmin();
    }

    public function canManageCategories(): bool
    {
        return $this->hasAnyRole([UserRole::Admin, UserRole::Editor]);
    }

    public function scopeByRole(Builder $query, UserRole|string $role): Builder
    {
        $roleValue = $role instanceof UserRole ? $role->value : $role;

        return $query->where('role', $roleValue);
    }

    public function scopeActiveStaff(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
