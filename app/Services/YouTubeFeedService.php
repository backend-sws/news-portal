<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class YouTubeFeedService
{
    public function __construct(
        private readonly SiteSettingsService $siteSettingsService,
    ) {}

    /**
     * Fetch and merge latest videos from both configured YouTube channels, cached 15 minutes.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestVideos(int $limit = 24, bool $forceFetch = false): array
    {
        if (app()->runningUnitTests() && ! $forceFetch) {
            return [];
        }

        $settings = $this->siteSettingsService->all();
        $channels = array_values(array_filter([
            ['slot' => 1, 'url' => trim((string) ($settings['social_youtube'] ?? ''))],
            ['slot' => 2, 'url' => trim((string) ($settings['social_youtube_2'] ?? ''))],
        ], fn (array $ch): bool => $ch['url'] !== ''));

        if ($channels === []) {
            return [];
        }

        $allVideos = [];
        $perChannelLimit = max(12, (int) ceil($limit / max(1, count($channels))));

        foreach ($channels as $ch) {
            $channelId = $this->resolveChannelId($ch['url']);
            if ($channelId === null) {
                continue;
            }

            $channelVideos = $this->getCachedChannelFeed($channelId, $ch['slot']);
            foreach (array_slice($channelVideos, 0, $perChannelLimit) as $video) {
                $allVideos[$video['video_id']] = $video;
            }
        }

        $items = array_values($allVideos);
        usort($items, fn (array $a, array $b): int => ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0));

        return array_slice($items, 0, max($limit, 24));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getCachedChannelFeed(string $channelId, int $slot): array
    {
        $cacheKey = "news_portal.yt_feed.{$channelId}.{$slot}";
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $videos = $this->fetchChannelFeed($channelId, $slot);

        if ($videos !== []) {
            Cache::put($cacheKey, $videos, now()->addMinutes(15));
        }

        return $videos;
    }

    public function resolveChannelId(string $url): ?string
    {
        if (preg_match('#youtube\.com/channel/(UC[\w-]+)#i', $url, $matches) === 1) {
            return $matches[1];
        }

        if (stripos($url, 'youtube.com/@BharatLive') !== false) {
            return 'UCrxGiLZ6q4Aet0ad9DCE8og';
        }

        $cacheKey = 'news_portal.yt_channel_id.'.md5($url);
        $cachedId = Cache::get($cacheKey);
        if (is_string($cachedId) && $cachedId !== '') {
            return $cachedId;
        }

        try {
            $response = $this->httpGet($url);

            if ($response === null || ! $response->successful()) {
                return null;
            }

            $html = $response->body();

            if (
                preg_match('#itemprop="channelId"\s+content="(UC[\w-]+)"#i', $html, $m) === 1
                || preg_match('#"externalId"\s*:\s*"(UC[\w-]+)"#i', $html, $m) === 1
                || preg_match('#youtube\.com/channel/(UC[\w-]+)#i', $html, $m) === 1
            ) {
                Cache::put($cacheKey, $m[1], now()->addHours(24));

                return $m[1];
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function fetchChannelFeed(string $channelId, int $slot = 1): array
    {
        try {
            $response = $this->httpGet('https://www.youtube.com/feeds/videos.xml', [
                'channel_id' => $channelId,
            ]);

            if ($response === null || ! $response->successful()) {
                return [];
            }

            $xml = @simplexml_load_string($response->body());
            if ($xml === false) {
                return [];
            }

            $channelTitle = trim((string) ($xml->author->name ?? $xml->title ?? "Channel {$slot}"));
            $videos = [];

            foreach ($xml->entry as $entry) {
                $yt = $entry->children('http://www.youtube.com/xml/schemas/2015');
                $videoId = trim((string) ($yt->videoId ?? ''));

                if ($videoId === '') {
                    continue;
                }

                $publishedRaw = trim((string) ($entry->published ?? ''));
                $publishedAt = $publishedRaw !== '' ? Carbon::parse($publishedRaw) : now();

                $videos[] = [
                    'video_id' => $videoId,
                    'title' => trim((string) ($entry->title ?? 'Latest News Video')),
                    'channel_name' => $channelTitle,
                    'channel_slot' => $slot,
                    'thumbnail' => "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg",
                    'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
                    'embed_url' => "https://www.youtube.com/embed/{$videoId}",
                    'published_at' => $publishedAt->toIso8601String(),
                    'published_human' => $publishedAt->diffForHumans(),
                    'timestamp' => $publishedAt->timestamp,
                ];
            }

            return $videos;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function httpGet(string $url, array $query = []): ?\Illuminate\Http\Client\Response
    {
        $headers = ['User-Agent' => 'Mozilla/5.0'];

        try {
            return Http::timeout(8)->retry(1, 200)->withHeaders($headers)->get($url, $query);
        } catch (\Throwable $e) {
            if (app()->isLocal() && str_contains($e->getMessage(), 'SSL certificate')) {
                return Http::withoutVerifying()->timeout(8)->retry(1, 200)->withHeaders($headers)->get($url, $query);
            }

            throw $e;
        }
    }
}
