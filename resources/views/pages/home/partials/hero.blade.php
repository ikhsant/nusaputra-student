<!-- 1. Editorial Hero Section with Real Campus Photography & Depth -->
<section class="relative min-h-screen flex items-center bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <!-- Real Campus Photography Background -->
    <div class="absolute inset-0 bg-cover bg-center scale-105 opacity-90"
         style="background-image: url('{{ asset('assets/img/homepage.jpg') }}')"></div>

    <!-- Balanced Editorial Gradient Scrim -->
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-950/40 to-brand-maroon/20 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-slate-950/25 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-20 sm:pb-24">
        <div class="max-w-4xl space-y-6">
            <div class="flex items-center gap-3.5">
                <span class="w-10 h-[2px] bg-brand-gold shrink-0" aria-hidden="true"></span>
                <span class="text-xs sm:text-[13px] font-bold tracking-[0.22em] uppercase text-brand-gold drop-shadow-[0_2px_6px_rgba(0,0,0,0.65)]">
                    {{ __('student.hero.eyebrow') }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-serif font-black leading-[1.1] tracking-tight text-white drop-shadow-[0_4px_16px_rgba(0,0,0,0.75)]">
                {{ __('student.hero.title') }}
            </h1>

            <p class="text-base sm:text-lg lg:text-xl text-slate-200 font-light leading-relaxed max-w-2xl drop-shadow-[0_2px_8px_rgba(0,0,0,0.75)]">
                {{ __('student.hero.subtitle') }}
            </p>

            <div class="pt-3 flex flex-wrap items-center gap-4">
                <a href="#units" class="btn-premium-secondary">
                    <span>{{ __('student.hero.cta_primary') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ route('guidelines') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-premium bg-white/10 backdrop-blur-md border border-white/25 text-white text-sm font-semibold hover:bg-white/20 transition-all">
                    <span>{{ __('student.hero.cta_secondary') }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
