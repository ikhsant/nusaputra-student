<!-- 6. Information Center: Announcements, Schedule & Live Media News -->
<section id="news" x-data="{ activeTab: 'announcements' }" class="bg-white py-16 sm:py-24 scroll-mt-24">
    <div id="announcements" class="scroll-mt-24"></div>
    <div id="schedule" class="scroll-mt-24"></div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <!-- Header & Interactive Tabs -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-border-hairline">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.info.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text mt-1">
                    {{ __('student.info.title') }}
                </h2>
            </div>

            <div class="inline-flex flex-wrap items-center gap-1.5 bg-slate-bg p-1.5 rounded-xl border border-border-hairline shadow-2xs">
                <button type="button"
                        @click="activeTab = 'announcements'"
                        :class="activeTab === 'announcements' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                    {{ __('student.info.tabs.announcements') }}
                </button>
                <button type="button"
                        @click="activeTab = 'schedule'"
                        :class="activeTab === 'schedule' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                    {{ __('student.info.tabs.schedule') }}
                </button>
                <button type="button"
                        @click="activeTab = 'news'"
                        :class="activeTab === 'news' ? 'bg-brand-maroon text-white shadow-xs' : 'text-slate-600 hover:text-brand-maroon'"
                        class="px-4 py-2 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                    {{ __('student.info.tabs.news') }}
                </button>
            </div>
        </div>

        <!-- Tab 1: Pengumuman -->
        <div x-show="activeTab === 'announcements'" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(__('student.info.announcements') as $item)
                <article class="card-editorial p-6 flex flex-col justify-between space-y-4 border-l-4 border-l-brand-maroon">
                    <div class="space-y-2">
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-brand-maroon">
                            {{ $item['date'] }}
                        </span>
                        <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">{{ $item['title'] }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Tab 2: Jadwal Kegiatan -->
        <div x-show="activeTab === 'schedule'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach(__('student.info.schedules') as $item)
                <article class="card-editorial p-6 flex items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="inline-block px-2.5 py-0.5 rounded-md bg-brand-maroon-soft text-[11px] font-bold uppercase tracking-widest text-brand-maroon">
                            {{ $item['period'] }}
                        </span>
                        <h3 class="text-lg font-serif font-bold text-dark-text">{{ $item['title'] }}</h3>
                        <p class="text-xs font-medium text-muted-text">{{ $item['place'] }}</p>
                    </div>
                    <svg class="w-5 h-5 text-brand-maroon/50 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </article>
            @endforeach
        </div>

        <!-- Tab 3: Berita Kemahasiswaan (Live API nusaputra-media with Editorial Fallback) -->
        <div x-show="activeTab === 'news'" x-cloak class="space-y-8">
            @if(!empty($latestNews))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($latestNews as $article)
                        <article class="card-editorial overflow-hidden flex flex-col">
                            <img src="{{ $article['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                 alt="{{ $article['title'] ?? '' }}"
                                 class="w-full h-48 object-cover">
                            <div class="p-6 space-y-2 flex-1">
                                <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">
                                    <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                        {{ $article['title'] ?? '' }}
                                    </a>
                                </h3>
                                @if(!empty($article['excerpt']))
                                    <p class="text-sm text-muted-text line-clamp-3">{{ $article['excerpt'] }}</p>
                                @endif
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
        </div>
    </div>
</section>
