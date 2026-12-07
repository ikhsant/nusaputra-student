@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['subtitle'],
    'canonical' => route('campus-life.stories'),
    'crumb' => $page['title'],
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'card-do-what-you-love', 'crumb' => $page['title']])

    {{-- Articles: live from media.nusaputra.ac.id (category Genusian Stories), archive fallback --}}
    <section id="articles" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['articles_title'] }}</h2>
                <a href="{{ $mediaCategoryUrl }}" target="_blank" rel="noopener" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">{{ $ui['all_on_media'] }} ↗</a>
            </div>

            @if($usingApi)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" data-source="media-api">
                    @foreach($stories as $item)
                        <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener" class="group overflow-hidden rounded-3xl border border-border-hairline bg-white shadow-sm hover:shadow-xl transition-shadow">
                            @if(! empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" loading="lazy" class="h-52 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="h-52 w-full bg-brand-maroon/10"></div>
                            @endif
                            <div class="p-6 space-y-2">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-brand-gold">
                                    <span>{{ $item['category'] ?? 'Genusian Stories' }}</span>
                                    @if(! empty($item['published_at_formatted']))
                                        <span aria-hidden="true">•</span><time datetime="{{ $item['published_at'] ?? '' }}">{{ $item['published_at_formatted'] }}</time>
                                    @endif
                                </div>
                                <h3 class="font-serif text-lg font-bold text-slate-900 leading-snug group-hover:text-brand-maroon transition-colors">{{ $item['title'] ?? '' }}</h3>
                                @if(! empty($item['excerpt']))
                                    <p class="text-sm text-slate-600 line-clamp-3">{{ $item['excerpt'] }}</p>
                                @endif
                                <span class="inline-block pt-1 text-xs font-bold uppercase tracking-wider text-brand-maroon">{{ $ui['read_more'] }} ↗</span>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if($stories->hasPages())
                    <div class="pt-4">{{ $stories->links() }}</div>
                @endif
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" data-source="archive">
                    @foreach($articles as $a)
                        <a href="{{ route('campus-life.story', ['slug' => $a['slug']]) }}" class="group overflow-hidden rounded-3xl border border-border-hairline bg-white shadow-sm hover:shadow-xl transition-shadow">
                            <img src="{{ asset('assets/img/campus-life/'.$a['image'].'.webp') }}" alt="{{ $a['title'] }}" loading="lazy" class="h-52 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="p-6 space-y-2">
                                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-brand-gold">
                                    <span>{{ $a['category'] }}</span><span aria-hidden="true">•</span>
                                    <time datetime="{{ $a['date'] }}">{{ \Illuminate\Support\Carbon::parse($a['date'])->translatedFormat('d M Y') }}</time>
                                </div>
                                <h3 class="font-serif text-lg font-bold text-slate-900 leading-snug group-hover:text-brand-maroon transition-colors">{{ $a['title'] }}</h3>
                                <p class="text-sm text-slate-600 line-clamp-3">{{ $a['body'][0] ?? '' }}</p>
                                <span class="inline-block pt-1 text-xs font-bold uppercase tracking-wider text-brand-maroon">{{ $ui['read_more'] }} →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Testimonials --}}
    <section id="testimonials" class="py-16 sm:py-20 bg-slate-50 border-y border-border-hairline scroll-mt-28">
        <div class="{{ $wrap }} space-y-8">
            <div class="max-w-3xl space-y-3">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['testimonials_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['testimonials_intro'] }}</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($page['testimonials'] as $t)
                    <figure class="rounded-3xl bg-white border border-border-hairline p-6 space-y-4">
                        <blockquote class="text-sm text-slate-600 leading-relaxed italic">“{{ $t['text'] }}”</blockquote>
                        <figcaption class="flex items-center gap-3">
                            <img src="{{ asset('assets/img/campus-life/'.$t['image'].'.webp') }}" alt="{{ $t['name'] }}" loading="lazy" class="h-11 w-11 rounded-full object-cover">
                            <span class="font-bold text-slate-900">{{ $t['name'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- International student stories --}}
    <section id="international" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-8">
            <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['international_title'] }}</h2>
            @foreach($page['international'] as $s)
                <figure class="grid md:grid-cols-3 gap-8 items-center rounded-3xl bg-brand-maroon text-white overflow-hidden">
                    <img src="{{ asset('assets/img/campus-life/'.$s['image'].'.webp') }}" alt="{{ $s['name'] }}" loading="lazy" class="h-full w-full object-cover md:max-h-80">
                    <div class="md:col-span-2 p-6 md:p-8 space-y-4">
                        <blockquote class="font-serif text-xl italic leading-relaxed">“{{ $s['text'] }}”</blockquote>
                        <figcaption class="font-bold text-brand-gold">{{ $s['name'] }}</figcaption>
                    </div>
                </figure>
            @endforeach
        </div>
    </section>
@endsection
