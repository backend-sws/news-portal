<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\WebStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebStoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $webStories = WebStory::query()
            ->with('author:id,name')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('category_label', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('panel.web-stories.index', [
            'webStories' => $webStories,
            'search' => $search,
            'kpis' => [
                'total' => WebStory::query()->count(),
                'active' => WebStory::query()->where('is_active', true)->count(),
                'hidden' => WebStory::query()->where('is_active', false)->count(),
                'views' => (int) WebStory::query()->sum('views_count'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category_label' => ['required', 'string', 'max:50'],
            'cover_image' => ['required', 'url', 'max:500'],
            'slide_heading' => ['required', 'string', 'max:180'],
            'slide_caption' => ['required', 'string', 'max:350'],
        ]);

        WebStory::query()->create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'category_label' => $data['category_label'],
            'cover_image' => $data['cover_image'],
            'slides' => [
                [
                    'image' => $data['cover_image'],
                    'heading' => $data['slide_heading'],
                    'caption' => $data['slide_caption'],
                ],
            ],
            'is_active' => true,
        ]);

        return back()->with('success', 'Web Story published successfully!');
    }

    public function update(Request $request, WebStory $webStory): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category_label' => ['required', 'string', 'max:50'],
            'cover_image' => ['required', 'url', 'max:500'],
            'slide_heading' => ['required', 'string', 'max:180'],
            'slide_caption' => ['required', 'string', 'max:350'],
        ]);

        $webStory->update([
            'title' => $data['title'],
            'category_label' => $data['category_label'],
            'cover_image' => $data['cover_image'],
            'slides' => [
                [
                    'image' => $data['cover_image'],
                    'heading' => $data['slide_heading'],
                    'caption' => $data['slide_caption'],
                ],
            ],
        ]);

        return back()->with('success', 'Web Story updated successfully.');
    }

    public function toggle(WebStory $webStory): RedirectResponse
    {
        $webStory->update(['is_active' => ! $webStory->is_active]);

        return back()->with('success', 'Web Story status updated.');
    }

    public function destroy(WebStory $webStory): RedirectResponse
    {
        $webStory->delete();

        return back()->with('success', 'Web Story deleted.');
    }
}
