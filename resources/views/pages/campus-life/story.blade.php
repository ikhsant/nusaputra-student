@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $article['title'].' | '.$section['title'],
    'seoDescription' => \Illuminate\Support\Str::limit($article['body'][0] ?? $article['title'], 155),
    'canonical' => route('campus-life.story', ['slug' => $article['slug']]),
    'crumb' => $section['title'],
])

@section('og_type', 'article')
@section('og_image', asset('assets/img/campus-life/'.$article['image'].'.webp'))

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $article['title'], 'subtitle' => null, 'image' => $article['image'], 'crumb' => $section['title']])

    <article class="py-14 sm:py-16 bg-white">
        <div class="{{ $wrap }} grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2 space-y-6">
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-gold">
                    <span>{{ $article['category'] }}</span><span aria-hidden="true">•</span>
                    <time datetime="{{ $article['date'] }}">{{ \Illuminate\Support\Carbon::parse($article['date'])->translatedFormat('d F Y') }}</time>
                </div>
                <img src="{{ asset('assets/img/campus-life/'.$article['image'].'.webp') }}" alt="{{ $article['title'] }}" class="w-full rounded-3xl shadow-md">
                <div class="space-y-5 text-slate-700 leading-relaxed text-[17px]">
                    @foreach($article['body'] as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
                <a href="{{ route('campus-life.stories') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">← {{ $ui['back_to_stories'] }}</a>
            </div>

            <aside class="space-y-4">
                <h2 class="font-serif text-xl font-bold text-slate-900">{{ $section['articles_title'] }}</h2>
                @foreach($others as $o)
                    <a href="{{ route('campus-life.story', ['slug' => $o['slug']]) }}" class="group flex gap-4 rounded-2xl border border-border-hairline p-3 hover:border-brand-maroon transition-colors">
                        <img src="{{ asset('assets/img/campus-life/'.$o['image'].'.webp') }}" alt="" loading="lazy" class="h-20 w-24 flex-none rounded-xl object-cover">
                        <span class="text-sm font-bold text-slate-800 leading-snug group-hover:text-brand-maroon">{{ $o['title'] }}</span>
                    </a>
                @endforeach
            </aside>
        </div>
    </article>
@endsection
