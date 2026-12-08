@extends('layouts.app')

@section('title', $selectedOrmawaLabel !== '' ? __('student.achievements_page.ormawa_title', ['name' => $selectedOrmawaLabel]) . ' - ' . __('student.brand.title') : __('student.achievements_page.seo_title'))
@section('meta_description', __('student.achievements_page.seo_description'))
@section('canonical', route('achievements'))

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
                    'name' => __('student.nav.info_menu.achievements'),
                    'item' => route('achievements'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.achievements.partials.hero')
    @include('pages.achievements.partials.feed')
@endsection
