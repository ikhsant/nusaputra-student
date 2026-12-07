@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['subtitle'],
    'canonical' => route('campus-life.index'),
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'hero-students'])

    {{-- Global experience + diversity --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="space-y-5">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $page['global_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['global_text'] }}</p>
                <div class="rounded-2xl border-l-4 border-brand-gold bg-slate-50 p-5">
                    <p class="font-serif text-lg font-bold text-brand-maroon leading-snug">{{ $page['diversity_title'] }}</p>
                </div>
                <a href="{{ route('campus-life.explore') }}" class="inline-flex items-center gap-2 rounded-full bg-brand-maroon px-6 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-brand-maroon/90 transition-colors">
                    {{ $page['profile_cta'] }} <span aria-hidden="true">→</span>
                </a>
            </div>
            <img src="{{ asset('assets/img/campus-life/diversity.webp') }}" alt="{{ $page['diversity_title'] }}" loading="lazy" class="w-full max-w-xl mx-auto rounded-3xl">
        </div>
    </section>

    {{-- Welcome Genusian --}}
    <section class="py-16 sm:py-20 bg-slate-50 border-y border-border-hairline">
        <div class="{{ $wrap }} grid lg:grid-cols-5 gap-10 items-center">
            <img src="{{ asset('assets/img/campus-life/campus-aerial.webp') }}" alt="Nusa Putra University" loading="lazy" class="lg:col-span-2 w-full rounded-3xl shadow-lg object-cover">
            <div class="lg:col-span-3 space-y-4">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['welcome_eyebrow'] }}</span>
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $page['welcome_title'] }}</h2>
                @foreach($page['welcome_paras'] as $p)
                    <p class="text-slate-600 leading-relaxed">{{ $p }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Feel at home cards --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} space-y-10">
            <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 text-center">{{ $page['home_title'] }}</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($page['home_cards'] as $card)
                    @php($href = match ($card['link']) {
                        'scau' => route('units.scau'),
                        'study-at-npu' => route('campus-life.study'),
                        default => route('campus-life.explore'),
                    })
                    <a href="{{ $href }}" class="group overflow-hidden rounded-3xl border border-border-hairline bg-white shadow-sm hover:shadow-xl transition-shadow">
                        <img src="{{ asset('assets/img/campus-life/'.$card['image'].'.webp') }}" alt="{{ $card['title'] }}" loading="lazy" class="h-56 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="p-6 space-y-2">
                            <h3 class="font-serif text-xl font-bold text-slate-900 group-hover:text-brand-maroon transition-colors">{{ $card['title'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $card['text'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Nusa Putra Trilogy --}}
    <section class="py-16 sm:py-20 bg-brand-maroon text-white">
        <div class="{{ $wrap }} space-y-10">
            <div class="max-w-3xl space-y-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black">{{ $page['trilogy_title'] }}</h2>
                <p class="text-white/80 leading-relaxed">{{ $page['trilogy_intro'] }}</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($page['trilogy'] as $item)
                    <div class="rounded-3xl bg-white/10 border border-white/15 p-6 space-y-3">
                        <h3 class="font-serif text-xl font-bold text-brand-gold">{{ $item['title'] }}</h3>
                        <p class="text-sm text-white/85 leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Genusian community + stats --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-4">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['community_eyebrow'] }}</span>
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['community_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['community_text'] }}</p>
                <p class="font-semibold text-slate-800">{{ $page['community_stats_intro'] }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                @foreach($page['stats'] as $stat)
                    <div class="rounded-3xl bg-slate-50 border border-border-hairline p-5 text-center">
                        <div class="text-2xl sm:text-4xl font-serif font-black text-brand-maroon">{{ $stat['value'] }}</div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials teaser --}}
    @php($stories = config('campus_life.'.app()->getLocale().'.stories'))
    <section class="py-16 sm:py-20 bg-slate-50 border-t border-border-hairline">
        <div class="{{ $wrap }} space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['testimonials_title'] }}</h2>
                <a href="{{ route('campus-life.stories') }}" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">{{ $ui['explore_more'] }} →</a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($stories['testimonials'] as $t)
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
@endsection
