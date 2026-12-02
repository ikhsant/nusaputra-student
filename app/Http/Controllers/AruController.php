<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class AruController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        $aruNews = $mediaApiService->getLatestNews(limit: 4, category: 'aru');
        if ($aruNews === []) {
            $aruNews = $mediaApiService->getLatestNews(limit: 4, category: 'alumni-relation-unit');
        }

        $aruEvents = $eventApiService->getEvents(limit: 4, category: 'aru', timeline: 'upcoming');
        if ($aruEvents === []) {
            $aruEvents = $eventApiService->getEvents(limit: 4, category: 'alumni-relation-unit', timeline: 'upcoming');
        }

        return view('pages.units.aru.index', [
            'aruNews' => $aruNews,
            'aruEvents' => $aruEvents,
        ]);
    }
}
