<?php

if (! function_exists('portal_url')) {
    /**
     * Generate an absolute or relative URL to a Nusa Putra sub-portal or ecosystem website.
     */
    function portal_url(string $portal, string $path = ''): string
    {
        $baseUrl = config("portals.{$portal}");

        if ($baseUrl === null || $baseUrl === '' || $baseUrl === '#') {
            if ($portal === 'student') {
                return $path ? (str_starts_with($path, '#') ? "/{$path}" : '/'.ltrim($path, '/')) : '/';
            }

            return $path ? (str_starts_with($path, '#') ? $path : "#{$path}") : '#';
        }

        if ($baseUrl === '/') {
            if ($path === '') {
                return '/';
            }

            return str_starts_with($path, '#') ? "/{$path}" : '/'.ltrim($path, '/');
        }

        $baseUrl = rtrim((string) $baseUrl, '/');

        if ($path === '') {
            return $baseUrl;
        }

        if (str_starts_with($path, '#')) {
            return "{$baseUrl}{$path}";
        }

        return "{$baseUrl}/".ltrim($path, '/');
    }
}

if (! function_exists('localized_url')) {
    /**
     * Generate the current URL switched to the target locale ('id' or 'en').
     */
    function localized_url(string $locale): string
    {
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $segments = request()->segments();

        if (! empty($segments) && in_array($segments[0], ['id', 'en'], true)) {
            $segments[0] = $locale;
        } else {
            array_unshift($segments, $locale);
        }

        $path = '/'.implode('/', $segments);
        $query = request()->getQueryString();

        return url($query ? "{$path}?{$query}" : $path);
    }
}
