@php
    $orgWorkPlan = $org['work_plan'] ?? [];
    $ormawaFilterParams = ['ormawa' => $org['slug']];
@endphp

<!-- ORMAWA Work Plan (Always Show Section Title) -->
<section class="bg-slate-bg py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-8">
        <div class="space-y-2 border-b border-border-hairline pb-6">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                {{ __('student.ormawa_page.workplan_eyebrow') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                {{ __('student.ormawa_page.workplan_title') }}
            </h2>
        </div>

        @if(!empty($orgWorkPlan))
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-brand-maroon/30 text-[11px] font-bold uppercase tracking-widest text-brand-maroon">
                            <th class="py-3 pr-6">{{ __('student.ormawa_page.workplan_activity') }}</th>
                            <th class="py-3 pr-6">{{ __('student.ormawa_page.workplan_timeline') }}</th>
                            <th class="py-3 text-right">{{ __('student.ormawa_page.workplan_status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-hairline text-sm">
                        @foreach($orgWorkPlan as $item)
                            <tr>
                                <td class="py-4 pr-6 font-serif font-semibold text-dark-text">
                                    {{ $item['name'][$loc] ?? $item['name']['id'] }}
                                </td>
                                <td class="py-4 pr-6 text-muted-text">
                                    {{ $item['timeline'][$loc] ?? $item['timeline']['id'] }}
                                </td>
                                <td class="py-4 text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded bg-brand-maroon-soft text-brand-maroon text-[11px] font-bold uppercase tracking-wider">
                                        {{ $item['status'][$loc] ?? $item['status']['id'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                {{ __('student.ormawa_page.coming_soon_section') }}
            </p>
        @endif
    </div>
</section>

<!-- Live ORMAWA Announcements -->
<section class="bg-white py-16 sm:py-20 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-border-hairline pb-6">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.ormawa_page.announcements_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.ormawa_page.announcements_title') }}
                </h2>
            </div>
            <a href="{{ route('announcements', $ormawaFilterParams) }}" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0">
                {{ __('student.ormawa_page.all_announcements_link') }} &rarr;
            </a>
        </div>

        @if(!empty($scauAnnouncements))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 divide-y md:divide-y-0 border-t border-b border-border-hairline">
                @foreach($scauAnnouncements as $announcement)
                    <article class="py-5 space-y-1.5 border-b border-border-hairline last:border-b-0 md:nth-last-[-n+2]:border-b-0">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-muted-text">
                            @if(!empty($announcement['category']))
                                <span class="font-bold uppercase tracking-wider text-brand-maroon">{{ $announcement['category'] }}</span>
                            @endif
                            @if(!empty($announcement['published_at_formatted']))
                                <span>&middot; {{ $announcement['published_at_formatted'] }}</span>
                            @endif
                        </div>
                        <h3 class="text-base font-serif font-bold text-dark-text leading-snug">
                            <a href="{{ $announcement['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                {{ $announcement['title'] ?? '' }}
                            </a>
                        </h3>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                {{ __('student.ormawa_page.coming_soon_section') }}
            </p>
        @endif
    </div>
</section>

<!-- Live ORMAWA News & Events -->
<section class="bg-white py-16 sm:py-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">
        <div class="space-y-2 border-b border-border-hairline pb-6">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                {{ __('student.ormawa_page.live_eyebrow') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                {{ __('student.ormawa_page.live_title') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Latest News -->
            <div class="space-y-6">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-serif font-bold text-dark-text">
                        {{ __('student.ormawa_page.live_news_title') }}
                    </h3>
                    <a href="{{ route('news', $ormawaFilterParams) }}" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                        {{ __('student.ormawa_page.all_news_link') }} &rarr;
                    </a>
                </div>

                @if(!empty($scauNews))
                    <div class="divide-y divide-border-hairline border-t border-b border-border-hairline">
                        @foreach($scauNews as $article)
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
                    <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                        {{ __('student.ormawa_page.coming_soon_section') }}
                    </p>
                @endif
            </div>

            <!-- Latest Events -->
            <div class="space-y-6">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-serif font-bold text-dark-text">
                        {{ __('student.ormawa_page.live_events_title') }}
                    </h3>
                    <a href="{{ route('events', $ormawaFilterParams) }}" class="text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                        {{ __('student.ormawa_page.all_events_link') }} &rarr;
                    </a>
                </div>

                @if(!empty($scauEvents))
                    <div class="divide-y divide-border-hairline border-t border-b border-border-hairline">
                        @foreach($scauEvents as $event)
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
                    <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                        {{ __('student.ormawa_page.coming_soon_section') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
