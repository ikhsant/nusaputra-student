@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['intro'],
    'canonical' => route('campus-life.explore'),
    'crumb' => $page['title'],
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'card-npu-for-you', 'crumb' => $page['title']])

    <section class="py-16 sm:py-20 bg-white">
        <div class="{{ $wrap }} space-y-10">
            <div class="max-w-3xl space-y-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $page['intro_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['intro'] }}</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($page['pillars'] as $p)
                    @php($href = $p['link'] === 'events' ? route('events') : portal_url($p['link'] === 'academic' ? 'main' : $p['link']))
                    @php($external = $p['link'] !== 'events')
                    <a href="{{ $href }}" @if($external) target="_blank" rel="noopener" @endif class="group rounded-3xl border border-border-hairline bg-slate-50 p-6 space-y-2 hover:border-brand-maroon hover:bg-white transition-colors">
                        <h3 class="font-serif text-lg font-bold text-slate-900 group-hover:text-brand-maroon">{{ $p['title'] }} <span aria-hidden="true">→</span></h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $p['text'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-brand-maroon text-white">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10 items-start">
            <div class="space-y-5">
                <h2 class="text-2xl sm:text-3xl font-serif font-black">{{ $page['generation_title'] }}</h2>
                <p class="text-white/85 leading-relaxed">{{ $page['generation'] }}</p>
                <blockquote class="border-l-4 border-brand-gold pl-5 font-serif text-lg italic text-white/90 leading-relaxed">“{{ $page['quote'] }}”</blockquote>
            </div>
            <div class="space-y-5">
                <div class="rounded-3xl bg-white/10 border border-white/15 p-6 space-y-2">
                    <h3 class="font-serif text-xl font-bold text-brand-gold">{{ $page['vision_title'] }}</h3>
                    <p class="text-sm text-white/90 leading-relaxed">{{ $page['vision'] }}</p>
                </div>
                <div class="rounded-3xl bg-white/10 border border-white/15 p-6 space-y-3">
                    <h3 class="font-serif text-xl font-bold text-brand-gold">{{ $page['mission_title'] }}</h3>
                    <ol class="list-decimal pl-5 space-y-2 text-sm text-white/90 leading-relaxed">
                        @foreach($page['mission'] as $m)
                            <li>{{ $m }}</li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-10">
            <div class="text-center space-y-2">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['history_title'] }}</h2>
                <p class="text-slate-500">{{ $page['history_intro'] }}</p>
            </div>
            <ol class="relative max-w-3xl mx-auto border-l-2 border-brand-gold/40 space-y-8 pl-8">
                @foreach($page['history'] as $h)
                    <li class="relative">
                        <span class="absolute -left-[41px] top-1 h-4 w-4 rounded-full bg-brand-maroon ring-4 ring-white"></span>
                        <time class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $h['date'] }}</time>
                        <h3 class="font-serif text-lg font-bold text-slate-900">{{ $h['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $h['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endsection
