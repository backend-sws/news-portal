<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class UserManagementService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginateStaff(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return User::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, fn (Builder $query, string $role) => $query->where('role', $role))
            ->when(isset($filters['status']) && $filters['status'] !== '', function (Builder $query) use ($filters): void {
                match ($filters['status']) {
                    'active' => $query->where('is_active', true),
                    'inactive' => $query->where('is_active', false),
                    'pending' => $query->where('application_status', 'pending'),
                    'approved' => $query->where('application_status', 'approved'),
                    'rejected' => $query->where('application_status', 'rejected'),
                    default => null,
                };
            })
            ->withCount('articles')
            ->withSum('articles', 'views_count')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginatePendingApplications(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return User::query()
            ->where(function (Builder $query): void {
                $query->where('role', UserRole::Author->value)
                    ->orWhereIn('application_status', ['pending', 'rejected']);
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('application_status', $status))
            ->orderByRaw("CASE application_status WHEN 'pending' THEN 1 WHEN 'rejected' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createStaff(array $data): User
    {
        return User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => UserRole::from($data['role']),
            'designation' => $data['designation'] ?? null,
            'district' => $data['district'] ?? 'पटना',
            'is_active' => (bool) ($data['is_active'] ?? true),
            'application_status' => 'approved',
        ]);
    }

    public function approveApplication(User $user): User
    {
        $user->update([
            'application_status' => 'approved',
            'is_active' => true,
            'rejection_reason' => null,
        ]);

        return $user->fresh();
    }

    public function rejectApplication(User $user, string $reason): User
    {
        $user->update([
            'application_status' => 'rejected',
            'is_active' => false,
            'rejection_reason' => $reason,
        ]);

        return $user->fresh();
    }

    public function updateRole(User $user, UserRole $role): User
    {
        $user->update(['role' => $role]);

        return $user->fresh();
    }

    public function toggleActive(User $user): User
    {
        $user->update(['is_active' => ! $user->is_active]);

        return $user->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateUser(User $user, array $data, ?UploadedFile $avatar = null): User
    {
        $avatarPath = $user->avatar;

        if ($avatar !== null) {
            MediaStorageService::delete($user->avatar);
            $avatarPath = MediaStorageService::store($avatar, 'avatars');
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'designation' => $data['designation'] ?? null,
            'experience' => $data['experience'] ?? null,
            'district' => $data['district'] ?? $user->district,
            'bio' => $data['bio'] ?? null,
            'role' => isset($data['role']) ? UserRole::from($data['role']) : $user->role,
            'avatar' => $avatarPath,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return $user->fresh();
    }

    /**
     * @return array{total: int, active: int, pending: int, views: int}
     */
    public function getStaffKpis(): array
    {
        return [
            'total' => User::query()->count(),
            'active' => User::query()->where('is_active', true)->count(),
            'pending' => User::query()->where('application_status', 'pending')->count(),
            'views' => (int) \App\Models\Article::query()->sum('views_count'),
        ];
    }

    /**
     * @return array{total: int, pending: int, approved: int, rejected: int}
     */
    public function getApplicationKpis(): array
    {
        $base = User::query()->where(function (Builder $query): void {
            $query->where('role', UserRole::Author->value)
                ->orWhereIn('application_status', ['pending', 'rejected']);
        });

        return [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('application_status', 'pending')->count(),
            'approved' => (clone $base)->where('application_status', 'approved')->count(),
            'rejected' => (clone $base)->where('application_status', 'rejected')->count(),
        ];
    }
}
