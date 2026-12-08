<!-- Student Events Editorial Feed (Borderless Broadsheet Layout) -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">

        <!-- Filter & Timeline Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-6 border-b border-border-hairline">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4 flex-1">
                <form method="GET" action="{{ route('events') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 flex-1">
                    @if($timeline !== 'all')
                        <input type="hidden" name="timeline" value="{{ $timeline }}">
                    @endif
                    <div class="relative flex-1 min-w-[180px] sm:max-w-xs">
                        <input type="text" name="q" value="{{ $search }}"
                               placeholder="{{ __('student.events_page.search_placeholder') }}"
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
                        <a href="{{ route('events', $timeline !== 'all' ? ['timeline' => $timeline] : []) }}" class="px-2.5 py-2 text-xs font-semibold text-muted-text hover:text-brand-maroon text-center">
                            {{ __('student.news_page.reset_filter') }}
                        </a>
                    @endif
                </form>

                <div class="inline-flex items-center gap-1 p-1 rounded-lg bg-slate-bg border border-border-hairline self-start shrink-0">
                    @foreach(['all' => 'timeline_all', 'upcoming' => 'timeline_upcoming', 'past' => 'timeline_past'] as $key => $labelKey)
                        @php
                            $params = array_filter([
                                'timeline' => $key === 'all' ? null : $key,
                                'q' => $search !== '' ? $search : null,
                                'ormawa' => $selectedOrmawa !== '' ? $selectedOrmawa : null,
                            ]);
                        @endphp
                        <a href="{{ route('events', $params) }}"
                           class="px-3 py-1.5 rounded-md text-xs font-bold uppercase tracking-wider transition-colors {{ $timeline === $key ? 'bg-brand-maroon text-white' : 'text-muted-text hover:text-brand-maroon' }}">
                            {{ __('student.events_page.' . $labelKey) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:text-brand-maroon-dark transition-colors shrink-0">
                <span>{{ __('student.events_page.visit_event') }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- Student Events Grid -->
        <div class="space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ $selectedOrmawaGroupTitle !== '' ? $selectedOrmawaGroupTitle : __('student.events_page.section_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ $selectedOrmawaLabel !== '' ? __('student.events_page.ormawa_title', ['name' => $selectedOrmawaLabel]) : __('student.events_page.section_title') }}
                </h2>
            </div>

            @if($events->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-7 gap-y-10">
                    @foreach($events as $event)
                        @php
                            $eventLink = $event['url'] ?? $event['event_url'] ?? '#';
                        @endphp
                        <article class="group flex flex-col justify-between space-y-3.5 pb-5 border-b border-border-hairline">
                            <div class="space-y-3">
                                <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="block aspect-[16/10] rounded-xl bg-slate-100 overflow-hidden">
                                    <img src="{{ $event['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                         alt="{{ $event['title'] ?? '' }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>

                                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                    <span class="font-bold uppercase tracking-wider text-brand-maroon">
                                        {{ $event['category'] ?? __('student.events_page.hero_eyebrow') }}
                                    </span>
                                    @if(isset($event['is_upcoming']))
                                        <span class="font-semibold {{ $event['is_upcoming'] ? 'text-brand-maroon' : 'text-muted-text' }}">
                                            {{ $event['is_upcoming'] ? __('student.events_page.upcoming_badge') : __('student.events_page.past_badge') }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base font-serif font-bold text-dark-text leading-snug line-clamp-2">
                                    <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="group-hover:text-brand-maroon transition-colors">
                                        {{ $event['title'] ?? '' }}
                                    </a>
                                </h3>

                                <div class="space-y-1 text-xs text-muted-text">
                                    @if(!empty($event['event_date_formatted']))
                                        <div class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-brand-maroon shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>
                                                {{ $event['event_date_formatted'] }}
                                                @if(!empty($event['event_time']))
                                                    &middot; {{ $event['event_time'] }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($event['location']))
                                        <div class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-brand-maroon shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span class="truncate">{{ $event['location'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs text-muted-text pt-1">
                                <span class="truncate max-w-[55%]">{{ $event['department_code'] ?? 'SAAC' }}</span>
                                <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-maroon hover:underline shrink-0">
                                    {{ __('student.events_page.view_detail') }} &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($events->hasPages())
                    <div class="pt-2">
                        {{ $events->links() }}
                    </div>
                @endif
            @else
                <div class="py-10 border-t border-b border-border-hairline flex flex-col md:flex-row items-center gap-8">
                    <img src="{{ asset('assets/img/homepage.jpg') }}" alt="Nusa Putra Events" class="w-full md:w-72 h-44 object-cover rounded-xl">
                    <div class="space-y-3">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.events_page.empty_title') }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ __('student.events_page.empty_desc') }}</p>
                        <a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                            <span>{{ __('student.events_page.visit_event') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>
