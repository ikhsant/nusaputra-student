@extends('layouts.app')

@php
    $loc = app()->getLocale();
    $orgName = $org['name'][$loc] ?? $org['name']['id'];
    $orgTagline = $org['tagline'][$loc] ?? $org['tagline']['id'] ?? '';
    $orgOverview = $org['overview'][$loc] ?? $org['overview']['id'] ?? '';
    $categoryLabel = __('student.ormawa_page.categories.' . $org['category']);
@endphp

@section('title', $orgName . ' - SAAC ' . __('student.brand.university'))
@section('meta_description', $orgOverview !== '' ? $orgOverview : __('student.ormawa_page.coming_soon_desc'))
@section('canonical', route('ormawa.show', ['slug' => $org['slug']]))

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
                    'name' => 'SCAU',
                    'item' => route('units.scau'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $orgName,
                    'item' => route('ormawa.show', ['slug' => $org['slug']]),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection

@section('content')
    @include('pages.ormawa.partials.hero')
    @include('pages.ormawa.partials.profile')
    @include('pages.ormawa.partials.structure')
    @include('pages.ormawa.partials.programs')
@endsection
