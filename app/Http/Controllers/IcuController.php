<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use App\Support\ApiCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class IcuController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService, EventApiService $eventApiService): View
    {
        $search = trim((string) $request->query('q', ''));
        $allPartners = config('partners', []);
        $filteredPartners = $search !== ''
            ? ApiCollection::filterBySearch($allPartners, $search, ['name', 'domain', 'url'])
            : $allPartners;

        $partners = ApiCollection::paginate($filteredPartners, 24, $request);

        $icuNews = $mediaApiService->getLatestNews(limit: 4, category: 'icu');
        if ($icuNews === []) {
            $icuNews = $mediaApiService->getLatestNews(limit: 4, category: 'institution-collaboration-unit');
        }

        $icuEvents = $eventApiService->getEvents(limit: 4, category: 'icu', timeline: 'upcoming');
        if ($icuEvents === []) {
            $icuEvents = $eventApiService->getEvents(limit: 4, category: 'institution-collaboration-unit', timeline: 'upcoming');
        }

        return view('pages.units.icu.index', [
            'partners' => $partners,
            'totalPartners' => count($allPartners),
            'search' => $search,
            'icuNews' => $icuNews,
            'icuEvents' => $icuEvents,
        ]);
    }
}
