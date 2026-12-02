<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class ScauController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        $scauNews = $mediaApiService->getLatestNews(limit: 4, category: 'scau');
        if ($scauNews === []) {
            $scauNews = $mediaApiService->getLatestNews(limit: 4, category: 'student-creativity-and-activity-unit');
        }

        $scauEvents = $eventApiService->getScauEvents(timeline: 'upcoming', limit: 4);

        return view('pages.units.scau.index', [
            'scauNews' => $scauNews,
            'scauEvents' => $scauEvents,
        ]);
    }
}
