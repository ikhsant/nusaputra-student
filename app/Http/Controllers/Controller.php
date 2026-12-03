<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve validated search and unified ORMAWA department filter parameters from the request.
     *
     * @return array{
     *     search: string,
     *     selectedOrmawa: string,
     *     selectedOrmawaLabel: string,
     *     selectedOrmawaGroupTitle: string,
     *     departmentFilter: string,
     *     hasActiveFilter: bool,
     *     ormawaGroups: array<string, array{title: string, items: array<int, array<string, mixed>>}>
     * }
     */
    protected function resolveOrmawaFilters(Request $request): array
    {
        $search = trim((string) $request->query('q', ''));
        $rawSelected = trim((string) $request->query(
            'ormawa',
            $request->query('hima', $request->query('ukm', '')),
        ));

        $rawGroups = __('student.scau_page.directory_groups');
        $ormawaGroups = [];
        $slugLabels = [];
        $slugGroupTitles = [];

        if (is_array($rawGroups)) {
            foreach ($rawGroups as $groupKey => $group) {
                $groupTitle = (string) ($group['title'] ?? strtoupper((string) $groupKey));
                $items = is_array($group['items'] ?? null) ? $group['items'] : [];
                $ormawaGroups[$groupKey] = [
                    'title' => $groupTitle,
                    'items' => $items,
                ];

                foreach ($items as $item) {
                    if (! empty($item['slug'])) {
                        $slugLabels[$item['slug']] = trim(($item['abbr'] ?? '').' — '.($item['name'] ?? ''), ' —');
                        $slugGroupTitles[$item['slug']] = $groupTitle;
                    }
                }
            }
        }

        $selectedOrmawa = array_key_exists($rawSelected, $slugLabels) ? $rawSelected : '';

        return [
            'search' => $search,
            'selectedOrmawa' => $selectedOrmawa,
            'selectedOrmawaLabel' => $slugLabels[$selectedOrmawa] ?? '',
            'selectedOrmawaGroupTitle' => $slugGroupTitles[$selectedOrmawa] ?? '',
            'departmentFilter' => $selectedOrmawa,
            'hasActiveFilter' => $search !== '' || $selectedOrmawa !== '',
            'ormawaGroups' => $ormawaGroups,
        ];
    }
}
