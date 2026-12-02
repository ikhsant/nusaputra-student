<?php

namespace App\Services;

use App\Support\SafeUrl;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
    public function getLatestNews(
        int $limit = 3,
        ?string $category = null,
        ?bool $featured = null,
        ?string $department = null,
        bool $strict = false,
    ): array {
        $baseUrl = rtrim((string) config('portals.media', ''), '/');

        if ($baseUrl === '' || $baseUrl === '#') {
            return [];
        }

        $locale = app()->getLocale();
        $featuredKey = $featured === null ? 'all' : ($featured ? 'featured' : 'regular');
        $departmentKey = $department ?? 'all';
        $strictKey = $strict ? 'strict' : 'flex';
        $cacheKey = "media_api_news_{$locale}_{$limit}_".($category ?? 'all')."_{$featuredKey}_{$departmentKey}_{$strictKey}";

        return Cache::remember($cacheKey, 600, function () use ($baseUrl, $limit, $category, $featured, $department, $strict, $locale): array {
            try {
                $query = array_filter([
                    'limit' => $limit,
                    'category' => $category,
                    'locale' => $locale,
                    'featured' => $featured === true ? 1 : null,
                    'department' => $department,
                    'strict' => $strict ? 1 : null,
                ], static fn ($value) => $value !== null);

                $response = Http::timeout(5)
                    ->retry(2, 200)
                    ->acceptJson()
                    ->withHeaders(array_filter([
                        'X-API-Key' => config('services.media_api.key'),
                    ]))
                    ->get("{$baseUrl}/api/v1/news", $query);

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

    /**
     * Filter article records by search keyword against title, excerpt, or category.
     *
     * @param  array<int, array<string, mixed>>  $articles
     * @return array<int, array<string, mixed>>
     */
    public function filterBySearch(array $articles, string $search): array
    {
        if ($search === '') {
            return $articles;
        }

        $needle = mb_strtolower($search);

        return array_values(array_filter($articles, static function (array $article) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', [
                (string) ($article['title'] ?? ''),
                (string) ($article['excerpt'] ?? ''),
                (string) ($article['category'] ?? ''),
            ]));

            return str_contains($haystack, $needle);
        }));
    }

    /**
     * Paginate an array of article records while preserving query string parameters.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public function paginate(array $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator(
            items: array_slice($items, ($currentPage - 1) * $perPage, $perPage),
            total: count($items),
            perPage: $perPage,
            currentPage: $currentPage,
            options: ['path' => $request->url()],
        );

        return $paginator->withQueryString();
    }
}
