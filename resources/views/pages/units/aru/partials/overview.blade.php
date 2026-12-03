<!-- ARU Tracer Study & Programs (Editorial Broadsheet Layout) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Tracer Study & Official Survey Links -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.aru_page.overview_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.aru_page.overview_title') }}
                    </h2>
                </div>

                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.aru_page.overview_body') }}
                </p>

                <div class="pt-4 border-t border-border-hairline flex flex-wrap gap-3">
                    <a href="{{ portal_url('tracer_study') }}" target="_blank" rel="noopener noreferrer"
                       class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider">
                        <span>{{ __('student.aru_page.cta_tracer') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if(portal_url('graduate_users') !== '#')
                        <a href="{{ portal_url('graduate_users') }}" target="_blank" rel="noopener noreferrer"
                           class="px-5 py-2.5 text-xs font-bold uppercase tracking-wider border border-brand-maroon text-brand-maroon rounded-lg hover:bg-brand-maroon-soft transition-colors">
                            {{ __('student.aru_page.cta_graduate_users') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Editorial Column: Alumni Programs -->
            <div class="lg:col-span-7 space-y-6">
                <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon pb-3 border-b border-border-hairline">
                    {{ __('student.aru_page.programs_title') }}
                </h3>

                <div class="divide-y divide-border-hairline">
                    @foreach(__('student.aru_page.programs_items') as $program)
                        <div class="py-5 first:pt-2 last:pb-0">
                            <div class="border-l-2 border-brand-maroon/30 pl-5 space-y-1">
                                <h4 class="text-lg font-serif font-bold text-dark-text">
                                    {{ $program['title'] }}
                                </h4>
                                <p class="text-sm text-muted-text leading-relaxed">
                                    {{ $program['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
