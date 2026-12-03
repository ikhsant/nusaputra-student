<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $search = trim((string) $request->query('q', ''));

        $latestNews = $mediaApiService->getLatestNews(
            limit: 4,
            excludeCategory: 'announcements,pengumuman',
        );

        $scauItems = $mediaApiService->getScauNews(limit: 24);

        if ($search !== '') {
            $latestNews = $mediaApiService->filterBySearch($latestNews, $search);
            $scauItems = $mediaApiService->filterBySearch($scauItems, $search);
        }

        $scauNews = $mediaApiService->paginate($scauItems, 8, $request);

        return view('pages.news.index', [
            'latestNews' => $latestNews,
            'scauNews' => $scauNews,
            'search' => $search,
        ]);
    }
}
