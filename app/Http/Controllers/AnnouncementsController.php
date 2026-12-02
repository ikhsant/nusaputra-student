<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = $this->fetchScauAnnouncements($mediaApiService);

        if ($search !== '') {
            $items = $mediaApiService->filterBySearch($items, $search);
        }

        $announcements = $mediaApiService->paginate($items, 8, $request);

        return view('pages.announcements.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }

    /**
     * Fetch announcements strictly filtered to both pengumuman/announcements and SCAU.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchScauAnnouncements(MediaApiService $mediaApiService): array
    {
        foreach (['pengumuman', 'announcements'] as $category) {
            $strictItems = $mediaApiService->getLatestNews(
                limit: 24,
                category: $category,
                department: 'scau',
                strict: true,
            );

            if ($strictItems !== []) {
                return $strictItems;
            }
        }

        $pengumumanItems = $mediaApiService->getLatestNews(limit: 24, category: 'pengumuman');
        if ($pengumumanItems === []) {
            $pengumumanItems = $mediaApiService->getLatestNews(limit: 24, category: 'announcements');
        }

        $scauItems = $mediaApiService->getLatestNews(limit: 24, category: 'scau');
        if ($scauItems === []) {
            $scauItems = $mediaApiService->getLatestNews(limit: 24, category: 'student-creativity-and-activity-unit');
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
}
