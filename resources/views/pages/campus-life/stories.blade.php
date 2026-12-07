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
    <section id="articles" class="py-20 sm:py-28 bg-white scroll-mt-28">
        <div class="{{ $wrap }} space-y-12">
            <div class="flex flex-wrap items-end justify-between gap-6 border-b border-slate-900 pb-8">
                <div class="space-y-5">
                    @include('pages.campus-life.partials.kicker', ['no' => '01', 'label' => 'Genusian Stories'])
                    <h2 class="text-3xl sm:text-5xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['articles_title'] }}</h2>
                </div>
                <a href="{{ $mediaCategoryUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 border-b-2 border-brand-maroon pb-1 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon hover:text-slate-900 hover:border-slate-900 transition-colors">{{ $ui['all_on_media'] }} <span aria-hidden="true">↗</span></a>
            </div>

            @if($stories->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-14" data-source="media-api">
                    @foreach($stories as $item)
                        <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener" class="group flex flex-col">
                            <div class="overflow-hidden bg-slate-200">
                                @if(! empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                                @else
                                    <div class="aspect-[4/3] w-full bg-brand-maroon/10"></div>
                                @endif
                            </div>
                            <div class="mt-6 pt-5 border-t-2 border-slate-900 group-hover:border-brand-maroon transition-colors flex flex-1 flex-col gap-3">
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">
                                    {{ $item['category'] ?? 'Genusian Stories' }}
                                    @if(! empty($item['published_at_formatted']))
                                        <span class="mx-2 text-slate-300">/</span><time datetime="{{ $item['published_at'] ?? '' }}" class="text-slate-500">{{ $item['published_at_formatted'] }}</time>
                                    @endif
                                </p>
                                <h3 class="font-serif text-xl font-bold text-slate-900 leading-snug group-hover:text-brand-maroon transition-colors">{{ $item['title'] ?? '' }}</h3>
                                @if(! empty($item['excerpt']))
                                    <p class="text-slate-600 leading-relaxed line-clamp-3">{{ $item['excerpt'] }}</p>
                                @endif
                                <span class="mt-auto pt-2 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">{{ $ui['read_more'] }} <span aria-hidden="true">↗</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if($stories->hasPages())
                    {{ $stories->links() }}
                @endif
            @else
                <div class="py-12 text-center space-y-6" data-source="empty">
                    <p class="font-serif text-xl text-slate-600">{{ $ui['stories_empty'] }}</p>
                    <a href="{{ $mediaCategoryUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-brand-maroon px-7 py-3 text-xs font-bold uppercase tracking-[0.2em] text-white hover:bg-brand-maroon-dark transition-colors">{{ $ui['all_on_media'] }} ↗</a>
                </div>
            @endif
        </div>
    </section>
@endsection
