<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait Authorizable
{
    public function isOwnedBy(User $user): bool
    {
        return (int) $this->user_id === (int) $user->id;
    }

    public function canBeViewedInPanelBy(User $user): bool
    {
        if ($user->hasAnyRole([UserRole::Admin, UserRole::Editor])) {
            return true;
        }

        return $this->isOwnedBy($user);
    }

    public function canBeEditedBy(User $user): bool
    {
        if ($user->hasAnyRole([UserRole::Admin, UserRole::Editor])) {
            return true;
        }

        return $this->isOwnedBy($user);
    }

    public function canBeDeletedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor()) {
            return true;
        }

        return $this->isOwnedBy($user) && ! $this->isPublished();
    }

    public function canBePublishedBy(User $user): bool
    {
        return $user->canPublishDirectly();
    }

    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole([UserRole::Admin, UserRole::Editor])) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }
}
