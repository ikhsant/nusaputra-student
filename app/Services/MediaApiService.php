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
        ?string $author = null,
        ?string $excludeCategory = null,
    ): array {
        $baseUrl = rtrim((string) config('portals.media', ''), '/');

        if ($baseUrl === '' || $baseUrl === '#') {
            return [];
        }

        $locale = app()->getLocale();
        $featuredKey = $featured === null ? 'all' : ($featured ? 'featured' : 'regular');
        $departmentKey = $department ?? 'all';
        $strictKey = $strict ? 'strict' : 'flex';
        $authorKey = $author !== null ? md5($author) : 'all';
        $excludeKey = $excludeCategory !== null ? md5($excludeCategory) : 'none';
        $cacheKey = "media_api_news_{$locale}_{$limit}_".($category ?? 'all')."_{$featuredKey}_{$departmentKey}_{$strictKey}_{$authorKey}_{$excludeKey}";

        return Cache::remember($cacheKey, 600, function () use ($baseUrl, $limit, $category, $featured, $department, $strict, $author, $excludeCategory, $locale): array {
            try {
                $query = array_filter([
                    'limit' => $limit,
                    'category' => $category,
                    'locale' => $locale,
                    'featured' => $featured === true ? 1 : null,
                    'department' => $department,
                    'strict' => $strict ? 1 : null,
                    'author' => $author,
                    'exclude_category' => $excludeCategory,
                ], static fn ($value) => $value !== null);

                $response = Http::timeout(5)
                    ->retry(2, 200)
                    ->acceptJson()
                    ->withHeaders(array_filter([
                        'User-Agent' => 'NusaPutraStudentPortal/1.0',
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

    /**
     * Media category slug feeding Campus Life > Genusian Stories.
     */
    public const GENUSIAN_STORIES_CATEGORY = 'genusian-stories';

    /**
     * Media category slug feeding the news section of the Campus Life page.
     */
    public const CAMPUS_LIFE_CATEGORY = 'campus-life';

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getCampusLifeNews(int $limit = 24): array
    {
        return $this->getLatestNews(limit: $limit, category: self::CAMPUS_LIFE_CATEGORY);
    }

    /**
     * Fetch every article in the "Genusian Stories" category (API caps at 24).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getGenusianStories(int $limit = 24): array
    {
        return $this->getLatestNews(limit: $limit, category: self::GENUSIAN_STORIES_CATEGORY);
    }

    /**
     * Known department slugs for SCAU on Nusa Putra Media.
     *
     * @var array<int, string>
     */
    private const SCAU_DEPARTMENTS = [
        'student-cerativity-and-activity-unit',
        'student-creativity-and-activity-unit',
        'scau',
    ];

    /**
     * Fetch Flash News & Prestasi articles belonging to the SCAU department (excluding announcements).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauNews(int $limit = 24): array
    {
        foreach (self::SCAU_DEPARTMENTS as $department) {
            $items = $this->getLatestNews(
                limit: $limit,
                department: $department,
                strict: true,
                excludeCategory: 'announcements,pengumuman',
            );

            if ($items !== []) {
                return $items;
            }
        }

        $items = $this->getLatestNews(
            limit: $limit,
            author: 'SCAU',
            excludeCategory: 'announcements,pengumuman',
        );

        if ($items !== []) {
            return $items;
        }

        $items = $this->getLatestNews(limit: $limit, category: 'scau');

        return $items !== [] ? $items : $this->getLatestNews(limit: $limit, category: 'student-creativity-and-activity-unit');
    }

    /**
     * Fetch achievement (Prestasi) articles belonging to the SCAU department.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauAchievements(int $limit = 6): array
    {
        foreach (self::SCAU_DEPARTMENTS as $department) {
            foreach (['prestasi', 'achievements', 'achievement'] as $category) {
                $items = $this->getLatestNews(
                    limit: $limit,
                    category: $category,
                    department: $department,
                    strict: true,
                );

                if ($items !== []) {
                    return $items;
                }
            }
        }

        return [];
    }

    /**
     * Fetch achievement (Prestasi) articles filtered strictly to a specific ORMAWA department slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOrmawaAchievements(string $department, int $limit = 24): array
    {
        foreach (['prestasi', 'achievements', 'achievement'] as $category) {
            $items = $this->getLatestNews(
                limit: $limit,
                category: $category,
                department: $department,
                strict: true,
            );

            if ($items !== []) {
                return $items;
            }
        }

        return [];
    }

    /**
     * Fetch general SCAU news excluding both announcements and Prestasi/achievement articles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauGeneralNews(int $limit = 6): array
    {
        $allScau = $this->getScauNews(limit: max($limit * 4, 24));

        if ($allScau === []) {
            return [];
        }

        $excludedKeys = [];
        foreach (array_merge($this->getScauAchievements(limit: 24), $this->getScauAnnouncements(limit: 24)) as $excluded) {
            $key = $excluded['id'] ?? $excluded['url'] ?? null;
            if ($key !== null) {
                $excludedKeys[(string) $key] = true;
            }
        }

        $filtered = array_values(array_filter($allScau, static function (array $item) use ($excludedKeys): bool {
            $key = $item['id'] ?? $item['url'] ?? null;
            if ($key !== null && isset($excludedKeys[(string) $key])) {
                return false;
            }

            $category = mb_strtolower((string) ($item['category'] ?? ''));

            return ! in_array($category, ['prestasi', 'achievement', 'achievements', 'announcement', 'announcements', 'pengumuman'], true);
        }));

        return array_slice($filtered, 0, $limit);
    }

    /**
     * Fetch SCAU news articles filtered strictly to a specific ORMAWA department slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOrmawaNews(string $department, int $limit = 4): array
    {
        $items = $this->getLatestNews(
            limit: $limit,
            author: 'SCAU',
            excludeCategory: 'announcements,pengumuman',
            department: $department,
            strict: true,
        );

        if ($items !== []) {
            return $items;
        }

        return $this->getLatestNews(
            limit: $limit,
            category: 'scau',
            department: $department,
            strict: true,
        );
    }

    /**
     * Fetch announcements filtered strictly to a specific ORMAWA department slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOrmawaAnnouncements(string $department, int $limit = 24): array
    {
        foreach (['announcements', 'pengumuman'] as $category) {
            $items = $this->getLatestNews(
                limit: $limit,
                category: $category,
                department: $department,
                strict: true,
            );

            if ($items !== []) {
                return $items;
            }
        }

        return [];
    }

    /**
     * Fetch announcements strictly filtered to both pengumuman/announcements and SCAU.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getScauAnnouncements(int $limit = 24): array
    {
        foreach (self::SCAU_DEPARTMENTS as $department) {
            foreach (['announcements', 'pengumuman'] as $category) {
                $strictItems = $this->getLatestNews(
                    limit: $limit,
                    category: $category,
                    department: $department,
                    strict: true,
                );

                if ($strictItems !== []) {
                    return $strictItems;
                }
            }
        }

        foreach (['announcements', 'pengumuman'] as $category) {
            $authorItems = $this->getLatestNews(
                limit: $limit,
                category: $category,
                author: 'SCAU',
            );

            if ($authorItems !== []) {
                return $authorItems;
            }
        }

        $pengumumanItems = $this->getLatestNews(limit: $limit, category: 'pengumuman');
        if ($pengumumanItems === []) {
            $pengumumanItems = $this->getLatestNews(limit: $limit, category: 'announcements');
        }

        $scauItems = $this->getLatestNews(limit: $limit, category: 'scau');
        if ($scauItems === []) {
            $scauItems = $this->getLatestNews(limit: $limit, category: 'student-creativity-and-activity-unit');
        }

        if ($pengumumanItems === [] || $scauItems === []) {
            return [];
        }

        $scauKeys = [];
        foreach ($scauItems as $item) {
            $key = $item['id'] ?? $item['url'] ?? null;
            if ($key !== null) {
                $scauKeys[(string) $key] = true;
            }
        }

        return array_values(array_filter($pengumumanItems, static function (array $item) use ($scauKeys): bool {
            $key = $item['id'] ?? $item['url'] ?? null;

            return $key !== null && isset($scauKeys[(string) $key]);
        }));
    }

    /**
     * Fetch latest university posts from Nusa Putra Media excluding the SCAU department.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllPostsExcludingScau(int $limit = 4): array
    {
        $allPosts = $this->getLatestNews(
            limit: max($limit * 4, 24),
            excludeCategory: 'announcements,pengumuman',
        );

        if ($allPosts === []) {
            return [];
        }

        $scauKeys = [];
        foreach ($this->getScauNews(limit: 24) as $scauItem) {
            $key = $scauItem['id'] ?? $scauItem['url'] ?? null;
            if ($key !== null) {
                $scauKeys[(string) $key] = true;
            }
        }

        $filtered = array_values(array_filter($allPosts, static function (array $item) use ($scauKeys): bool {
            $key = $item['id'] ?? $item['url'] ?? null;
            if ($key !== null && isset($scauKeys[(string) $key])) {
                return false;
            }

            $meta = mb_strtolower(implode(' ', [
                (string) ($item['byline'] ?? ''),
                (string) ($item['author_name'] ?? ''),
                (string) ($item['department'] ?? ''),
                (string) ($item['category'] ?? ''),
            ]));

            foreach (['scau', 'student creativity and activity unit', 'student cerativity and activity unit'] as $needle) {
                if (str_contains($meta, $needle)) {
                    return false;
                }
            }

            return true;
        }));

        return array_slice($filtered, 0, $limit);
    }
}
