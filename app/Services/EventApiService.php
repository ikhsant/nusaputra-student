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
        ?string $department = null,
    ): array {
        $baseUrl = rtrim((string) config('portals.event', ''), '/');

        if ($baseUrl === '' || $baseUrl === '#') {
            return [];
        }

        $locale = app()->getLocale();
        $timelineKey = $timeline ?: 'all';
        $departmentKey = $department ?? 'all';
        $cacheKey = "event_api_events_{$locale}_{$limit}_".($category ?? 'all')."_{$timelineKey}_{$departmentKey}";

        return Cache::remember($cacheKey, 600, function () use ($baseUrl, $limit, $category, $timeline, $department, $locale): array {
            try {
                $query = array_filter([
                    'limit' => $limit,
                    'category' => $category,
                    'locale' => $locale,
                    'timeline' => $timeline ?: null,
                    'department' => $department,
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
     * Fetch events strictly filtered to the SCAU category or department.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauEvents(?string $timeline = null, int $limit = 36): array
    {
        foreach (['scau', 'student-creativity-and-activity-unit'] as $category) {
            $events = $this->getEvents(
                limit: $limit,
                category: $category,
                timeline: $timeline,
            );

            if ($events !== []) {
                return $events;
            }
        }

        foreach (['student-cerativity-and-activity-unit', 'student-creativity-and-activity-unit', 'scau'] as $department) {
            $events = $this->getEvents(
                limit: $limit,
                timeline: $timeline,
                department: $department,
            );

            if ($events !== []) {
                return $events;
            }
        }

        return [];
    }

    /**
     * Fetch SCAU events filtered to a specific ORMAWA/department code or slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOrmawaEvents(string $department, int $limit = 4, ?string $timeline = null): array
    {
        return $this->getEvents(
            limit: $limit,
            category: 'scau',
            timeline: $timeline,
            department: $department,
        );
    }
}
