<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Support\ApiCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function __invoke(Request $request, EventApiService $eventApiService): View
    {
        $search = trim((string) $request->query('q', ''));
        $timeline = (string) $request->query('timeline', 'all');

        if (! in_array($timeline, ['all', 'upcoming', 'past'], true)) {
            $timeline = 'all';
        }

        $items = $eventApiService->getScauEvents(
            timeline: $timeline === 'all' ? null : $timeline,
        );

        if ($search !== '') {
            $items = ApiCollection::filterBySearch($items, $search, [
                'title',
                'excerpt',
                'category',
                'location',
                'speaker',
            ]);
        }

        $events = ApiCollection::paginate($items, 8, $request);

        return view('pages.events.index', [
            'events' => $events,
            'search' => $search,
            'timeline' => $timeline,
        ]);
    }
}
