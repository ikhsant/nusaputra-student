<?php

namespace App\Support;

final class SafeUrl
{
    /**
     * Sanitize a URL, permitting only relative paths or http/https schemes.
     */
    public static function sanitize(mixed $url): ?string
    {
        if (! is_string($url) || ($url = trim($url)) === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }

    /**
     * Strip non-http(s) URLs (e.g. javascript:, data:) from untrusted API records.
     *
     * @param  array<int, mixed>  $items
     * @param  array<int, string>  $keys
     * @return array<int, array<string, mixed>>
     */
    public static function sanitizeRecords(array $items, array $keys): array
    {
        return array_values(array_map(function (array $item) use ($keys): array {
            foreach ($keys as $key) {
                if (array_key_exists($key, $item)) {
                    $item[$key] = self::sanitize($item[$key]);
                }
            }

            return $item;
        }, array_filter($items, 'is_array')));
    }
}
