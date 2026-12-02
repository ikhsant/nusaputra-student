<!-- SCAU Mandate & Core Focus Areas (Editorial Broadsheet Layout) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Mandate & Quick Links -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.scau_page.overview_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.scau_page.overview_title') }}
                    </h2>
                </div>

                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.scau_page.overview_body') }}
                </p>

                <div class="pt-4 border-t border-border-hairline flex flex-wrap gap-3">
                    <a href="{{ route('announcements') }}"
                       class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider">
                        <span>{{ __('student.scau_page.cta_announcements') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('guidelines') }}"
                       class="px-5 py-2.5 text-xs font-bold uppercase tracking-wider border border-brand-maroon text-brand-maroon rounded-lg hover:bg-brand-maroon-soft transition-colors">
                        {{ __('student.scau_page.cta_guidelines') }}
                    </a>
                </div>
            </div>

            <!-- Right Editorial Column: Core Focus Areas -->
            <div class="lg:col-span-7 space-y-6">
                <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon pb-3 border-b border-border-hairline">
                    {{ __('student.scau_page.focus_title') }}
                </h3>

                <div class="divide-y divide-border-hairline">
                    @foreach(__('student.scau_page.focus_items') as $focus)
                        <div class="py-5 first:pt-2 last:pb-0 flex items-start gap-4">
                            <span class="mt-1.5 w-2 h-2 rounded-full bg-brand-maroon shrink-0"></span>
                            <div class="space-y-1">
                                <h4 class="text-lg font-serif font-bold text-dark-text">
                                    {{ $focus['title'] }}
                                </h4>
                                <p class="text-sm text-muted-text leading-relaxed">
                                    {{ $focus['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
