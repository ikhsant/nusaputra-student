<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(MediaApiService $mediaApiService): View
    {
        return view('pages.home.index', [
            'latestNews' => $mediaApiService->getLatestNews(limit: 3),
        ]);
    }
}
