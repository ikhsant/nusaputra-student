<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        $upcomingEvents = $eventApiService->getScauEvents(timeline: 'upcoming', limit: 4);

        if ($upcomingEvents === []) {
            $upcomingEvents = $eventApiService->getScauEvents(limit: 4);
        }

        return view('pages.home.index', [
            'scauAnnouncements' => array_slice($mediaApiService->getScauAnnouncements(limit: 6), 0, 3),
            'upcomingEvents' => $upcomingEvents,
            'scauAchievements' => array_slice($mediaApiService->getScauAchievements(limit: 6), 0, 3),
            'scauNews' => $mediaApiService->getScauGeneralNews(limit: 3),
            'allPosts' => $mediaApiService->getAllPostsExcludingScau(limit: 4),
        ]);
    }
}
