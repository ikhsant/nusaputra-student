<?php

namespace App\Http\Controllers;

use App\Services\EventApiService;
use App\Services\MediaApiService;
use Illuminate\Contracts\View\View;

class OrmawaController extends Controller
{
    public function show(
        string $locale,
        string $slug,
        MediaApiService $mediaApiService,
        EventApiService $eventApiService,
    ): View {
        $org = $this->resolveOrganization($slug);

        if ($org === null) {
            abort(404);
        }

        return view('pages.ormawa.show', [
            'org' => $org,
            'locale' => $locale,
            'scauAnnouncements' => $mediaApiService->getOrmawaAnnouncements($slug, limit: 4),
            'scauNews' => $mediaApiService->getOrmawaNews($slug, limit: 4),
            'scauEvents' => $eventApiService->getOrmawaEvents($org['abbr'] ?? $slug, limit: 4),
        ]);
    }

    /**
     * Resolve organization metadata from the SCAU directory and optional config overrides.
     *
     * @return array<string, mixed>|null
     */
    private function resolveOrganization(string $slug): ?array
    {
        $groups = __('student.scau_page.directory_groups');
        $idGroups = trans('student.scau_page.directory_groups', [], 'id');
        $enGroups = trans('student.scau_page.directory_groups', [], 'en');

        $base = null;
        $category = 'ormawa';
        $index = 0;

        foreach ($groups as $groupKey => $group) {
            foreach ($group['items'] as $idx => $item) {
                if (($item['slug'] ?? '') === $slug) {
                    $base = $item;
                    $category = $groupKey;
                    $index = $idx;
                    break 2;
                }
            }
        }

        if ($base === null) {
            return config("ormawa.{$slug}");
        }

        $idName = $idGroups[$category]['items'][$index]['name'] ?? $base['name'];
        $enName = $enGroups[$category]['items'][$index]['name'] ?? $base['name'];

        $default = [
            'slug' => $slug,
            'abbr' => $base['abbr'],
            'category' => $category,
            'logo' => $base['logo'] ?? null,
            'name' => [
                'id' => $idName,
                'en' => $enName,
            ],
        ];

        $override = config("ormawa.{$slug}", []);

        return array_replace($default, is_array($override) ? $override : []);
    }
}
