@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['intro'],
    'canonical' => route('campus-life.study'),
    'crumb' => $page['title'],
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'card-build-your-future', 'crumb' => $page['title']])

    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="space-y-5">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $page['intro_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['intro'] }}</p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($page['highlights'] as $h)
                        <div class="rounded-2xl bg-slate-50 border border-border-hairline p-5 space-y-2">
                            <h3 class="font-serif text-lg font-bold text-brand-maroon">{{ $h['title'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $h['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <img src="{{ asset('assets/img/campus-life/study-society.webp') }}" alt="{{ $page['intro_title'] }}" loading="lazy" class="w-full rounded-3xl shadow-lg">
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-slate-50 border-y border-border-hairline">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <img src="{{ asset('assets/img/campus-life/study-reputation.webp') }}" alt="{{ $page['reputation_title'] }}" loading="lazy" class="w-full rounded-3xl shadow-lg order-last lg:order-first">
            <div class="space-y-5">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['reputation_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['reputation'] }}</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} space-y-10">
            <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 text-center">{{ $page['quality_title'] }}</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($page['quality'] as $q)
                    <div class="rounded-3xl border border-border-hairline p-6 space-y-3 border-t-4 border-t-brand-gold">
                        <h3 class="font-serif text-xl font-bold text-slate-900">{{ $q['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $q['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-brand-maroon text-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black">{{ $page['lecturers_title'] }}</h2>
                <p class="text-white/85 leading-relaxed">{{ $page['lecturers'] }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                @foreach($page['stats'] as $stat)
                    <div class="rounded-3xl bg-white/10 border border-white/15 p-5 text-center">
                        <div class="text-2xl sm:text-4xl font-serif font-black text-brand-gold">{{ $stat['value'] }}</div>
                        <div class="mt-1 text-xs font-semibold text-white/80">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="space-y-5">
                <h2 class="text-2xl sm:text-3xl font-serif font-black text-slate-900">{{ $page['international_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['international'] }}</p>
                <h3 class="text-xl font-serif font-bold text-brand-maroon pt-2">{{ $page['class_title'] }}</h3>
                <p class="text-slate-600 leading-relaxed">{{ $page['class'] }}</p>
                <a href="{{ portal_url('admission') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-brand-maroon px-6 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-brand-maroon/90 transition-colors">
                    {{ $ui['apply'] }} <span aria-hidden="true">→</span>
                </a>
            </div>
            <img src="{{ asset('assets/img/campus-life/study-international.webp') }}" alt="{{ $page['class_title'] }}" loading="lazy" class="w-full rounded-3xl shadow-lg">
        </div>
    </section>
@endsection
