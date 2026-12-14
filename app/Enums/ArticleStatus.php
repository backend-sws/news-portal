<?php

declare(strict_types=1);

namespace App\Enums;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingReview => 'Pending Approval',
            self::Published => 'Published',
            self::Rejected => 'Needs Revision',
            self::Archived => 'Archived',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700 border-slate-200',
            self::PendingReview => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Published => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::Rejected => 'bg-rose-100 text-rose-800 border-rose-200',
            self::Archived => 'bg-zinc-100 text-zinc-700 border-zinc-200',
        };
    }
}
