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
     * Fetch events tagged with the SCAU department.
     *
     * The Event API models SCAU as a department (support unit), not a category;
     * categories describe the event type (seminar, festival, ...).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauEvents(?string $timeline = null, int $limit = 36): array
    {
        return $this->getEvents(
            limit: $limit,
            timeline: $timeline,
            department: 'SCAU',
        );
    }

    /**
     * Fetch events tagged with a specific ORMAWA department.
     *
     * Accepts a portal ORMAWA slug; the Event API department code is resolved
     * from config('ormawa.<slug>.event_department'), falling back to the slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOrmawaEvents(string $slug, int $limit = 4, ?string $timeline = null): array
    {
        return $this->getEvents(
            limit: $limit,
            timeline: $timeline,
            department: $this->resolveEventDepartment($slug),
        );
    }

    /**
     * Map a portal ORMAWA slug to its Event API department code.
     */
    public function resolveEventDepartment(string $slug): string
    {
        $code = config("ormawa.{$slug}.event_department");

        return is_string($code) && $code !== '' ? $code : $slug;
    }
}
