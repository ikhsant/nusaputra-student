<?php

namespace App\Services;

use App\Support\SafeUrl;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class EventApiService
{
    /**
     * Fetch published events from Nusa Putra Event API (event.nusaputra.ac.id) with caching.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEvents(
        int $limit = 36,
        ?string $category = null,
        ?string $timeline = null,
    ): array {
        $baseUrl = rtrim((string) config('portals.event', ''), '/');

        if ($baseUrl === '' || $baseUrl === '#') {
            return [];
        }

        $locale = app()->getLocale();
        $timelineKey = $timeline ?: 'all';
        $cacheKey = "event_api_events_{$locale}_{$limit}_".($category ?? 'all')."_{$timelineKey}";

        return Cache::remember($cacheKey, 600, function () use ($baseUrl, $limit, $category, $timeline, $locale): array {
            try {
                $query = array_filter([
                    'limit' => $limit,
                    'category' => $category,
                    'locale' => $locale,
                    'timeline' => $timeline ?: null,
                ], static fn ($value) => $value !== null);

                $response = Http::timeout(5)
                    ->retry(2, 200)
                    ->acceptJson()
                    ->withHeaders(array_filter([
                        'User-Agent' => 'NusaPutraStudentPortal/1.0',
                        'X-API-Key' => config('services.event_api.key'),
                    ]))
                    ->get("{$baseUrl}/api/v1/events", $query);

                if (! $response->successful()) {
                    return [];
                }

                $items = $response->json('data', []);

                if (! is_array($items)) {
                    return [];
                }

                return SafeUrl::sanitizeRecords($items, ['url', 'event_url', 'image']);
            } catch (Throwable) {
                return [];
            }
        });
    }

    /**
     * Fetch events strictly filtered to the SCAU category.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauEvents(?string $timeline = null, int $limit = 36): array
    {
        $events = $this->getEvents(
            limit: $limit,
            category: 'scau',
            timeline: $timeline,
        );

        if ($events === []) {
            $events = $this->getEvents(
                limit: $limit,
                category: 'student-creativity-and-activity-unit',
                timeline: $timeline,
            );
        }

        return $events;
    }
}
