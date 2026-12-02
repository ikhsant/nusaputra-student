@extends('layouts.app')

@section('title', __('student.csu_page.seo_title'))
@section('meta_description', __('student.csu_page.seo_description'))
@section('canonical', route('units.csu'))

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
                    'name' => __('student.nav.units_menu.csu'),
                    'item' => route('units.csu'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.units.csu.partials.hero')
    @include('pages.units.csu.partials.overview')
    @include('pages.units.csu.partials.scope')
    @include('pages.units.csu.partials.ecosystem')
@endsection
