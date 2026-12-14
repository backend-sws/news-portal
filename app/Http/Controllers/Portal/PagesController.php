<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function sitemap(): Response
    {
        $categories = Category::query()->active()->get(['slug', 'updated_at']);
        $articles = Article::query()->published()->latest('published_at')->take(500)->get(['slug', 'updated_at', 'published_at']);
        $authors = User::query()->where('application_status', 'approved')->activeStaff()->get(['id', 'updated_at']);

        $xml = view('portal.sitemap', [
            'categories' => $categories,
            'articles' => $articles,
            'authors' => $authors,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function privacy(): View
    {
        return view('portal.pages.privacy');
    }

    public function terms(): View
    {
        return view('portal.pages.terms');
    }

    public function contact(): View
    {
        return view('portal.pages.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Inquiry::query()->create(array_merge($data, [
            'type' => 'contact',
            'status' => 'new',
        ]));

        return back()->with('success', 'आपका संदेश सफलतापूर्वक प्राप्त हो गया है। हमारी टीम जल्द संपर्क करेगी।');
    }

    public function advertise(): View
    {
        return view('portal.pages.advertise');
    }

    public function storeAdvertise(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'ad_slot' => ['required', 'string', 'max:80'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Inquiry::query()->create(array_merge($data, [
            'type' => 'advertise',
            'subject' => 'Advertisement Inquiry: '.$data['ad_slot'],
            'status' => 'new',
        ]));

        return back()->with('success', 'आपका विज्ञापन अनुरोध दर्ज कर लिया गया है। मार्केटिंग टीम आपसे शीघ्र संपर्क करेगी।');
    }

    public function careers(): View
    {
        return view('portal.pages.careers', [
            'jobs' => JobPosting::query()->active()->get(),
        ]);
    }

    public function applyJob(Request $request, JobPosting $job): RedirectResponse
    {
        if (! $job->is_active) {
            return back()->with('error', 'This job opening is currently closed.');
        }

        $data = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'district' => ['nullable', 'string', 'max:80'],
            'experience' => ['nullable', 'string', 'max:100'],
            'resume_url' => ['nullable', 'url', 'max:500'],
            'cover_note' => ['nullable', 'string', 'max:1500'],
        ]);

        JobApplication::query()->create(array_merge($data, [
            'job_posting_id' => $job->id,
            'status' => 'pending',
        ]));

        return back()->with('success', "आपका आवेदन \"{$job->title}\" पद के लिए सफलतापूर्वक जमा हो गया है!");
    }
}
