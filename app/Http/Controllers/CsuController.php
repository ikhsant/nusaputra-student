<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class CsuController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        $csuNews = $mediaApiService->getLatestNews(limit: 4, category: 'csu');
        if ($csuNews === []) {
            $csuNews = $mediaApiService->getLatestNews(limit: 4, category: 'career-service-unit');
        }

        $csuEvents = $eventApiService->getEvents(limit: 4, category: 'csu', timeline: 'upcoming');
        if ($csuEvents === []) {
            $csuEvents = $eventApiService->getEvents(limit: 4, category: 'career-service-unit', timeline: 'upcoming');
        }

        return view('pages.units.csu.index', [
            'csuNews' => $csuNews,
            'csuEvents' => $csuEvents,
        ]);
    }
}
