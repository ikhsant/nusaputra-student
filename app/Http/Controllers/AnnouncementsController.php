<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = $mediaApiService->getScauAnnouncements();

        if ($search !== '') {
            $items = $mediaApiService->filterBySearch($items, $search);
        }

        $announcements = $mediaApiService->paginate($items, 8, $request);

        return view('pages.announcements.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }
}
