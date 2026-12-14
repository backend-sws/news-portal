<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Author = 'author';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Editor => 'Editor',
            self::Author => 'Author / Reporter',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Admin => 'bg-red-100 text-red-800 border-red-200',
            self::Editor => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::Author => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }

    public function canPublishDirectly(): bool
    {
        return match ($this) {
            self::Admin, self::Editor => true,
            self::Author => false,
        };
    }

    public function canManageUsers(): bool
    {
        return $this === self::Admin;
    }

    public function canManageCategories(): bool
    {
        return match ($this) {
            self::Admin, self::Editor => true,
            self::Author => false,
        };
    }
}
