@extends('layouts.app')

@section('title', __('student.scu_page.seo_title'))
@section('meta_description', __('student.scu_page.seo_description'))
@section('canonical', route('units.scu'))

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
                    'name' => __('student.nav.units_menu.scu'),
                    'item' => route('units.scu'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.units.scu.partials.hero')
    @include('pages.units.scu.partials.guide')
@endsection
