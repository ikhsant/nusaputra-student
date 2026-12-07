@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['subtitle'],
    'canonical' => route('campus-life.index'),
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'hero-students'])

    {{-- 01 · Global experience --}}
    <section class="py-20 sm:py-28 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20 items-center">
            <div class="lg:col-span-6 space-y-7">
                @include('pages.campus-life.partials.kicker', ['no' => '01', 'label' => $ui['eyebrow']])
                <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['global_title'] }}</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-xl">{{ $page['global_text'] }}</p>
                <blockquote class="border-l-2 border-brand-gold pl-6 font-serif text-xl sm:text-2xl italic text-brand-maroon leading-snug max-w-xl">
                    {{ $page['diversity_title'] }}
                </blockquote>
                <a href="{{ route('about') }}" class="group inline-flex items-center gap-3 border-b-2 border-brand-maroon pb-1 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon hover:text-slate-900 hover:border-slate-900 transition-colors">
                    {{ $page['profile_cta'] }}
                    <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
                </a>
            </div>
            <figure class="lg:col-span-6">
                <img src="{{ asset('assets/img/campus-life/diversity.webp') }}" alt="{{ $page['diversity_title'] }}" loading="lazy" class="w-full max-w-xl mx-auto">
            </figure>
        </div>
    </section>

    {{-- 02 · Welcome Genusian --}}
    <section class="border-t border-border-hairline bg-stone-50">
        <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20 py-20 sm:py-28 items-start">
            <figure class="lg:col-span-5 lg:sticky lg:top-32">
                <img src="{{ asset('assets/img/campus-life/campus-aerial.webp') }}" alt="Universitas Nusa Putra" loading="lazy" class="w-full aspect-[4/5] object-cover">
                <figcaption class="mt-3 text-[11px] uppercase tracking-[0.2em] text-slate-500">Universitas Nusa Putra — Sukabumi</figcaption>
            </figure>
            <div class="lg:col-span-7 space-y-7">
                @include('pages.campus-life.partials.kicker', ['no' => '02', 'label' => $page['welcome_eyebrow']])
                <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['welcome_title'] }}</h2>
                <div class="space-y-5 text-slate-600 leading-relaxed text-[17px]">
                    @foreach($page['welcome_paras'] as $p)
                        <p @class(['first-letter:float-left first-letter:mr-3 first-letter:font-serif first-letter:text-6xl first-letter:font-black first-letter:leading-[0.85] first-letter:text-brand-maroon' => $loop->first])>{{ $p }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 03 · Feel at home: editorial columns (no cards) --}}
    <section class="py-20 sm:py-28 bg-white">
        <div class="{{ $wrap }} space-y-14">
            <div class="space-y-6 max-w-4xl">
                @include('pages.campus-life.partials.kicker', ['no' => '03', 'label' => 'Genusian'])
                <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['home_title'] }}</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-x-10 gap-y-14">
                @foreach($page['home_cards'] as $card)
                    @php($href = match ($card['link']) {
                        'scau' => route('units.scau'),
                        'admission' => 'https://admission.nusaputra.ac.id',
                        default => route('about'),
                    })
                    <a href="{{ $href }}" @if($card['link'] === 'admission') target="_blank" rel="noopener" @endif class="group flex flex-col">
                        <div class="overflow-hidden">
                            <img src="{{ asset('assets/img/campus-life/'.$card['image'].'.webp') }}" alt="{{ $card['title'] }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                        </div>
                        <div class="mt-6 pt-5 border-t-2 border-slate-900 group-hover:border-brand-maroon transition-colors flex flex-1 flex-col gap-3">
                            <h3 class="font-serif text-2xl font-bold text-slate-900 group-hover:text-brand-maroon transition-colors">{{ $card['title'] }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $card['text'] }}</p>
                            <span class="mt-auto pt-2 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                                {{ $ui['read_more'] }} <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 04 · Nusa Putra Trilogy: ruled columns --}}
    <section class="bg-brand-maroon text-white">
        <div class="{{ $wrap }} py-20 sm:py-28 space-y-14">
            <div class="grid lg:grid-cols-12 gap-8">
                <div class="lg:col-span-5 space-y-6">
                    @include('pages.campus-life.partials.kicker', ['no' => '04', 'label' => $ui['values_kicker'], 'dark' => true])
                    <h2 class="text-3xl sm:text-5xl font-serif font-black leading-[1.1]">{{ $page['trilogy_title'] }}</h2>
                </div>
                <p class="lg:col-span-6 lg:col-start-7 self-end text-lg text-white/80 leading-relaxed">{{ $page['trilogy_intro'] }}</p>
            </div>
            <div class="grid md:grid-cols-3 border-t border-white/25 md:divide-x divide-white/20">
                @foreach($page['trilogy'] as $item)
                    <div class="py-10 md:px-10 md:first:pl-0 md:last:pr-0 space-y-4 border-b md:border-b-0 border-white/20">
                        <span class="block font-serif text-5xl font-black text-brand-gold">{{ ['I', 'II', 'III'][$loop->index] ?? $loop->iteration }}</span>
                        <h3 class="font-serif text-2xl font-bold">{{ $item['title'] }}</h3>
                        <p class="text-white/80 leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 05 · Genusian community + figures band --}}
    <section class="py-20 sm:py-28 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20">
            <div class="lg:col-span-5 space-y-6">
                @include('pages.campus-life.partials.kicker', ['no' => '05', 'label' => $page['community_eyebrow']])
                <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['community_title'] }}</h2>
            </div>
            <div class="lg:col-span-7 space-y-10">
                <p class="text-lg text-slate-600 leading-relaxed">{{ $page['community_text'] }}</p>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500">{{ $page['community_stats_intro'] }}</p>
                    <dl class="mt-6 grid grid-cols-3 border-y border-slate-900 divide-x divide-border-hairline">
                        @foreach($page['stats'] as $stat)
                            <div class="flex flex-col py-8 px-4 sm:px-8 first:pl-0">
                                <dt class="order-2 mt-3 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">{{ $stat['label'] }}</dt>
                                <dd class="order-1 font-serif text-4xl sm:text-6xl font-black text-brand-maroon leading-none">{{ $stat['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- 06 · Campus Life news: live from media.nusaputra.ac.id (category campus-life), 6 per page --}}
    <section id="campus-news" class="border-t border-border-hairline bg-stone-50 scroll-mt-28">
        <div class="{{ $wrap }} py-20 sm:py-28 space-y-12">
            <div class="flex flex-wrap items-end justify-between gap-6 border-b border-slate-900 pb-8">
                <div class="space-y-5 max-w-3xl">
                    @include('pages.campus-life.partials.kicker', ['no' => '06', 'label' => $ui['news_kicker']])
                    <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $ui['news_title'] }}</h2>
                    <p class="text-slate-600 leading-relaxed">{{ $ui['news_intro'] }}</p>
                </div>
                <a href="{{ $newsCategoryUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 border-b-2 border-brand-maroon pb-1 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon hover:text-slate-900 hover:border-slate-900 transition-colors">
                    {{ $ui['all_on_media'] }} <span aria-hidden="true">↗</span>
                </a>
            </div>

            @if($news->isNotEmpty())
                @php($items = collect($news->items())->values())
                @php($lead = $items->first())
                <div data-source="media-api" class="space-y-14">
                    {{-- lead story --}}
                    <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener" class="group grid lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                        <div class="lg:col-span-7 overflow-hidden bg-slate-200">
                            @if(! empty($lead['image']))
                                <img src="{{ $lead['image'] }}" alt="{{ $lead['title'] ?? '' }}" loading="lazy" class="aspect-[16/9] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                            @else
                                <div class="aspect-[16/9] w-full bg-brand-maroon/10"></div>
                            @endif
                        </div>
                        <div class="lg:col-span-5 space-y-5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">
                                {{ $lead['category'] ?? 'Campus Life' }}
                                @if(! empty($lead['published_at_formatted']))
                                    <span class="mx-2 text-slate-300">/</span><time datetime="{{ $lead['published_at'] ?? '' }}" class="text-slate-500">{{ $lead['published_at_formatted'] }}</time>
                                @endif
                            </p>
                            <h3 class="font-serif text-2xl sm:text-4xl font-bold text-slate-900 leading-tight group-hover:text-brand-maroon transition-colors">{{ $lead['title'] ?? '' }}</h3>
                            @if(! empty($lead['excerpt']))
                                <p class="text-slate-600 leading-relaxed line-clamp-4">{{ $lead['excerpt'] }}</p>
                            @endif
                            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">{{ $ui['read_more'] }} <span aria-hidden="true">↗</span></span>
                        </div>
                    </a>

                    {{-- the rest of the page: ruled editorial grid --}}
                    @if($items->count() > 1)
                        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-x-8 gap-y-12 border-t border-border-hairline pt-12">
                            @foreach($items->slice(1) as $item)
                                <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener" class="group block space-y-4">
                                    <div class="overflow-hidden bg-slate-200">
                                        @if(! empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.04]">
                                        @else
                                            <div class="aspect-[4/3] w-full bg-brand-maroon/10"></div>
                                        @endif
                                    </div>
                                    @if(! empty($item['published_at_formatted']))
                                        <time datetime="{{ $item['published_at'] ?? '' }}" class="block text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">{{ $item['published_at_formatted'] }}</time>
                                    @endif
                                    <h3 class="font-serif text-lg font-bold text-slate-900 leading-snug line-clamp-3 group-hover:text-brand-maroon transition-colors">{{ $item['title'] ?? '' }}</h3>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if($news->hasPages())
                    {{ $news->links() }}
                @endif
            @else
                <div data-source="empty" class="py-12 text-center space-y-6">
                    <p class="font-serif text-xl text-slate-600">{{ $ui['news_empty'] }}</p>
                    <a href="{{ $newsCategoryUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-brand-maroon px-7 py-3 text-xs font-bold uppercase tracking-[0.2em] text-white hover:bg-brand-maroon-dark transition-colors">{{ $ui['all_on_media'] }} ↗</a>
                </div>
            @endif
        </div>
    </section>
@endsection
