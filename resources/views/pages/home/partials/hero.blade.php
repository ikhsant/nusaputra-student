<!-- 1. Editorial Hero Section with Real Campus Photography & Depth -->
<section class="relative min-h-screen flex items-center bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <!-- Real Campus Photography Background -->
    <div class="absolute inset-0 bg-cover bg-center scale-105 opacity-75"
         style="background-image: url('{{ asset('assets/img/homepage.jpg') }}')"></div>

    <!-- Balanced Editorial Gradient Scrim -->
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/92 via-slate-950/70 to-brand-maroon/45 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-transparent to-slate-950/50 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-20 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-end">
            <!-- Left: Main Editorial Headline & CTAs -->
            <div class="lg:col-span-8 space-y-6">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-950/60 backdrop-blur-md border border-brand-gold/40 text-brand-gold text-[11px] font-bold tracking-[0.2em] uppercase shadow-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-gold"></span>
                    <span>{{ __('student.hero.eyebrow') }}</span>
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
                    <a href="#guidelines" class="inline-flex items-center gap-2 px-6 py-3 rounded-premium bg-white/10 backdrop-blur-md border border-white/25 text-white text-sm font-semibold hover:bg-white/20 transition-all">
                        <span>{{ __('student.hero.cta_secondary') }}</span>
                    </a>
                </div>
            </div>

            <!-- Right: Quick-Access SAAC Highlight Panel -->
            <div class="lg:col-span-4 hidden sm:block">
                <div class="bg-slate-950/65 backdrop-blur-xl border border-white/15 rounded-2xl p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">SAAC Quick Access</span>
                        <span class="text-[11px] text-white/60 font-mono">UNsP</span>
                    </div>
                    <ul class="divide-y divide-white/10 text-sm">
                        <li>
                            <a href="#unit-scau" class="py-2.5 flex items-center justify-between text-white/90 hover:text-brand-gold transition-colors">
                                <span class="font-medium">SCAU &mdash; Creativity &amp; Ormawa</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="#unit-scu" class="py-2.5 flex items-center justify-between text-white/90 hover:text-brand-gold transition-colors">
                                <span class="font-medium">SCU &mdash; Student Counseling</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="#unit-csu" class="py-2.5 flex items-center justify-between text-white/90 hover:text-brand-gold transition-colors">
                                <span class="font-medium">CSU &amp; ARU &mdash; Career &amp; Alumni</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="#announcements" class="pt-2.5 flex items-center justify-between text-brand-gold font-semibold hover:text-white transition-colors">
                                <span>{{ __('student.info.tabs.announcements') }} &amp; {{ __('student.info.tabs.schedule') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
