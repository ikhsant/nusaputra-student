<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiCollection
{
    /**
     * Filter API records by search keyword against common text fields.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<int, string>  $fields
     * @return array<int, array<string, mixed>>
     */
    public static function filterBySearch(
        array $items,
        string $search,
        array $fields = ['title', 'excerpt', 'category'],
    ): array {
        if ($search === '') {
            return $items;
        }

        $needle = mb_strtolower($search);

        return array_values(array_filter($items, static function (array $item) use ($needle, $fields): bool {
            $values = [];
            foreach ($fields as $field) {
                $values[] = (string) ($item[$field] ?? '');
            }

            return str_contains(mb_strtolower(implode(' ', $values)), $needle);
        }));
    }

    /**
     * Paginate an array of API records while preserving query string parameters.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public static function paginate(array $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator(
            items: array_slice($items, ($currentPage - 1) * $perPage, $perPage),
            total: count($items),
            perPage: $perPage,
            currentPage: $currentPage,
            options: ['path' => $request->url()],
        );

        return $paginator->withQueryString();
    }
}
