<!-- 1. Editorial Hero Section -->
<section class="relative bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-brand-maroon/35 via-hero-dark to-brand-navy/60 pointer-events-none"></div>

    <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-20 sm:pb-28">
        <div class="max-w-4xl space-y-6">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-gold">
                {{ __('student.hero.eyebrow') }}
            </p>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-serif font-black leading-[1.12] tracking-tight text-white">
                {{ __('student.hero.title') }}
            </h1>

            <p class="text-base sm:text-lg lg:text-xl text-slate-200 font-light leading-relaxed max-w-3xl">
                {{ __('student.hero.subtitle') }}
            </p>

            <div class="pt-4 flex flex-wrap items-center gap-4">
                <a href="#units" class="btn-premium-secondary">
                    <span>{{ __('student.hero.cta_primary') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="#student-affairs" class="inline-flex items-center gap-2 px-6 py-3 rounded-premium border border-white/25 text-white text-sm font-semibold hover:bg-white/10 transition-colors">
                    <span>{{ __('student.hero.cta_secondary') }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
