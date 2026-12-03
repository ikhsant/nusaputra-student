<!-- 6. Information Center: Announcements, Schedule & Live Media News (Editorial Media Style) -->
<section id="news" x-data="{ activeTab: 'announcements' }" class="bg-white py-16 sm:py-24 scroll-mt-24">
    <div id="announcements" class="scroll-mt-24"></div>
    <div id="schedule" class="scroll-mt-24"></div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <!-- Editorial Section Header & Tab Switcher -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-5 border-b border-slate-200/80">
            <div>
                <span class="text-xs font-bold text-brand-maroon uppercase tracking-[0.2em] block mb-1.5">
                    {{ __('student.info.eyebrow') }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-dark-text tracking-tight">
                    {{ __('student.info.title') }}
                </h2>
            </div>

            <div class="inline-flex flex-wrap items-center gap-1.5 bg-slate-bg p-1.5 rounded-xl border border-slate-200/80 shadow-2xs self-start lg:self-auto">
                <button type="button"
                        @click="activeTab = 'announcements'"
                        :class="activeTab === 'announcements' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-colors cursor-pointer">
                    {{ __('student.info.tabs.announcements') }}
                </button>
                <button type="button"
                        @click="activeTab = 'schedule'"
                        :class="activeTab === 'schedule' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-colors cursor-pointer">
                    {{ __('student.info.tabs.schedule') }}
                </button>
                <button type="button"
                        @click="activeTab = 'news'"
                        :class="activeTab === 'news' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-colors cursor-pointer">
                    {{ __('student.info.tabs.news') }}
                </button>
            </div>
        </div>

        <!-- Tab 1: Pengumuman (Live SCAU Announcements in Media Editorial Card Style) -->
        <div x-show="activeTab === 'announcements'" class="space-y-8">
            @if(!empty($scauAnnouncements))
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($scauAnnouncements as $item)
                        <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-brand-maroon/40 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="block relative h-52 overflow-hidden bg-slate-900">
                                    <img src="{{ $item['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                         alt="{{ $item['title'] ?? '' }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-dark-text/75 via-transparent to-transparent"></div>

                                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-[11px]">
                                        <span>{{ $item['published_at_formatted'] ?? 'SCAU' }}</span>
                                        @if(!empty($item['read_time']))
                                            <span class="bg-black/40 px-2 py-0.5 rounded-sm backdrop-blur-xs">{{ $item['read_time'] }}</span>
                                        @endif
                                    </div>
                                </a>

                                <div class="p-6">
                                    <h3 class="text-lg font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors line-clamp-2 leading-snug mb-2">
                                        <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                            {{ $item['title'] ?? '' }}
                                        </a>
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                        <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon/10 text-brand-maroon text-[10px] font-bold uppercase tracking-wider">
                                            {{ $item['category'] ?? __('student.info.tabs.announcements') }}
                                        </span>
                                    </div>

                                    @if(!empty($item['excerpt']))
                                        <p class="text-muted-text text-xs sm:text-sm leading-relaxed line-clamp-3 font-light">
                                            {{ $item['excerpt'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium truncate max-w-[170px]">{{ $item['byline'] ?? 'SCAU' }}</span>
                                <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon group-hover:text-brand-maroon-dark flex items-center gap-1 transition-colors">
                                    <span>{{ __('student.news_page.read_more') }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach(__('student.info.announcements') as $item)
                        <article class="group bg-white rounded-2xl p-6 border border-slate-200/90 border-t-4 border-t-brand-maroon flex flex-col justify-between space-y-4">
                            <div class="space-y-2.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon/10 text-[10px] font-bold uppercase tracking-wider text-brand-maroon">
                                    {{ $item['date'] }}
                                </span>
                                <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">{{ $item['title'] }}</h3>
                                <p class="text-sm text-muted-text leading-relaxed font-light">{{ $item['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('announcements') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-brand-maroon hover:bg-slate-50 hover:border-brand-maroon/30 transition-all shadow-xs group">
                    <span>{{ __('student.home_cta.all_announcements') }}</span>
                    <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Tab 2: Jadwal Kegiatan (Full-Width Editorial Schedule Grid) -->
        <div x-show="activeTab === 'schedule'" x-cloak class="space-y-8">
            @if(!empty($upcomingEvents))
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($upcomingEvents as $event)
                        @php
                            $eventLink = $event['url'] ?? $event['event_url'] ?? '#';
                            $parsedDate = !empty($event['event_date']) ? \Illuminate\Support\Carbon::parse($event['event_date']) : null;
                        @endphp
                        <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-brand-maroon/40 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="block relative h-52 overflow-hidden bg-slate-900">
                                    <img src="{{ $event['image'] ?? asset('assets/img/homepage.jpg') }}"
                                         alt="{{ $event['title'] ?? '' }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-dark-text/80 via-dark-text/20 to-transparent"></div>

                                    @if($parsedDate)
                                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-xs rounded-xl px-3 py-1.5 text-center shadow-sm">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-brand-maroon leading-none">
                                                {{ $parsedDate->translatedFormat('M') }}
                                            </span>
                                            <span class="block text-lg font-serif font-black text-dark-text leading-tight">
                                                {{ $parsedDate->format('d') }}
                                            </span>
                                        </div>
                                    @endif

                                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-[11px]">
                                        <span>{{ $event['event_date_formatted'] ?? 'SCAU' }}</span>
                                        @if(!empty($event['event_time']))
                                            <span class="bg-black/45 px-2 py-0.5 rounded-sm backdrop-blur-xs">{{ $event['event_time'] }}</span>
                                        @endif
                                    </div>
                                </a>

                                <div class="p-6">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-2.5">
                                        <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon/10 text-brand-maroon text-[10px] font-bold uppercase tracking-wider">
                                            {{ $event['category'] ?? 'SCAU' }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors line-clamp-2 leading-snug mb-3">
                                        <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer">
                                            {{ $event['title'] ?? '' }}
                                        </a>
                                    </h3>

                                    @if(!empty($event['location']))
                                        <div class="flex items-center gap-2 text-xs text-muted-text">
                                            <svg class="w-3.5 h-3.5 text-brand-maroon shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span class="truncate">{{ $event['location'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium">{{ $event['department_code'] ?? 'SCAU' }}</span>
                                <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon group-hover:text-brand-maroon-dark flex items-center gap-1 transition-colors">
                                    <span>{{ __('student.events_page.view_detail') }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach(__('student.info.schedules') as $item)
                        <article class="group bg-white rounded-2xl p-6 border border-slate-200/90 border-l-4 border-l-brand-maroon hover:shadow-lg transition-all duration-300 flex items-start justify-between gap-5">
                            <div class="space-y-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon/10 text-[10px] font-bold uppercase tracking-widest text-brand-maroon">
                                        {{ $item['period'] }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors leading-snug">
                                    {{ $item['title'] }}
                                </h3>
                                <div class="flex items-center gap-2 text-xs text-muted-text">
                                    <svg class="w-3.5 h-3.5 text-brand-maroon shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $item['place'] }}</span>
                                </div>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-brand-maroon-soft text-brand-maroon flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('events') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-brand-maroon hover:bg-slate-50 hover:border-brand-maroon/30 transition-all shadow-xs group">
                    <span>{{ __('student.home_cta.all_events') }}</span>
                    <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Tab 3: Berita Kemahasiswaan (Media Editorial Card Style) -->
        <div x-show="activeTab === 'news'" x-cloak class="space-y-8">
            @if(!empty($latestNews))
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($latestNews as $article)
                        <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-brand-maroon/40 hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="block relative h-52 overflow-hidden bg-slate-900">
                                    <img src="{{ $article['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                         alt="{{ $article['title'] ?? '' }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-dark-text/75 via-transparent to-transparent"></div>

                                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-[11px]">
                                        <span>{{ $article['published_at_formatted'] ?? 'Recent' }}</span>
                                        @if(!empty($article['read_time']))
                                            <span class="bg-black/40 px-2 py-0.5 rounded-sm backdrop-blur-xs">{{ $article['read_time'] }}</span>
                                        @endif
                                    </div>
                                </a>

                                <div class="p-6">
                                    <h3 class="text-lg font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors line-clamp-2 leading-snug mb-2">
                                        <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                            {{ $article['title'] ?? '' }}
                                        </a>
                                    </h3>

                                    @if(!empty($article['category']))
                                        <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon/10 text-brand-maroon text-[10px] font-bold uppercase tracking-wider">
                                                {{ $article['category'] }}
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($article['excerpt']))
                                        <p class="text-muted-text text-xs sm:text-sm leading-relaxed line-clamp-3 font-light">
                                            {{ $article['excerpt'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium truncate max-w-[170px]">{{ $article['author_name'] ?? $article['byline'] ?? 'Nusa Putra Media' }}</span>
                                <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon group-hover:text-brand-maroon-dark flex items-center gap-1 transition-colors">
                                    <span>{{ __('student.news_page.read_more') }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="card-editorial p-8 flex flex-col md:flex-row items-center gap-8 bg-slate-bg">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Media" class="w-full md:w-72 h-44 object-cover rounded-xl shadow-sm">
                    <div class="space-y-3">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">Nusa Putra Media</span>
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.info.tabs.news') }}</h3>
                        <p class="text-sm text-muted-text max-w-xl leading-relaxed">{{ __('student.seo.default_description') }}</p>
                        <a href="{{ portal_url('media', 'news') }}" target="_blank" rel="noopener noreferrer" class="btn-premium-primary text-xs">
                            <span>{{ __('student.info.news_cta') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('news') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-brand-maroon hover:bg-slate-50 hover:border-brand-maroon/30 transition-all shadow-xs group">
                    <span>{{ __('student.home_cta.all_news') }}</span>
                    <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>
