<!-- 5. Atribut UNsP (Featured Maroon Panel) & Pedoman Kemahasiswaan -->
<section class="py-16 sm:py-24 bg-slate-bg border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-stretch">
            <!-- Left: Atribut UNsP (Rich Maroon Feature Card) -->
            <div id="attributes" class="lg:col-span-5 bg-brand-maroon text-white rounded-2xl p-8 sm:p-10 shadow-xl relative overflow-hidden flex flex-col justify-between scroll-mt-24">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-gold/10 pointer-events-none"></div>

                <div class="space-y-6 relative z-10">
                    <div class="space-y-2 border-b border-white/15 pb-5">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">
                            {{ __('student.attributes.eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white tracking-tight">
                            {{ __('student.attributes.title') }}
                        </h2>
                        <p class="text-sm text-white/80 leading-relaxed">
                            {{ __('student.attributes.subtitle') }}
                        </p>
                    </div>

                    <div class="divide-y divide-white/15">
                        @foreach(__('student.attributes.items') as $attr)
                            <div class="py-4 first:pt-0 last:pb-0 space-y-1">
                                <h3 class="text-base font-serif font-bold text-brand-gold">{{ $attr['title'] }}</h3>
                                <p class="text-sm text-white/85 leading-relaxed">{{ $attr['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-6 border-t border-white/15 relative z-10">
                    <a href="{{ route('attributes') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-gold hover:text-white transition-colors">
                        <span>{{ __('student.home_cta.all_attributes') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Right: Pedoman Kemahasiswaan -->
            <div id="guidelines" class="lg:col-span-7 bg-white rounded-2xl border border-border-hairline p-8 sm:p-10 shadow-sm flex flex-col justify-between space-y-6 scroll-mt-24">
                <div class="space-y-6">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                            {{ __('student.guidelines.eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                            {{ __('student.guidelines.title') }}
                        </h2>
                        <p class="text-sm text-muted-text leading-relaxed">
                            {{ __('student.guidelines.subtitle') }}
                        </p>
                    </div>

                    <div class="divide-y divide-border-hairline border-t border-border-hairline">
                        @foreach(__('student.guidelines.items') as $guide)
                            <div class="py-5 flex flex-col sm:flex-row sm:items-start gap-3 sm:gap-5 group">
                                <div class="w-9 h-9 rounded-lg bg-brand-maroon-soft text-brand-maroon flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand-maroon">
                                        {{ $guide['tag'] }}
                                    </span>
                                    <h3 class="text-base font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors">{{ $guide['title'] }}</h3>
                                    <p class="text-sm text-muted-text leading-relaxed">{{ $guide['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 border-t border-border-hairline">
                    <a href="{{ route('guidelines') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                        <span>{{ __('student.home_cta.all_guidelines') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
