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

    {{-- Genusian Stories: live from media.nusaputra.ac.id (category genusian-stories), 6 per page --}}
    <section id="articles" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-2xl sm:text-4xl font-serif font-black text-slate-900">{{ $page['articles_title'] }}</h2>
                <a href="{{ $mediaCategoryUrl }}" target="_blank" rel="noopener" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">{{ $ui['all_on_media'] }} ↗</a>
            </div>

            @if($stories->isNotEmpty())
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
                <div class="rounded-3xl border border-dashed border-border-hairline bg-slate-50 p-10 text-center space-y-4" data-source="empty">
                    <p class="text-slate-600">{{ $ui['stories_empty'] }}</p>
                    <a href="{{ $mediaCategoryUrl }}" target="_blank" rel="noopener" class="inline-block rounded-full bg-brand-maroon px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-brand-maroon/90">{{ $ui['all_on_media'] }} ↗</a>
                </div>
            @endif
        </div>
    </section>
@endsection
