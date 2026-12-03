@extends('layouts.app')

@section('title', $selectedOrmawaLabel !== '' ? __('student.events_page.ormawa_title', ['name' => $selectedOrmawaLabel]) . ' - ' . __('student.brand.subtitle') : __('student.events_page.seo_title'))
@section('meta_description', __('student.events_page.seo_description'))
@section('canonical', route('events'))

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
                    'name' => __('student.nav.info_menu.schedule'),
                    'item' => route('events'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.events.partials.hero')
    @include('pages.events.partials.feed')
@endsection
