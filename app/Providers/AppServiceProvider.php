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

            $view->with([
                'navCategories' => $newsFeedService->getNavCategories(),
                'breakingTicker' => $newsFeedService->getBreakingTicker(),
                'popularDistricts' => $newsFeedService->getPopularDistricts(),
                'liveTvUrl' => $settings['live_tv_url'] ?? '',
                'weather' => $weatherService->getCurrentWeather($settings['weather_city'] ?? 'Patna'),
            ]);
        });
    }
}
