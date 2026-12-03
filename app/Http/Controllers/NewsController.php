<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $filters = $this->resolveOrmawaFilters($request);

        $latestNews = $filters['hasActiveFilter']
            ? []
            : $mediaApiService->getLatestNews(
                limit: 4,
                excludeCategory: 'announcements,pengumuman',
            );

        $scauItems = $filters['departmentFilter'] !== ''
            ? $mediaApiService->getOrmawaNews($filters['departmentFilter'], limit: 24)
            : $mediaApiService->getScauNews(limit: 24);

        if ($filters['search'] !== '') {
            $scauItems = $mediaApiService->filterBySearch($scauItems, $filters['search']);
        }

        $scauNews = $mediaApiService->paginate($scauItems, 8, $request);

        return view('pages.news.index', [
            ...$filters,
            'latestNews' => $latestNews,
            'scauNews' => $scauNews,
        ]);
    }
}
