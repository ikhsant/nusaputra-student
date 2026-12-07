@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['explore_intro'],
    'canonical' => route('campus-life.sukabumi'),
    'crumb' => $page['title'],
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'sukabumi-wide', 'crumb' => $page['title']])

    {{-- In-page anchors replacing the legacy sub-pages --}}
    <div class="bg-slate-50 border-b border-border-hairline">
        <div class="{{ $wrap }} flex flex-wrap gap-2 py-4">
            @foreach(['overview' => 'sukabumi-overview', 'explore' => 'explore-sukabumi', 'madinah' => 'bumi-serambi-madinah', 'accommodation' => 'accommodation'] as $key => $anchor)
                <a href="#{{ $anchor }}" class="rounded-full border border-brand-maroon/20 bg-white px-4 py-2 text-xs font-bold text-brand-maroon hover:bg-brand-maroon hover:text-white transition-colors">{{ $page['tabs'][$key] }}</a>
            @endforeach
        </div>
    </div>

    <section id="sukabumi-overview" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-10">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-4">
                    <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $page['overview_title'] }}</h2>
                    @foreach($page['overview'] as $p)
                        <p class="text-slate-600 leading-relaxed">{{ $p }}</p>
                    @endforeach
                </div>
                <img src="{{ asset('assets/img/campus-life/sukabumi.webp') }}" alt="Sukabumi" loading="lazy" class="w-full rounded-3xl shadow-lg">
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($page['overview_items'] as $item)
                    <div class="rounded-3xl border border-border-hairline bg-slate-50 p-6 space-y-2">
                        <h3 class="font-serif text-lg font-bold text-brand-maroon">{{ $item['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="rounded-3xl border-l-4 border-brand-gold bg-slate-50 p-6 space-y-2">
                <h3 class="font-serif text-lg font-bold text-slate-900">{{ $page['conclusion_title'] }}</h3>
                <p class="text-slate-600 leading-relaxed">{{ $page['conclusion'] }}</p>
            </div>
        </div>
    </section>

    @foreach([
        ['id' => 'explore-sukabumi', 'title' => $page['explore_title'], 'intro' => $page['explore_intro'], 'groups' => $page['explore_groups'], 'bg' => 'bg-slate-50 border-y border-border-hairline'],
        ['id' => 'bumi-serambi-madinah', 'title' => $page['madinah_title'], 'intro' => $page['madinah_intro'], 'groups' => $page['madinah_groups'], 'bg' => 'bg-white'],
    ] as $block)
        <section id="{{ $block['id'] }}" class="py-16 sm:py-20 {{ $block['bg'] }} scroll-mt-28">
            <div class="{{ $wrap }} space-y-8">
                <div class="max-w-3xl space-y-3">
                    <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900 leading-tight">{{ $block['title'] }}</h2>
                    <p class="text-slate-600 leading-relaxed">{{ $block['intro'] }}</p>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    @foreach($block['groups'] as $group)
                        <details class="group rounded-3xl border border-border-hairline bg-white p-6 open:shadow-md" @if($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 font-serif text-lg font-bold text-brand-maroon">
                                {{ $group['title'] }}
                                <span class="text-brand-gold transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                            </summary>
                            <dl class="mt-4 space-y-4">
                                @foreach($group['items'] as $item)
                                    <div>
                                        <dt class="font-bold text-slate-900">{{ $item['title'] }}</dt>
                                        <dd class="text-sm text-slate-600 leading-relaxed">{{ $item['text'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    <section id="accommodation" class="py-16 sm:py-20 bg-brand-maroon text-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-8">
            <div class="max-w-3xl space-y-3">
                <h2 class="text-2xl sm:text-4xl font-serif font-black">{{ $page['accommodation_title'] }}</h2>
                <p class="text-white/85 leading-relaxed">{{ $page['accommodation_intro'] }}</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($page['accommodation_items'] as $item)
                    <div class="rounded-3xl bg-white/10 border border-white/15 p-6 space-y-2">
                        <h3 class="font-serif text-lg font-bold text-brand-gold">{{ $item['title'] }}</h3>
                        <p class="text-sm text-white/85 leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <p class="max-w-4xl text-sm text-white/80 leading-relaxed">{{ $page['accommodation_closing'] }}</p>
        </div>
    </section>
@endsection
