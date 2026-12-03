<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $filters = $this->resolveOrmawaFilters($request);

        $items = $filters['departmentFilter'] !== ''
            ? $mediaApiService->getOrmawaAnnouncements($filters['departmentFilter'], limit: 24)
            : $mediaApiService->getScauAnnouncements();

        if ($filters['search'] !== '') {
            $items = $mediaApiService->filterBySearch($items, $filters['search']);
        }

        $announcements = $mediaApiService->paginate($items, 8, $request);

        return view('pages.announcements.index', [
            ...$filters,
            'announcements' => $announcements,
        ]);
    }
}
