<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\NewsFeedService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomAuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly NewsFeedService $newsFeedService,
    ) {}

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $user = $this->authService->attemptLogin($credentials, $request);

        return redirect()->intended(route('panel.dashboard'))
            ->with('success', "Welcome back, {$user->name}!");
    }

    public function showRegisterForm(): View
    {
        return view('auth.register', [
            'districts' => $this->newsFeedService->getPopularDistricts(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'designation' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $this->authService->applyAsAuthor($data);

        return redirect()->route('auth.login')
            ->with('success', "Thank you, {$user->name}! Your reporter application is submitted and awaiting Admin approval.");
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout($request);

        return redirect()->route('home')
            ->with('success', 'You have been signed out safely.');
    }

    public function editProfile(Request $request): View
    {
        return view('panel.profile', [
            'user' => $request->user(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:5120'],
        ]);

        $this->authService->updateProfile($user, $data, $request->file('avatar'));

        return back()->with('success', 'Your profile details have been updated.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'different:current_password', Password::min(8)->letters()->numbers(), 'confirmed'],
        ]);

        $this->authService->changePassword($request->user(), $data['current_password'], $data['password']);

        return back()->with('success', 'Password changed successfully. Please use your new password on your next sign in.');
    }
}
