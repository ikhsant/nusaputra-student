<!-- News Editorial Feed (Latest News + Student Affairs Archive) -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- Filter Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-6 border-b border-border-hairline">
            <form method="GET" action="{{ route('news') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 w-full xl:flex-1">
                <div class="relative flex-1 min-w-[200px] sm:max-w-xs">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="{{ __('student.news_page.search_placeholder') }}"
                           class="w-full pl-9 pr-4 py-2 text-sm bg-slate-bg border border-border-hairline rounded-lg focus:outline-none focus:border-brand-maroon">
                    <svg class="w-4 h-4 text-muted-text absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <x-ormawa-filter
                    :ormawa-groups="$ormawaGroups"
                    :selected-ormawa="$selectedOrmawa"
                    :selected-ormawa-label="$selectedOrmawaLabel"
                />

                <button type="submit" class="px-4 py-2 text-xs font-bold uppercase tracking-wider bg-brand-maroon text-white rounded-lg hover:bg-brand-maroon-dark transition-colors">
                    {{ __('student.news_page.search_button') }}
                </button>

                @if($hasActiveFilter)
                    <a href="{{ route('news') }}" class="px-3 py-2 text-xs font-semibold text-muted-text hover:text-brand-maroon text-center">
                        {{ __('student.news_page.reset_filter') }}
                    </a>
                @endif
            </form>

            <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-maroon-dark transition-colors shrink-0">
                <span>{{ __('student.news_page.visit_media') }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @unless($hasActiveFilter)
        <!-- 1. Latest News Section (Broadsheet Lead + Hairline Trio) -->
        <div class="space-y-10 pb-14 border-b border-border-hairline">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.news_page.latest_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.news_page.latest_title') }}
                </h2>
            </div>

            @if(!empty($latestNews))
                @php
                    $lead = $latestNews[0];
                    $moreLatest = array_slice($latestNews, 1);
                @endphp

                <article class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                       class="lg:col-span-7 block overflow-hidden rounded-xl aspect-[16/10] bg-slate-100 group">
                        <img src="{{ $lead['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                             alt="{{ $lead['title'] ?? '' }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="lg:col-span-5 space-y-4">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            @if(!empty($lead['category']))
                                <span class="font-bold uppercase tracking-wider text-brand-maroon">
                                    {{ $lead['category'] }}
                                </span>
                            @endif
                            @if(!empty($lead['published_at_formatted']))
                                <span class="text-muted-text">&middot; {{ $lead['published_at_formatted'] }}</span>
                            @endif
                            @if(!empty($lead['read_time']))
                                <span class="text-muted-text">&middot; {{ $lead['read_time'] }}</span>
                            @endif
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text leading-snug">
                            <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                {{ $lead['title'] ?? '' }}
                            </a>
                        </h3>

                        @if(!empty($lead['excerpt']))
                            <p class="text-sm sm:text-base text-muted-text leading-relaxed font-light">
                                {{ $lead['excerpt'] }}
                            </p>
                        @endif

                        <div class="pt-2">
                            <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                                <span>{{ __('student.news_page.read_more') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>

                @if(!empty($moreLatest))
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-6 border-t border-border-hairline">
                        @foreach($moreLatest as $article)
                            <article class="pt-4 border-t-2 border-brand-gold/60 flex flex-col justify-between space-y-3">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between text-[11px] text-muted-text">
                                        <span class="font-bold uppercase tracking-wider text-brand-maroon">{{ $article['category'] ?? '' }}</span>
                                        <span>{{ $article['published_at_formatted'] ?? '' }}</span>
                                    </div>
                                    <h3 class="text-base font-serif font-bold text-dark-text leading-snug">
                                        <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                            {{ $article['title'] ?? '' }}
                                        </a>
                                    </h3>
                                </div>
                                <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-brand-maroon hover:underline">
                                    {{ __('student.news_page.read_more') }} &rarr;
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            @else
                <p class="text-sm text-muted-text">{{ __('student.news_page.latest_empty') }}</p>
            @endif
        </div>
        @endunless

        <!-- 2. Student Affairs News Archive (Borderless Editorial Grid + Compact Pagination) -->
        <div class="space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ $selectedOrmawaGroupTitle !== '' ? $selectedOrmawaGroupTitle : __('student.news_page.scau_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ $selectedOrmawaLabel !== '' ? __('student.news_page.ormawa_title', ['name' => $selectedOrmawaLabel]) : __('student.news_page.scau_title') }}
                </h2>
            </div>

            @if($scauNews->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-7 gap-y-10">
                    @foreach($scauNews as $article)
                        <article class="group flex flex-col justify-between space-y-3.5 pb-5 border-b border-border-hairline">
                            <div class="space-y-3">
                                <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="block aspect-[16/10] rounded-xl bg-slate-100 overflow-hidden">
                                    <img src="{{ $article['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                         alt="{{ $article['title'] ?? '' }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>

                                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                    @if(!empty($article['category']))
                                        <span class="font-bold uppercase tracking-wider text-brand-maroon">
                                            {{ $article['category'] }}
                                        </span>
                                    @endif
                                    @if(!empty($article['published_at_formatted']))
                                        <span class="text-muted-text">&middot; {{ $article['published_at_formatted'] }}</span>
                                    @endif
                                </div>

                                <h3 class="text-base font-serif font-bold text-dark-text leading-snug line-clamp-2">
                                    <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="group-hover:text-brand-maroon transition-colors">
                                        {{ $article['title'] ?? '' }}
                                    </a>
                                </h3>

                                @if(!empty($article['excerpt']))
                                    <p class="text-xs sm:text-sm text-muted-text line-clamp-2 leading-relaxed font-light">
                                        {{ $article['excerpt'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between text-xs text-muted-text pt-1">
                                <span class="truncate max-w-[55%]">{{ $article['byline'] ?? 'Nusa Putra Media' }}</span>
                                <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon hover:underline shrink-0">
                                    {{ __('student.news_page.read_more') }} &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($scauNews->hasPages())
                    <div class="pt-2">
                        {{ $scauNews->links() }}
                    </div>
                @endif
            @else
                <div class="py-10 border-t border-b border-border-hairline flex flex-col md:flex-row items-center gap-8">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Media" class="w-full md:w-72 h-44 object-cover rounded-xl">
                    <div class="space-y-3">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.news_page.scau_empty') }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ __('student.news_page.empty_desc') }}</p>
                        <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                            <span>{{ __('student.news_page.visit_media') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>
