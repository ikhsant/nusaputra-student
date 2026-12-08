<!-- Standalone Section: SCAU Official Announcements (Borderless Broadsheet Layout) -->
<section id="announcements" class="bg-white py-16 sm:py-24 border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <!-- Editorial Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-border-hairline">
            <div class="space-y-1.5">
                <span class="text-xs font-bold text-brand-maroon uppercase tracking-[0.2em] block">
                    {{ __('student.info.sections.announcements.eyebrow') }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-dark-text tracking-tight">
                    {{ __('student.info.sections.announcements.title') }}
                </h2>
            </div>

            <a href="{{ route('announcements') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0 group">
                <span>{{ __('student.home_cta.all_announcements') }}</span>
                <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
            </a>
        </div>

        @if(!empty($scauAnnouncements))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-10">
                @foreach($scauAnnouncements as $item)
                    <article class="group flex flex-col justify-between space-y-4 pb-6 border-b border-border-hairline">
                        <div class="space-y-3.5">
                            <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="block aspect-[16/10] overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ $item['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                     alt="{{ $item['title'] ?? '' }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                <span class="font-bold uppercase tracking-wider text-brand-maroon">
                                    {{ $item['category'] ?? __('student.info.tabs.announcements') }}
                                </span>
                                @if(!empty($item['published_at_formatted']))
                                    <span class="text-muted-text">&middot; {{ $item['published_at_formatted'] }}</span>
                                @endif
                            </div>

                            <h3 class="text-lg font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors line-clamp-2 leading-snug">
                                <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                    {{ $item['title'] ?? '' }}
                                </a>
                            </h3>

                            @if(!empty($item['excerpt']))
                                <p class="text-sm text-muted-text leading-relaxed line-clamp-2 font-light">
                                    {{ $item['excerpt'] }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <span class="text-muted-text truncate max-w-[60%]">{{ $item['byline'] ?? 'Nusa Putra Media' }}</span>
                            <a href="{{ $item['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="font-bold text-brand-maroon hover:underline shrink-0">
                                {{ __('student.news_page.read_more') }} &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                {{ __('student.info.sections.announcements.empty') }}
            </p>
        @endif
    </div>
</section>
