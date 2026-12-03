<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        return view('pages.home.index', [
            'latestNews' => $mediaApiService->getLatestNews(
                limit: 3,
                excludeCategory: 'announcements,pengumuman',
            ),
            'scauAnnouncements' => array_slice($mediaApiService->getScauAnnouncements(limit: 6), 0, 3),
            'upcomingEvents' => $eventApiService->getScauEvents(timeline: 'upcoming', limit: 4),
        ]);
    }
}
