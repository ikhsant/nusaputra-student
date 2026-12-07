<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

/**
 * Campus Life section — content migrated from campuslife.nusaputra.ac.id
 * (see config/campus_life.php). Six compact sub-pages cover every page
 * of the legacy site.
 */
class CampusLifeController extends Controller
{
    public function index(string $locale): View
    {
        return $this->page('overview', $locale);
    }

    public function study(string $locale): View
    {
        return $this->page('study', $locale);
    }

    public function explore(string $locale): View
    {
        return $this->page('explore', $locale);
    }

    public function sukabumi(string $locale): View
    {
        return $this->page('sukabumi', $locale);
    }

    public function stories(string $locale): View
    {
        return $this->page('stories', $locale, [
            'articles' => $this->articles($locale),
        ]);
    }

    public function story(string $locale, string $slug): View
    {
        $article = collect($this->articles($locale))->firstWhere('slug', $slug);

        if ($article === null) {
            abort(404);
        }

        return view('pages.campus-life.story', [
            'ui' => config("campus_life.{$locale}.ui"),
            'section' => config("campus_life.{$locale}.stories"),
            'article' => $article,
            'others' => collect($this->articles($locale))->where('slug', '!=', $slug)->take(3)->values()->all(),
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

    /**
     * @return array<int, array<string, mixed>>
     */
    private function articles(string $locale): array
    {
        return array_map(static function (array $article) use ($locale): array {
            return [
                'slug' => $article['slug'],
                'image' => $article['image'],
                'date' => $article['date'],
                'category' => $article['category'],
                'source' => $article['source'],
                'title' => $article['title'][$locale],
                'body' => $article['body'][$locale],
            ];
        }, config('campus_life.articles', []));
    }
}
