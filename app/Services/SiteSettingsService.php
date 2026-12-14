<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSettingsService
{
    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        $defaults = $this->defaults();

        $stored = Cache::remember('news_portal.site_settings', now()->addMinutes(30), function (): array {
            return SiteSetting::query()->pluck('value', 'key')->map(fn ($v) => (string) ($v ?? ''))->all();
        });

        return array_merge($defaults, array_filter($stored, fn (string $val): bool => $val !== ''));
    }

    /**
     * @return array<string, string>
     */
    public function defaults(): array
    {
        return [
            'theme_palette' => 'classic_crimson',
            'brand_name_primary' => 'BHARAT',
            'brand_name_accent' => 'LIVE',
            'brand_tagline' => 'PIONEER OF DIGITAL JOURNALISM',
            'site_title_suffix' => 'Pioneer of Digital Journalism • बिहार, यूपी, झारखंड व देश की खबरें',
            'company_name' => 'Bharat Live Digital News Network Pvt. Ltd.',
            'footer_about' => 'Bharat Live — Pioneer of Digital Journalism. बिहार, उत्तर प्रदेश, झारखंड और देश की निष्पक्ष खबरें, पड़ताल, भारतनामा विश्लेषण व ग्राउंड रिपोर्ट।',
            'contact_email' => 'desk@bharatlive.test',
            'contact_phone' => '+91 98350 00112',
            'office_address' => 'बोरिंग रोड, पटना, बिहार - 800001',
            'site_logo' => '',
            'site_favicon' => '',
            'live_tv_url' => 'https://www.youtube.com/embed/5Q7hvyWk2SI',
            'weather_city' => 'Patna',
            'show_ad_placeholders' => '1',
            'social_facebook' => 'https://www.facebook.com/NewsBiharLive',
            'social_twitter' => 'https://twitter.com/mybharatLive',
            'social_instagram' => 'https://www.instagram.com/mybharatlive',
            'social_instagram_2' => '',
            'social_youtube' => 'https://www.youtube.com/@BharatLive',
            'social_youtube_2' => 'https://www.youtube.com/channel/UCriqacTpmPtndV-Bz9dwEUQ',
            'social_whatsapp' => 'https://whatsapp.com',
            'social_telegram' => 'https://t.me',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data, ?UploadedFile $logo = null, ?UploadedFile $favicon = null): void
    {
        $keys = [
            'theme_palette',
            'brand_name_primary',
            'brand_name_accent',
            'brand_tagline',
            'site_title_suffix',
            'company_name',
            'footer_about',
            'contact_email',
            'contact_phone',
            'office_address',
            'live_tv_url',
            'weather_city',
            'show_ad_placeholders',
            'social_facebook',
            'social_twitter',
            'social_instagram',
            'social_instagram_2',
            'social_youtube',
            'social_youtube_2',
            'social_whatsapp',
            'social_telegram',
        ];

        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                SiteSetting::setValue($key, (string) ($data[$key] ?? ''));
            }
        }

        if ($logo !== null) {
            MediaStorageService::delete(SiteSetting::getValue('site_logo'));
            $path = MediaStorageService::store($logo, 'branding');
            SiteSetting::setValue('site_logo', $path);
        }

        if ($favicon !== null) {
            MediaStorageService::delete(SiteSetting::getValue('site_favicon'));
            $path = MediaStorageService::store($favicon, 'branding');
            SiteSetting::setValue('site_favicon', $path);
        }

        if (! empty($data['remove_logo'])) {
            MediaStorageService::delete(SiteSetting::getValue('site_logo'));
            SiteSetting::setValue('site_logo', '');
        }

        Cache::forget('news_portal.site_settings');
    }
}
