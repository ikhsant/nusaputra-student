@extends('layouts.app')

@section('title', __('student.aru_page.seo_title'))
@section('meta_description', __('student.aru_page.seo_description'))
@section('canonical', route('units.aru'))

@section('structured_data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => __('student.nav.home'),
                    'item' => route('home'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => __('student.nav.units'),
                    'item' => route('home') . '#units',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => __('student.nav.units_menu.aru'),
                    'item' => route('units.aru'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.units.aru.partials.hero')
    @include('pages.units.aru.partials.overview')
    @include('pages.units.aru.partials.scope')
    @include('pages.units.aru.partials.ecosystem')
@endsection
