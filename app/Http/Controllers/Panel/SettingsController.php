<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Services\SiteSettingsService;
use App\Services\WeatherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SiteSettingsService $siteSettingsService,
        private readonly WeatherService $weatherService,
    ) {}

    public function edit(): View
    {
        return view('panel.settings.index', [
            'settings' => $this->siteSettingsService->all(),
            'cities' => $this->weatherService->cities(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'theme_palette' => ['nullable', 'in:classic_crimson,bharat_gold'],
            'brand_name_primary' => ['required', 'string', 'max:40'],
            'brand_name_accent' => ['nullable', 'string', 'max:40'],
            'brand_tagline' => ['nullable', 'string', 'max:80'],
            'site_title_suffix' => ['nullable', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:120'],
            'footer_about' => ['nullable', 'string', 'max:400'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'office_address' => ['nullable', 'string', 'max:200'],
            'live_tv_url' => ['nullable', 'url', 'max:500'],
            'weather_city' => ['required', 'string', 'max:40'],
            'show_ad_placeholders' => ['nullable', 'boolean'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_instagram_2' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_youtube_2' => ['nullable', 'url', 'max:255'],
            'social_whatsapp' => ['nullable', 'url', 'max:255'],
            'social_telegram' => ['nullable', 'url', 'max:255'],
            'site_logo' => ['nullable', 'image', 'max:2048'],
            'site_favicon' => ['nullable', 'file', 'mimes:ico,png,svg,webp', 'max:1024'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $data['show_ad_placeholders'] = $request->boolean('show_ad_placeholders') ? '1' : '0';

        $this->siteSettingsService->update(
            $data,
            $request->file('site_logo'),
            $request->file('site_favicon'),
        );

        return back()->with('success', 'Site branding, social links, and settings updated successfully.');
    }
}
