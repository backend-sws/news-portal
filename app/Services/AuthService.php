<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Attempt custom authentication and verify approval + active staff status.
     *
     * @param  array{email: string, password: string, remember?: bool}  $credentials
     */
    public function attemptLogin(array $credentials, Request $request): User
    {
        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        if ($user->application_status === 'pending') {
            throw ValidationException::withMessages([
                'email' => 'Your reporter application is still pending Admin approval.',
            ]);
        }

        if ($user->application_status === 'rejected') {
            throw ValidationException::withMessages([
                'email' => 'Your reporter application was declined. Reason: '.($user->rejection_reason ?? 'Not specified'),
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Your author account is currently deactivated. Contact the Chief Admin.',
            ]);
        }

        Auth::login($user, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();

        return $user;
    }

    /**
     * Submit a new author/reporter application for Admin approval.
     *
     * @param  array<string, mixed>  $data
     */
    public function applyAsAuthor(array $data): User
    {
        return User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => UserRole::Author,
            'designation' => $data['designation'] ?? 'District Reporter',
            'experience' => $data['experience'] ?? null,
            'district' => $data['district'] ?? 'पटना',
            'bio' => $data['bio'] ?? null,
            'is_active' => false,
            'application_status' => 'pending',
        ]);
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $avatar = null): User
    {
        $avatarPath = $user->avatar;

        if ($avatar !== null) {
            MediaStorageService::delete($user->avatar);
            $avatarPath = MediaStorageService::store($avatar, 'avatars');
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
            'designation' => $data['designation'] ?? $user->designation,
            'experience' => $data['experience'] ?? $user->experience,
            'district' => $data['district'] ?? $user->district,
            'bio' => $data['bio'] ?? $user->bio,
            'avatar' => $avatarPath,
        ]);

        return $user->fresh();
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->update(['password' => $newPassword]);
    }
}
