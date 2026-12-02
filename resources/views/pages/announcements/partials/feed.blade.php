<!-- Announcements Editorial Feed (Pengumuman + SCAU) -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">

        <!-- Filter Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-border-hairline">
            <form method="GET" action="{{ route('announcements') }}" class="flex items-center gap-2 w-full sm:max-w-md">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="{{ __('student.news_page.search_placeholder') }}"
                           class="w-full pl-9 pr-4 py-2 text-sm bg-slate-bg border border-border-hairline rounded-lg focus:outline-none focus:border-brand-maroon">
                    <svg class="w-4 h-4 text-muted-text absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-4 py-2 text-xs font-bold uppercase tracking-wider bg-brand-maroon text-white rounded-lg hover:bg-brand-maroon-dark transition-colors">
                    {{ __('student.news_page.search_button') }}
                </button>
                @if($search !== '')
                    <a href="{{ route('announcements') }}" class="px-3 py-2 text-xs font-semibold text-muted-text hover:text-brand-maroon">
                        {{ __('student.news_page.reset_filter') }}
                    </a>
                @endif
            </form>

            <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-maroon-dark transition-colors">
                <span>{{ __('student.news_page.visit_media') }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- SCAU Announcements Section -->
        <div class="space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.announcements_page.section_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.announcements_page.section_title') }}
                </h2>
            </div>

            @if($announcements->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($announcements as $article)
                        <article class="card-editorial flex flex-col overflow-hidden group border-t-4 border-t-brand-maroon">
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

                @if($announcements->hasPages())
                    <div class="pt-4">
                        {{ $announcements->links() }}
                    </div>
                @endif
            @else
                <div class="card-editorial p-8 sm:p-10 flex flex-col md:flex-row items-center gap-8 bg-slate-bg">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Media" class="w-full md:w-80 h-48 object-cover rounded-xl shadow-sm">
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
