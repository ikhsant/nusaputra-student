<!-- ICU Collaboration Platforms & Scope of Work -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- Collaboration Platforms & Scope Split -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Platform Kerjasama -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.icu_page.platforms_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.icu_page.platforms_title') }}
                    </h2>
                </div>

                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.icu_page.platforms_body') }}
                </p>

                <div class="space-y-4 pt-2">
                    <a href="{{ portal_url('laporankerma_unsp') }}" target="_blank" rel="noopener noreferrer"
                       class="card-editorial p-5 border-l-4 border-l-brand-maroon block group hover:shadow-md transition-all">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-base font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors">
                                {{ __('student.icu_page.platform_unsp_title') }}
                            </h3>
                            <span class="text-xs font-bold text-brand-maroon shrink-0">&rarr;</span>
                        </div>
                        <p class="text-xs text-muted-text mt-1.5 leading-relaxed">
                            {{ __('student.icu_page.platform_unsp_desc') }}
                        </p>
                    </a>

                    <a href="{{ portal_url('laporankerma_dikti') }}" target="_blank" rel="noopener noreferrer"
                       class="card-editorial p-5 border-l-4 border-l-brand-gold block group hover:shadow-md transition-all">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-base font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors">
                                {{ __('student.icu_page.platform_dikti_title') }}
                            </h3>
                            <span class="text-xs font-bold text-brand-maroon shrink-0">&rarr;</span>
                        </div>
                        <p class="text-xs text-muted-text mt-1.5 leading-relaxed">
                            {{ __('student.icu_page.platform_dikti_desc') }}
                        </p>
                    </a>
                </div>
            </div>

            <!-- Right Editorial Column: Scope of Work (5 items) -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2 pb-4 border-b border-border-hairline">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.icu_page.scope_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                        {{ __('student.icu_page.scope_title') }}
                    </h2>
                    <p class="text-sm text-muted-text leading-relaxed">
                        {{ __('student.icu_page.scope_subtitle') }}
                    </p>
                </div>

                <div class="divide-y divide-border-hairline">
                    @foreach(__('student.icu_page.scope_items') as $item)
                        <div class="py-5 first:pt-2 last:pb-0 flex items-start gap-4">
                            <span class="mt-2 w-2 h-2 rounded-full bg-brand-maroon shrink-0"></span>
                            <div class="space-y-1">
                                <h3 class="text-lg font-serif font-bold text-dark-text">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="text-sm text-muted-text leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
