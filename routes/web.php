<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\AruController;
use App\Http\Controllers\AttributesController;
use App\Http\Controllers\CampusLifeController;
use App\Http\Controllers\CsuController;
use App\Http\Controllers\EuController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\GuidelinesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IcuController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrmawaController;
use App\Http\Controllers\ScauController;
use App\Http\Controllers\ScuController;
use Illuminate\Support\Facades\Route;

// Redirect root to active session locale or default 'id'
Route::get('/', function () {
    $locale = session('locale', 'id');
    if (! in_array($locale, ['id', 'en'], true)) {
        $locale = 'id';
    }

    return redirect("/{$locale}");
});

// Bilingual Public Portal (/id and /en)
Route::prefix('{locale}')
    ->whereIn('locale', ['id', 'en'])
    ->middleware('locale.route')
    ->group(function (): void {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/about', AboutController::class)->name('about');
        Route::get('/attributes', AttributesController::class)->name('attributes');
        Route::get('/guidelines', GuidelinesController::class)->name('guidelines');
        Route::get('/units/scau', ScauController::class)->name('units.scau');
        Route::get('/ormawa/{slug}', [OrmawaController::class, 'show'])->name('ormawa.show');
        Route::get('/units/csu', CsuController::class)->name('units.csu');
        Route::get('/units/aru', AruController::class)->name('units.aru');
        Route::get('/units/icu', IcuController::class)->name('units.icu');
        Route::get('/units/scu', ScuController::class)->name('units.scu');
        Route::get('/units/eu', EuController::class)->name('units.eu');
        Route::get('/announcements', AnnouncementsController::class)->name('announcements');
        Route::get('/events', EventsController::class)->name('events');
        Route::get('/news', NewsController::class)->name('news');

        // Campus Life (migrated from campuslife.nusaputra.ac.id)
        Route::prefix('campus-life')->name('campus-life.')->controller(CampusLifeController::class)->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/study-at-npu', 'study')->name('study');
            Route::get('/explore-npu', 'explore')->name('explore');
            Route::get('/life-in-sukabumi', 'sukabumi')->name('sukabumi');
            Route::get('/stories', 'stories')->name('stories');
            Route::get('/stories/{slug}', 'story')->where('slug', '[a-z0-9-]+')->name('story');
            Route::get('/faq-contact', 'faq')->name('faq');
        });
    });

// Dynamic Robots.txt matching active environment domain
Route::get('/robots.txt', function () {
    $robots = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /editorial/',
        'Disallow: /login',
        'Disallow: /logout',
        '',
        'Sitemap: '.url('/sitemap.xml'),
    ];

    return response(implode("\n", $robots), 200, [
        'Content-Type' => 'text/plain; charset=utf-8',
    ]);
});
