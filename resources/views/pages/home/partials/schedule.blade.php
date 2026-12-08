<!-- Standalone Section: SCAU Activity Schedule (Borderless Editorial Broadsheet) -->
<section id="schedule" class="bg-slate-bg py-16 sm:py-24 border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <!-- Editorial Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-border-hairline">
            <div class="space-y-1.5">
                <span class="text-xs font-bold text-brand-maroon uppercase tracking-[0.2em] block">
                    {{ __('student.info.sections.schedule.eyebrow') }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-dark-text tracking-tight">
                    {{ __('student.info.sections.schedule.title') }}
                </h2>
            </div>

            <a href="{{ route('events') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0 group">
                <span>{{ __('student.home_cta.all_events') }}</span>
                <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
            </a>
        </div>

        @if(!empty($upcomingEvents))
            <div class="divide-y divide-border-hairline border-b border-border-hairline">
                @foreach($upcomingEvents as $event)
                    @php
                        $eventLink = $event['url'] ?? $event['event_url'] ?? '#';
                        $parsedDate = !empty($event['event_date']) ? \Illuminate\Support\Carbon::parse($event['event_date']) : null;
                    @endphp
                    <article class="py-6 first:pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-6 group">
                        <div class="flex items-start sm:items-center gap-6 min-w-0">
                            <div class="w-16 shrink-0 text-left sm:text-center border-r border-border-hairline pr-5">
                                <span class="block text-[11px] font-bold uppercase tracking-widest text-brand-maroon leading-none">
                                    {{ $parsedDate ? $parsedDate->translatedFormat('M') : 'EVT' }}
                                </span>
                                <span class="block text-2xl sm:text-3xl font-serif font-black text-dark-text leading-tight">
                                    {{ $parsedDate ? $parsedDate->format('d') : '01' }}
                                </span>
                                @if($parsedDate)
                                    <span class="block text-[10px] font-mono text-muted-text">
                                        {{ $parsedDate->format('Y') }}
                                    </span>
                                @endif
                            </div>

                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-brand-maroon">
                                    <span>{{ $event['category'] ?? __('student.info.sections.schedule.eyebrow') }}</span>
                                    @if(!empty($event['event_time']))
                                        <span class="text-slate-300">&middot;</span>
                                        <span class="text-muted-text font-medium normal-case">{{ $event['event_time'] }}</span>
                                    @endif
                                </div>

                                <h3 class="text-lg sm:text-xl font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors leading-snug">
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

                        <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0">
                            <span>{{ __('student.events_page.view_detail') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-2 border-border-hairline pl-5">
                <p class="text-sm text-muted-text italic">
                    {{ __('student.info.sections.schedule.empty') }}
                </p>
                <a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0">
                    <span>{{ __('student.events_page.visit_event') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endif
    </div>
</section>
