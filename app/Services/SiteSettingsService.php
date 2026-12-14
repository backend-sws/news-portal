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
            'brand_name_primary' => 'BHARAT',
            'brand_name_accent' => 'LIVE',
            'brand_tagline' => 'NEWS NETWORK',
            'site_title_suffix' => 'भारत और बिहार-झारखंड का अग्रणी डिजिटल न्यूज़ नेटवर्क',
            'company_name' => 'Bharat Live Digital News Network Pvt. Ltd.',
            'footer_about' => 'भारत और बिहार-झारखंड का भरोसेमंद डिजिटल न्यूज़ नेटवर्क। राजनीति, अपराध, शिक्षा, खेल और हर ज़िले की ग्राउंड रिपोर्ट सबसे पहले।',
            'contact_email' => 'desk@bharatlive.test',
            'contact_phone' => '+91 98350 00112',
            'office_address' => 'बोरिंग रोड, पटना, बिहार - 800001',
            'site_logo' => '',
            'site_favicon' => '',
            'live_tv_url' => 'https://www.youtube.com/embed/jfKfPfyJRdk',
            'weather_city' => 'Patna',
            'social_facebook' => 'https://facebook.com',
            'social_twitter' => 'https://x.com',
            'social_instagram' => 'https://instagram.com',
            'social_youtube' => 'https://youtube.com',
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
            'social_facebook',
            'social_twitter',
            'social_instagram',
            'social_youtube',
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
