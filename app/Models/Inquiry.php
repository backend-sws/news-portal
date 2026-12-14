<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'type',
    'name',
    'company_name',
    'email',
    'phone',
    'subject',
    'ad_slot',
    'budget',
    'message',
    'status',
])]
class Inquiry extends Model
{
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'reviewed' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            default => 'bg-amber-100 text-amber-800 border-amber-200',
        };
    }
}
