<!-- Live News Feed: Highlighted News & SCAU Category News -->
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- Search & Media Portal Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-8 border-b border-border-hairline">
            <form action="{{ route('news') }}" method="GET" class="flex items-center gap-2 w-full sm:max-w-md">
                <div class="relative flex-1">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="{{ __('student.news_page.search_placeholder') }}"
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-slate-bg border border-border-hairline rounded-xl text-dark-text placeholder-muted-text focus:bg-white focus:border-brand-maroon focus:ring-2 focus:ring-brand-maroon/20 transition-all">
                    <svg class="w-4 h-4 text-muted-text absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider cursor-pointer">
                    {{ __('student.news_page.search_button') }}
                </button>
                @if($search !== '')
                    <a href="{{ route('news') }}" class="px-3.5 py-2.5 text-xs font-semibold text-muted-text hover:text-brand-maroon transition-colors">
                        {{ __('student.news_page.reset_filter') }}
                    </a>
                @endif
            </form>

            <a href="{{ portal_url('media', 'news') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-maroon-dark transition-colors">
                <span>{{ __('student.news_page.visit_media') }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- 1. Latest News Section -->
        <div class="space-y-8 pb-14 border-b border-border-hairline">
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

                <!-- Lead Latest Story -->
                <article class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                       class="lg:col-span-7 block overflow-hidden rounded-2xl border border-border-hairline aspect-[16/10] bg-slate-100 group">
                        <img src="{{ $lead['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                             alt="{{ $lead['title'] ?? '' }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="lg:col-span-5 space-y-4">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            @if(!empty($lead['category']))
                                <span class="px-2.5 py-0.5 rounded-md bg-brand-maroon text-white font-bold uppercase tracking-wider">
                                    {{ $lead['category'] }}
                                </span>
                            @endif
                            @if(!empty($lead['published_at_formatted']))
                                <span class="text-muted-text font-medium">{{ $lead['published_at_formatted'] }}</span>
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
                            <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                                {{ $lead['excerpt'] }}
                            </p>
                        @endif

                        <div class="pt-2">
                            <a href="{{ $lead['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-maroon-dark transition-colors">
                                <span>{{ __('student.news_page.read_more') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>

                @if(!empty($moreLatest))
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
                        @foreach($moreLatest as $article)
                            <article class="card-editorial p-5 flex flex-col justify-between space-y-3 border-l-4 border-l-brand-gold">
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

        <!-- 2. SCAU Category News Section (Student Creativity and Activity Unit) -->
        <div class="space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.news_page.scau_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.news_page.scau_title') }}
                </h2>
            </div>

            @if($scauNews->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($scauNews as $article)
                        <article class="card-editorial flex flex-col overflow-hidden group">
                            <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $article['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                     alt="{{ $article['title'] ?? '' }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <div class="p-6 flex flex-col justify-between flex-1 space-y-4">
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                        @if(!empty($article['category']))
                                            <span class="px-2 py-0.5 rounded bg-brand-maroon-soft text-brand-maroon font-bold uppercase tracking-wider">
                                                {{ $article['category'] }}
                                            </span>
                                        @endif
                                        @if(!empty($article['published_at_formatted']))
                                            <span class="text-muted-text">{{ $article['published_at_formatted'] }}</span>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">
                                        <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                            {{ $article['title'] ?? '' }}
                                        </a>
                                    </h3>

                                    @if(!empty($article['excerpt']))
                                        <p class="text-sm text-muted-text line-clamp-3 leading-relaxed">
                                            {{ $article['excerpt'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-border-hairline flex items-center justify-between text-xs text-muted-text">
                                    <span>{{ $article['byline'] ?? 'SCAU' }}</span>
                                    <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon hover:underline">
                                        {{ __('student.news_page.read_more') }} &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($scauNews->hasPages())
                    <div class="pt-4">
                        {{ $scauNews->links() }}
                    </div>
                @endif
            @else
                <div class="card-editorial p-8 sm:p-10 flex flex-col md:flex-row items-center gap-8 bg-slate-bg">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Media" class="w-full md:w-80 h-48 object-cover rounded-xl shadow-sm">
                    <div class="space-y-3">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">SCAU &middot; Nusa Putra Media</span>
                        <h3 class="text-2xl font-serif font-bold text-dark-text">{{ __('student.news_page.scau_empty') }}</h3>
                        <p class="text-sm sm:text-base text-muted-text max-w-xl leading-relaxed">{{ __('student.news_page.empty_desc') }}</p>
                        <div class="pt-2">
                            <a href="{{ portal_url('media', 'news') }}" target="_blank" rel="noopener noreferrer" class="btn-premium-primary text-xs font-bold uppercase tracking-wider">
                                <span>{{ __('student.news_page.visit_media') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>
