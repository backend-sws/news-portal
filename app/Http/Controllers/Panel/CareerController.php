<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $jobs = JobPosting::query()
            ->withCount('applications')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('department', 'like', "%{$search}%"))
            ->latest()
            ->paginate(8, ['*'], 'jobs_page')
            ->withQueryString();

        $applications = JobApplication::query()
            ->with('job:id,title')
            ->latest()
            ->paginate(10, ['*'], 'apps_page')
            ->withQueryString();

        return view('panel.careers.index', [
            'jobs' => $jobs,
            'applications' => $applications,
            'search' => $search,
            'kpis' => [
                'total_jobs' => JobPosting::query()->count(),
                'active_jobs' => JobPosting::query()->where('is_active', true)->count(),
                'total_apps' => JobApplication::query()->count(),
                'shortlisted' => JobApplication::query()->where('status', 'shortlisted')->count(),
            ],
        ]);
    }

    public function storeJob(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', 'string', 'max:60'],
            'experience_required' => ['nullable', 'string', 'max:80'],
            'salary_range' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        JobPosting::query()->create(array_merge($data, ['is_active' => true]));

        return back()->with('success', 'New job opening published on Careers page.');
    }

    public function updateJob(Request $request, JobPosting $job): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', 'string', 'max:60'],
            'experience_required' => ['nullable', 'string', 'max:80'],
            'salary_range' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $job->update($data);

        return back()->with('success', 'Job opening updated.');
    }

    public function toggleJob(JobPosting $job): RedirectResponse
    {
        $job->update(['is_active' => ! $job->is_active]);

        return back()->with('success', 'Job opening status updated.');
    }

    public function destroyJob(JobPosting $job): RedirectResponse
    {
        $job->delete();

        return back()->with('success', 'Job opening deleted.');
    }

    public function updateApplicationStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,shortlisted,rejected'],
        ]);

        $application->update(['status' => $data['status']]);

        return back()->with('success', "Application status updated for {$application->applicant_name}.");
    }
}
