<!-- ICU Partner Directory (119 Institutional & Industry Partners) -->
<section id="partners" class="bg-slate-bg py-16 sm:py-24 border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 border-b border-border-hairline pb-8">
            <div class="max-w-2xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.icu_page.partners_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.icu_page.partners_title') }}
                </h2>
                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.icu_page.partners_subtitle') }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-maroon">
                    {{ $totalPartners }} {{ __('student.icu_page.partners_count_label') }}
                </span>
                <form method="GET" action="{{ route('units.icu') }}#partners" class="flex items-center gap-2 w-full sm:w-72">
                    <div class="relative flex-1">
                        <input type="text" name="q" value="{{ $search }}"
                               placeholder="{{ __('student.icu_page.partners_search_placeholder') }}"
                               class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-border-hairline rounded-lg focus:outline-none focus:border-brand-maroon">
                        <svg class="w-4 h-4 text-muted-text absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <button type="submit" class="px-4 py-2 text-xs font-bold uppercase tracking-wider bg-brand-maroon text-white rounded-lg hover:bg-brand-maroon-dark transition-colors">
                        {{ __('student.news_page.search_button') }}
                    </button>
                    @if($search !== '')
                        <a href="{{ route('units.icu') }}#partners" class="px-2.5 py-2 text-xs font-semibold text-muted-text hover:text-brand-maroon">
                            {{ __('student.news_page.reset_filter') }}
                        </a>
                    @endif
                </form>
            </div>
        </div>

        @if($partners->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($partners as $partner)
                    <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer"
                       class="card-editorial p-4 bg-white flex flex-col items-center justify-center text-center gap-3 group hover:border-brand-maroon/40 hover:shadow-md transition-all">
                        <div class="w-12 h-12 rounded-xl bg-slate-bg border border-border-hairline flex items-center justify-center overflow-hidden p-2">
                            @if(!empty($partner['logo']))
                                <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" loading="lazy"
                                     class="w-full h-full object-contain">
                            @else
                                <svg class="w-5 h-5 text-brand-maroon/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif
                        </div>
                        <span class="text-xs font-semibold text-dark-text group-hover:text-brand-maroon transition-colors truncate w-full">
                            {{ $partner['domain'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            @if($partners->hasPages())
                <div class="pt-4">
                    {{ $partners->fragment('partners')->links() }}
                </div>
            @endif
        @else
            <p class="text-sm text-muted-text">{{ __('student.icu_page.partners_empty') }}</p>
        @endif

    </div>
</section>
