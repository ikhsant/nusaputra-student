<!-- Live ICU Events & News Feed -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-14">

        <div class="space-y-2 border-b border-border-hairline pb-6">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                {{ __('student.icu_page.live_eyebrow') }}
            </span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                {{ __('student.icu_page.live_title') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Upcoming Collaboration Events -->
            <div class="space-y-6">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-serif font-bold text-dark-text">
                        {{ __('student.icu_page.upcoming_events_title') }}
                    </h3>
                    <a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                        {{ __('student.icu_page.all_events_link') }} &rarr;
                    </a>
                </div>

                @if(!empty($icuEvents))
                    <div class="divide-y divide-border-hairline border-t border-b border-border-hairline">
                        @foreach($icuEvents as $event)
                            @php
                                $eventLink = $event['url'] ?? $event['event_url'] ?? '#';
                            @endphp
                            <article class="py-5 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-muted-text">
                                    @if(!empty($event['event_date_formatted']))
                                        <span class="font-bold text-brand-maroon">{{ $event['event_date_formatted'] }}</span>
                                    @endif
                                    @if(!empty($event['location']))
                                        <span>&middot; {{ $event['location'] }}</span>
                                    @endif
                                </div>
                                <h4 class="text-base font-serif font-bold text-dark-text leading-snug">
                                    <a href="{{ $eventLink }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                        {{ $event['title'] ?? '' }}
                                    </a>
                                </h4>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted-text">{{ __('student.icu_page.no_upcoming_events') }}</p>
                @endif
            </div>

            <!-- Latest ICU News -->
            <div class="space-y-6">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-serif font-bold text-dark-text">
                        {{ __('student.icu_page.latest_news_title') }}
                    </h3>
                    <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                        {{ __('student.icu_page.all_news_link') }} &rarr;
                    </a>
                </div>

                @if(!empty($icuNews))
                    <div class="divide-y divide-border-hairline border-t border-b border-border-hairline">
                        @foreach($icuNews as $article)
                            <article class="py-5 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-muted-text">
                                    @if(!empty($article['category']))
                                        <span class="font-bold uppercase tracking-wider text-brand-maroon">{{ $article['category'] }}</span>
                                    @endif
                                    @if(!empty($article['published_at_formatted']))
                                        <span>&middot; {{ $article['published_at_formatted'] }}</span>
                                    @endif
                                </div>
                                <h4 class="text-base font-serif font-bold text-dark-text leading-snug">
                                    <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                        {{ $article['title'] ?? '' }}
                                    </a>
                                </h4>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted-text">{{ __('student.icu_page.no_icu_news') }}</p>
                @endif
            </div>

        </div>
    </div>
</section>
