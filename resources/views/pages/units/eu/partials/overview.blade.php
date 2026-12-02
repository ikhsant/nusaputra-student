<!-- Business Incubator & Nusa Putra Entrepreneur Universe (NEU) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Nusa Putra Entrepreneur Universe (NEU) -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.eu_page.neu_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.eu_page.neu_title') }}
                    </h2>
                </div>

                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.eu_page.neu_body') }}
                </p>

                <div class="flex flex-wrap gap-2 pt-2">
                    @foreach(__('student.eu_page.neu_sectors') as $sector)
                        <span class="px-3 py-1.5 rounded-lg bg-brand-maroon-soft text-brand-maroon text-xs font-semibold border border-brand-maroon/15">
                            {{ $sector }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Right Editorial Column: Inkubator Bisnis -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2 pb-4 border-b border-border-hairline">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.eu_page.incubator_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                        {{ __('student.eu_page.incubator_title') }}
                    </h2>
                    <p class="text-sm text-muted-text leading-relaxed">
                        {{ __('student.eu_page.incubator_body') }}
                    </p>
                </div>

                <div class="divide-y divide-border-hairline">
                    @foreach(__('student.eu_page.incubator_programs') as $program)
                        <div class="py-5 first:pt-2 last:pb-0 flex items-start justify-between gap-6">
                            <div class="flex items-start gap-4">
                                <span class="mt-2 w-2 h-2 rounded-full bg-brand-maroon shrink-0"></span>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-serif font-bold text-dark-text">
                                        {{ $program['title'] }}
                                    </h3>
                                    <p class="text-sm text-muted-text leading-relaxed">
                                        {{ $program['desc'] }}
                                    </p>
                                </div>
                            </div>

                            @if(!empty($program['portal_key']))
                                <a href="{{ portal_url($program['portal_key']) }}" target="_blank" rel="noopener noreferrer"
                                   class="shrink-0 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline inline-flex items-center gap-1 pt-1">
                                    <span>{{ __('student.eu_page.program_link') }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
