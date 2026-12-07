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

    @php($anchors = ['overview' => 'sukabumi-overview', 'explore' => 'explore-sukabumi', 'madinah' => 'bumi-serambi-madinah', 'accommodation' => 'accommodation'])

    {{-- In-page anchors: numbered underline tabs --}}
    <nav class="bg-stone-50 border-b border-border-hairline" aria-label="{{ $page['title'] }}">
        <div class="{{ $wrap }} flex gap-8 overflow-x-auto whitespace-nowrap text-[11px] font-bold uppercase tracking-[0.2em]">
            @foreach($anchors as $key => $anchor)
                <a href="#{{ $anchor }}" class="-mb-px py-4 border-b-2 border-transparent text-slate-500 hover:text-brand-maroon hover:border-brand-gold transition-colors">
                    <span class="font-serif text-sm tracking-normal text-brand-gold mr-2">0{{ $loop->iteration }}</span>{{ $page['tabs'][$key] }}
                </a>
            @endforeach
        </div>
    </nav>

    {{-- 01 · Overview --}}
    <section id="sukabumi-overview" class="py-20 sm:py-28 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-16">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                <div class="lg:col-span-6 space-y-6">
                    @include('pages.campus-life.partials.kicker', ['no' => '01', 'label' => $page['tabs']['overview']])
                    <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['overview_title'] }}</h2>
                    <div class="space-y-5 text-[17px] text-slate-600 leading-relaxed">
                        @foreach($page['overview'] as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                </div>
                <figure class="lg:col-span-6">
                    <img src="{{ asset('assets/img/campus-life/sukabumi.webp') }}" alt="Sukabumi" loading="lazy" class="w-full aspect-[4/3] object-cover">
                </figure>
            </div>

            <dl class="grid sm:grid-cols-2 lg:grid-cols-4 border-t border-slate-900">
                @foreach($page['overview_items'] as $item)
                    <div class="py-8 sm:pr-8 lg:px-8 lg:first:pl-0 lg:last:pr-0 border-b lg:border-b-0 border-border-hairline lg:border-l lg:first:border-l-0 space-y-3">
                        <dt class="font-serif text-xl font-bold text-brand-maroon">{{ $item['title'] }}</dt>
                        <dd class="text-slate-600 leading-relaxed">{{ $item['text'] }}</dd>
                    </div>
                @endforeach
            </dl>

            <blockquote class="max-w-4xl border-l-2 border-brand-gold pl-8 space-y-3">
                <p class="font-serif text-2xl font-bold text-slate-900">{{ $page['conclusion_title'] }}</p>
                <p class="text-lg text-slate-600 leading-relaxed">{{ $page['conclusion'] }}</p>
            </blockquote>
        </div>
    </section>

    {{-- 02 · Explore · 03 · Bumi Serambi Madinah: ruled accordions --}}
    @foreach([
        ['id' => 'explore-sukabumi', 'no' => '02', 'tab' => $page['tabs']['explore'], 'title' => $page['explore_title'], 'intro' => $page['explore_intro'], 'groups' => $page['explore_groups'], 'bg' => 'bg-stone-50 border-y border-border-hairline'],
        ['id' => 'bumi-serambi-madinah', 'no' => '03', 'tab' => $page['tabs']['madinah'], 'title' => $page['madinah_title'], 'intro' => $page['madinah_intro'], 'groups' => $page['madinah_groups'], 'bg' => 'bg-white'],
    ] as $block)
        <section id="{{ $block['id'] }}" class="py-20 sm:py-28 {{ $block['bg'] }} scroll-mt-28">
            <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20">
                <div class="lg:col-span-4 space-y-6">
                    @include('pages.campus-life.partials.kicker', ['no' => $block['no'], 'label' => $block['tab']])
                    <h2 class="text-3xl sm:text-4xl font-serif font-black text-slate-900 leading-[1.1]">{{ $block['title'] }}</h2>
                    <p class="text-slate-600 leading-relaxed">{{ $block['intro'] }}</p>
                </div>
                <div class="lg:col-span-8 border-t border-slate-900">
                    @foreach($block['groups'] as $group)
                        <details class="group border-b border-border-hairline" @if($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-6 font-serif text-xl sm:text-2xl font-bold text-slate-900 hover:text-brand-maroon transition-colors">
                                {{ $group['title'] }}
                                <span class="text-2xl font-light text-brand-gold transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                            </summary>
                            <dl class="grid sm:grid-cols-2 gap-x-10 gap-y-6 pb-8">
                                @foreach($group['items'] as $item)
                                    <div class="space-y-1.5">
                                        <dt class="text-sm font-bold uppercase tracking-[0.12em] text-brand-maroon">{{ $item['title'] }}</dt>
                                        <dd class="text-slate-600 leading-relaxed">{{ $item['text'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- 04 · Accommodation: ruled columns on maroon --}}
    <section id="accommodation" class="bg-brand-maroon text-white scroll-mt-28">
        <div class="{{ $wrap }} py-20 sm:py-28 space-y-14">
            <div class="grid lg:grid-cols-12 gap-8">
                <div class="lg:col-span-5 space-y-6">
                    @include('pages.campus-life.partials.kicker', ['no' => '04', 'label' => $page['tabs']['accommodation'], 'dark' => true])
                    <h2 class="text-3xl sm:text-5xl font-serif font-black leading-[1.1]">{{ $page['accommodation_title'] }}</h2>
                </div>
                <p class="lg:col-span-6 lg:col-start-7 self-end text-lg text-white/80 leading-relaxed">{{ $page['accommodation_intro'] }}</p>
            </div>
            <div class="grid md:grid-cols-3 border-t border-white/25 md:divide-x divide-white/20">
                @foreach($page['accommodation_items'] as $item)
                    <div class="py-10 md:px-10 md:first:pl-0 md:last:pr-0 space-y-4 border-b md:border-b-0 border-white/20">
                        <h3 class="font-serif text-2xl font-bold text-brand-gold">{{ $item['title'] }}</h3>
                        <p class="text-white/80 leading-relaxed">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <p class="max-w-4xl border-l-2 border-brand-gold pl-6 text-white/80 leading-relaxed">{{ $page['accommodation_closing'] }}</p>
        </div>
    </section>
@endsection
