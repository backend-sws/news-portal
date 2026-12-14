<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\NewsFeedService;
use App\Services\SiteSettingsService;
use App\Services\WeatherService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(
        NewsFeedService $newsFeedService,
        SiteSettingsService $siteSettingsService,
        WeatherService $weatherService,
    ): void {
        View::composer(['layouts.*', 'portal.*', 'auth.*', 'panel.*', 'components.*'], function ($view) use ($siteSettingsService, $newsFeedService): void {
            $view->with([
                'siteSettings' => $siteSettingsService->all(),
                'statesWithDistricts' => $newsFeedService->getStatesWithDistricts(),
            ]);
        });

        View::composer(['layouts.portal', 'portal.*', 'auth.*'], function ($view) use ($newsFeedService, $siteSettingsService, $weatherService): void {
            $settings = $siteSettingsService->all();

            $adRows = \Illuminate\Support\Facades\Cache::remember(
                'news_portal.active_ads',
                now()->addMinutes(5),
                fn (): array => \App\Models\Advertisement::query()
                    ->where('is_active', true)
                    ->where(function ($q): void {
                        $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                    })
                    ->where(function ($q): void {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
                    })
                    ->latest()
                    ->get()
                    ->toArray()
            );

            $portalAds = \App\Models\Advertisement::hydrate($adRows)
                ->groupBy('slot')
                ->map->first();

            $view->with([
                'navCategories' => $newsFeedService->getNavCategories(),
                'breakingTicker' => $newsFeedService->getBreakingTicker(),
                'popularDistricts' => $newsFeedService->getPopularDistricts(),
                'liveTvUrl' => $settings['live_tv_url'] ?? '',
                'weather' => $weatherService->getCurrentWeather($settings['weather_city'] ?? 'Patna'),
                'portalAds' => $portalAds,
                'footerAd' => $portalAds->get('footer_banner'),
                'sidebarAd' => $portalAds->get('sidebar_top'),
            ]);
        });
    }
}
