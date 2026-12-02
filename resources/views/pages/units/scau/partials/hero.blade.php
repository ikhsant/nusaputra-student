<!-- SCAU Editorial Hero -->
<section class="relative bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-75"
         style="background-image: url('{{ asset('assets/img/homepage.jpg') }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-950/45 to-brand-maroon/25 pointer-events-none"></div>

    <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-16 sm:pb-20">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/70 mb-5">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">{{ __('student.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('home') }}#units" class="hover:text-brand-gold transition-colors">{{ __('student.nav.units') }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-brand-gold font-semibold">SCAU</span>
        </nav>

        <div class="max-w-3xl space-y-4">
            <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">
                {{ __('student.scau_page.hero_eyebrow') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-serif font-black leading-tight tracking-tight text-white">
                {{ __('student.scau_page.hero_title') }}
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed">
                {{ __('student.scau_page.hero_subtitle') }}
            </p>
        </div>
    </div>
</section>
