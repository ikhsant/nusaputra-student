{{-- Campus Life page shell. Params: $seoTitle, $seoDescription, $canonical, $crumb (optional), $schemaName --}}
@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('canonical', $canonical)

@section('structured_data')
    @php
        $crumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('student.nav.home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('student.nav.campus_life'), 'item' => route('campus-life.index')],
        ];
        if (! empty($crumb)) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $crumb, 'item' => $canonical];
        }
        $breadcrumbSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
    @endphp
    <script type="application/ld+json">
    @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>
@endsection
