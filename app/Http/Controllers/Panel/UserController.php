<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\NewsFeedService;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserManagementService $userManagementService,
        private readonly NewsFeedService $newsFeedService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'role', 'status']);

        return view('panel.users.index', [
            'users' => $this->userManagementService->paginateStaff($filters),
            'roles' => UserRole::cases(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
            'filters' => $filters,
            'kpis' => $this->userManagementService->getStaffKpis(),
        ]);
    }

    public function applications(Request $request): View
    {
        $filters = $request->only(['search', 'status']);

        return view('panel.users.applications', [
            'applications' => $this->userManagementService->paginatePendingApplications($filters),
            'roles' => UserRole::cases(),
            'districts' => $this->newsFeedService->getPopularDistricts(),
            'filters' => $filters,
            'kpis' => $this->userManagementService->getApplicationKpis(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'designation' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:500'],
            'role' => ['nullable', Rule::in(array_column(UserRole::cases(), 'value'))],
            'avatar' => ['nullable', 'image', 'max:5120'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $this->userManagementService->updateUser($user, $data, $request->file('avatar'));

        $message = ! empty($data['password'])
            ? "Profile and password updated for {$user->name}."
            : "Profile details updated for {$user->name}.";

        return back()->with('success', $message);
    }

    public function approveApplication(User $user): RedirectResponse
    {
        $this->userManagementService->approveApplication($user);

        return back()->with('success', "Reporter application approved for {$user->name}. They can now sign in.");
    }

    public function rejectApplication(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:400'],
        ]);

        $this->userManagementService->rejectApplication($user, $data['rejection_reason']);

        return back()->with('success', "Application declined for {$user->name}.");
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            'designation' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:80'],
        ]);

        $this->userManagementService->createStaff($data);

        return back()->with('success', 'New newsroom staff member added.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
        ]);

        $this->userManagementService->updateRole($user, UserRole::from($data['role']));

        return back()->with('success', "Role updated for {$user->name}.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ((int) $request->user()->id === (int) $user->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $this->userManagementService->toggleActive($user);

        return back()->with('success', "Status updated for {$user->name}.");
    }

    public function impersonate(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();

        if ($admin === null || ! $admin->isAdmin() || $request->session()->has('impersonator_id')) {
            abort(403, 'Unauthorized impersonation attempt.');
        }

        if ((int) $admin->id === (int) $user->id) {
            return back()->with('error', 'You are already signed in as this user.');
        }

        $request->session()->put('impersonator_id', $admin->id);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('panel.dashboard')
            ->with('success', "Impersonation mode active: You are viewing as {$user->name} ({$user->role->label()}).");
    }

    public function leaveImpersonation(Request $request): RedirectResponse
    {
        $impersonatorId = $request->session()->pull('impersonator_id');

        if ($impersonatorId === null) {
            return redirect()->route('panel.dashboard');
        }

        $admin = User::query()->findOrFail($impersonatorId);
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('panel.users.index')
            ->with('success', "Returned to Admin account ({$admin->name}).");
    }
}
