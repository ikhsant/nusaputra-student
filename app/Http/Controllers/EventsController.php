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
        $filters = $this->resolveOrmawaFilters($request);
        $timeline = (string) $request->query('timeline', 'all');

        if (! in_array($timeline, ['all', 'upcoming', 'past'], true)) {
            $timeline = 'all';
        }

        $resolvedTimeline = $timeline === 'all' ? null : $timeline;

        $items = $filters['departmentFilter'] !== ''
            ? $eventApiService->getOrmawaEvents($filters['departmentFilter'], limit: 36, timeline: $resolvedTimeline)
            : $eventApiService->getScauEvents(timeline: $resolvedTimeline);

        if ($filters['search'] !== '') {
            $items = ApiCollection::filterBySearch($items, $filters['search'], [
                'title',
                'excerpt',
                'category',
                'location',
                'speaker',
            ]);
        }

        $events = ApiCollection::paginate($items, 8, $request);

        return view('pages.events.index', [
            ...$filters,
            'events' => $events,
            'timeline' => $timeline,
        ]);
    }
}
