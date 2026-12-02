<?php

namespace App\Services;

use App\Support\SafeUrl;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class MediaApiService
{
    /**
     * Fetch latest news from nusaputra-media with caching and resilient fallback.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestNews(int $limit = 3, ?string $category = null): array
    {
        $baseUrl = rtrim((string) config('portals.media', ''), '/');

        if ($baseUrl === '' || $baseUrl === '#') {
            return [];
        }

        $locale = app()->getLocale();
        $cacheKey = "media_api_news_{$locale}_{$limit}_".($category ?? 'all');

        return Cache::remember($cacheKey, 600, function () use ($baseUrl, $limit, $category, $locale): array {
            try {
                $response = Http::timeout(5)
                    ->retry(2, 200)
                    ->acceptJson()
                    ->withHeaders(array_filter([
                        'X-API-Key' => config('services.media_api.key'),
                    ]))
                    ->get("{$baseUrl}/api/v1/news", array_filter([
                        'limit' => $limit,
                        'category' => $category,
                        'locale' => $locale,
                    ]));

                if (! $response->successful()) {
                    return [];
                }

                $items = $response->json('data', []);

                if (! is_array($items)) {
                    return [];
                }

                return SafeUrl::sanitizeRecords($items, ['url', 'image', 'thumbnail']);
            } catch (Throwable) {
                return [];
            }
        });
    }
}
