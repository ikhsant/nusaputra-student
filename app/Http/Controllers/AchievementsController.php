<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AchievementsController extends Controller
{
    public function __invoke(Request $request, MediaApiService $mediaApiService): View
    {
        $filters = $this->resolveOrmawaFilters($request);

        $items = $filters['departmentFilter'] !== ''
            ? $mediaApiService->getOrmawaAchievements($filters['departmentFilter'], limit: 24)
            : $mediaApiService->getScauAchievements(limit: 24);

        if ($filters['search'] !== '') {
            $items = $mediaApiService->filterBySearch($items, $filters['search']);
        }

        $achievements = $mediaApiService->paginate($items, 8, $request);

        return view('pages.achievements.index', [
            ...$filters,
            'achievements' => $achievements,
        ]);
    }
}
