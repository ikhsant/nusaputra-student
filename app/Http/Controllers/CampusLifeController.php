<?php

namespace App\Http\Controllers;

use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Campus Life section — content migrated from campuslife.nusaputra.ac.id
 * (see config/campus_life.php). Genusian Stories is fed live from the
 * Nusa Putra Media API.
 */
class CampusLifeController extends Controller
{
    /**
     * Campus Life main page. The news section is fed by the Media API
     * (category "campus-life"), 6 per page, paged on the portal side.
     */
    public function index(Request $request, MediaApiService $media, string $locale): View
    {
        return $this->page('overview', $locale, [
            'news' => $media->paginate($media->getCampusLifeNews(), 6, $request)->fragment('campus-news'),
            'newsCategoryUrl' => portal_url('media', 'news?category='.MediaApiService::CAMPUS_LIFE_CATEGORY),
        ]);
    }

    public function sukabumi(string $locale): View
    {
        return $this->page('sukabumi', $locale);
    }

    /**
     * Genusian Stories: fully driven by the Media API (category
     * "genusian-stories"), 6 per page. The API caps results at 24 and
     * ignores page/offset, so paging happens on the portal side.
     */
    public function stories(Request $request, MediaApiService $media, string $locale): View
    {
        return $this->page('stories', $locale, [
            'stories' => $media->paginate($media->getGenusianStories(), 6, $request)->fragment('articles'),
            'mediaCategoryUrl' => portal_url('media', 'news?category='.MediaApiService::GENUSIAN_STORIES_CATEGORY),
        ]);
    }

    public function faq(string $locale): View
    {
        return $this->page('faq', $locale);
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function page(string $key, string $locale, array $extra = []): View
    {
        return view("pages.campus-life.{$key}", array_merge([
            'ui' => config("campus_life.{$locale}.ui"),
            'page' => config("campus_life.{$locale}.{$key}"),
            'overview' => config("campus_life.{$locale}.overview"),
        ], $extra));
    }
}
