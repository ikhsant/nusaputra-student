<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO Meta Tags -->
    @if(View::hasSection('full_title'))
        <title>@yield('full_title')</title>
    @else
        <title>@yield('title', __('student.seo.default_title')) - {{ __('student.brand.motto') }}</title>
    @endif
    <meta name="description" content="@yield('meta_description', __('student.seo.default_description'))">
    <meta name="keywords" content="@yield('meta_keywords', __('student.seo.default_keywords'))">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Multilingual Hreflang Tags -->
    @if(View::hasSection('hreflang_tags'))
        @yield('hreflang_tags')
    @else
        <link rel="alternate" hreflang="id" href="{{ localized_url('id') }}">
        <link rel="alternate" hreflang="en" href="{{ localized_url('en') }}">
        <link rel="alternate" hreflang="x-default" href="{{ localized_url('id') }}">
    @endif

    <!-- Open Graph Meta Tags -->
    <meta property="og:site_name" content="{{ __('student.brand.subtitle') }} - {{ __('student.brand.university') }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'id' ? 'id_ID' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'id' ? 'en_US' : 'id_ID' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', View::getSection('title', __('student.seo.default_title')))">
    <meta property="og:description" content="@yield('og_description', View::getSection('meta_description', __('student.seo.default_description')))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('assets/logo/logo_normal_with_text.png'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', __('student.brand.university'))">
    @yield('og_article_meta')

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@nusaputrauniv">
    <meta name="twitter:creator" content="@nusaputrauniv">
    <meta name="twitter:title" content="@yield('og_title', View::getSection('title', __('student.seo.default_title')))">
    <meta name="twitter:description" content="@yield('og_description', View::getSection('meta_description', __('student.seo.default_description')))">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/logo/logo_normal_with_text.png'))">

    @php
        $siteSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollegeOrUniversity',
                    '@id' => url('/') . '#organization',
                    'name' => 'Nusa Putra University',
                    'alternateName' => 'Universitas Nusa Putra',
                    'url' => portal_url('main'),
                    'logo' => [
                        '@type' => 'ImageObject',
                        '@id' => url('/') . '#logo',
                        'url' => asset('assets/logo/logo_normal_with_text.png'),
                        'caption' => 'Nusa Putra University Logo',
                    ],
                    'sameAs' => [
                        'https://www.facebook.com/nusaputrauniversity',
                        'https://www.instagram.com/nusaputrauniversity',
                        'https://www.youtube.com/@nusaputrauniversity',
                        'https://twitter.com/nusaputrauniv',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => __('student.brand.subtitle'),
                    'publisher' => [
                        '@id' => url('/') . '#organization',
                    ],
                    'inLanguage' => app()->getLocale() === 'id' ? 'id-ID' : 'en-US',
                ],
            ],
        ];
    @endphp

    <script type="application/ld+json">
    @json($siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>

    @yield('structured_data')

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-dark-text bg-slate-bg flex flex-col min-h-screen selection:bg-brand-maroon selection:text-white">
    <!-- WCAG Skip to Content -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 focus:z-[100] focus:p-4 focus:bg-white focus:text-brand-maroon focus:outline-none focus:ring-2 focus:ring-brand-maroon font-bold rounded-br-premium shadow-md">
        {{ __('student.nav.skip_to_content') }}
    </a>

    <!-- Page Transition Overlay -->
    <div id="page-loader"
         class="fixed inset-0 z-[100] bg-brand-maroon/90 backdrop-blur-md transition-opacity duration-300 ease-in-out opacity-100 flex items-center justify-center">
        <div class="relative w-24 h-24 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border-4 border-white/20 border-t-brand-gold animate-spin"></div>
            <img src="{{ asset('assets/logo/logo_saja_normal.png') }}" alt="Loading..." class="w-12 h-12 object-contain animate-pulse">
        </div>
    </div>

    @include('partials.header')

    <main id="main-content" class="flex-grow pt-0 transition-all duration-300">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.scroll-to-top')

    @include('partials.floating-badges')

    @stack('scripts')
</body>
</html>
