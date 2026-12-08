<!-- Announcements Editorial Feed (Borderless Broadsheet Layout) -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">

        <!-- Filter Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-6 border-b border-border-hairline">
            <form method="GET" action="{{ route('announcements') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 w-full xl:flex-1">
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
                    <a href="{{ route('announcements') }}" class="px-3 py-2 text-xs font-semibold text-muted-text hover:text-brand-maroon text-center">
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

        <!-- Student Announcements Grid -->
        <div class="space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ $selectedOrmawaGroupTitle !== '' ? $selectedOrmawaGroupTitle : __('student.announcements_page.section_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ $selectedOrmawaLabel !== '' ? __('student.announcements_page.ormawa_title', ['name' => $selectedOrmawaLabel]) : __('student.announcements_page.section_title') }}
                </h2>
            </div>

            @if($announcements->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-7 gap-y-10">
                    @foreach($announcements as $article)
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

                @if($announcements->hasPages())
                    <div class="pt-2">
                        {{ $announcements->links() }}
                    </div>
                @endif
            @else
                <div class="py-10 border-t border-b border-border-hairline flex flex-col md:flex-row items-center gap-8">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Media" class="w-full md:w-72 h-44 object-cover rounded-xl">
                    <div class="space-y-3">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.announcements_page.empty_title') }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ __('student.announcements_page.empty_desc') }}</p>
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
