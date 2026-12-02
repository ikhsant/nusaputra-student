<!-- SCU Counseling Guide & Platforms (Editorial Broadsheet Layout) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Counseling Guide -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-3 pb-4 border-b border-border-hairline">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.scu_page.when_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.scu_page.when_title') }}
                    </h2>
                    <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                        {{ __('student.scu_page.when_intro') }}
                    </p>
                </div>

                <ul class="divide-y divide-border-hairline">
                    @foreach(__('student.scu_page.conditions') as $condition)
                        <li class="py-4 first:pt-1 flex items-start gap-4">
                            <svg class="w-5 h-5 text-brand-maroon shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm sm:text-base text-dark-text leading-relaxed">
                                {{ $condition }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="pt-5 border-t-2 border-brand-maroon/20">
                    <p class="text-sm sm:text-base font-medium text-brand-maroon leading-relaxed">
                        {{ __('student.scu_page.when_closing') }}
                    </p>
                </div>
            </div>

            <!-- Right Editorial Column: Platform Counseling -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.scu_page.platform_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                        {{ __('student.scu_page.platform_title') }}
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="card-editorial p-6 border-t-4 border-t-brand-maroon space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-lg font-serif font-bold text-dark-text">
                                {{ __('student.scu_page.registration_title') }}
                            </h3>
                            <p class="text-sm text-muted-text leading-relaxed">
                                {{ __('student.scu_page.registration_desc') }}
                            </p>
                        </div>
                        <a href="{{ portal_url('scu_form') }}" target="_blank" rel="noopener noreferrer"
                           class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider inline-flex items-center gap-2">
                            <span>{{ __('student.scu_page.registration_cta') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="card-editorial p-6 border-t-4 border-t-brand-gold space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-lg font-serif font-bold text-dark-text">
                                {{ __('student.scu_page.instagram_title') }}
                            </h3>
                            <p class="text-sm text-muted-text leading-relaxed">
                                {{ __('student.scu_page.instagram_desc') }}
                            </p>
                        </div>
                        <a href="{{ portal_url('scu_instagram') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold uppercase tracking-wider border border-brand-maroon text-brand-maroon rounded-lg hover:bg-brand-maroon-soft transition-colors">
                            <span>{{ __('student.scu_page.instagram_cta') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
