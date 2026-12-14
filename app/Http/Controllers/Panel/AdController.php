<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdController extends Controller
{
    /**
     * @return array<string, string>
     */
    public static function slots(): array
    {
        return [
            'header_banner' => 'Home — Header Leaderboard (970×120)',
            'sidebar_top' => 'Sidebar Top Box (300×250 — Home / Category / Article)',
            'sidebar_bottom' => 'Sidebar Tall Box (300×360 — Home / Category / Article)',
            'home_between_categories' => 'Home — Between Categories Banner (970×120)',
            'home_mid_banner' => 'Home — Mid-Feed Leaderboard (970×120)',
            'home_before_latest' => 'Home — Before Latest News Banner (970×120)',
            'category_top_banner' => 'Category Page — Top Leaderboard (970×120)',
            'article_top_banner' => 'Article Page — Above Story Banner (728×90)',
            'article_inline' => 'Article Page — In-Content Banner (728×90)',
            'article_below_comments' => 'Article Page — Below Comments Banner (728×90)',
            'search_top_banner' => 'Search & Author Pages — Top Banner (970×120)',
            'footer_banner' => 'All Pages — Pre-Footer Leaderboard (970×120)',
        ];
    }

    public function index(Request $request): View
    {
        $slotFilter = $request->string('slot')->toString();

        $ads = Advertisement::query()
            ->when($slotFilter !== '', fn ($q) => $q->where('slot', $slotFilter))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('panel.ads.index', [
            'ads' => $ads,
            'slots' => self::slots(),
            'slotFilter' => $slotFilter,
            'kpis' => [
                'total' => Advertisement::query()->count(),
                'active' => Advertisement::query()->where('is_active', true)->count(),
                'slots' => Advertisement::query()->where('is_active', true)->distinct('slot')->count('slot'),
                'paused' => Advertisement::query()->where('is_active', false)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slot' => ['required', Rule::in(array_keys(self::slots()))],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'target_url' => ['nullable', 'url', 'max:500'],
        ]);

        $imagePath = $data['image_url'] ?? null;

        if ($request->hasFile('image')) {
            $imagePath = MediaStorageService::store($request->file('image'), 'ads');
        }

        if (empty($imagePath)) {
            return back()->withErrors(['image' => 'Please upload an ad banner image or enter an image URL.'])->withInput();
        }

        Advertisement::query()->create([
            'title' => $data['title'],
            'slot' => $data['slot'],
            'image_url' => $imagePath,
            'target_url' => $data['target_url'] ?? null,
            'is_active' => true,
        ]);

        Cache::forget('news_portal.active_ads');

        return back()->with('success', 'Advertisement banner added and activated.');
    }

    public function toggle(Advertisement $ad): RedirectResponse
    {
        $ad->update(['is_active' => ! $ad->is_active]);
        Cache::forget('news_portal.active_ads');

        return back()->with('success', "Ad \"{$ad->title}\" status updated.");
    }

    public function destroy(Advertisement $ad): RedirectResponse
    {
        MediaStorageService::delete($ad->image_url);
        $ad->delete();
        Cache::forget('news_portal.active_ads');

        return back()->with('success', 'Advertisement deleted.');
    }
}
