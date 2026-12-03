<!-- ORMAWA Detail Editorial Hero -->
<section class="relative bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-75"
         style="background-image: url('{{ asset('assets/img/homepage.jpg') }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/75 via-slate-950/50 to-brand-maroon/25 pointer-events-none"></div>

    <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-16 sm:pb-20">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/70 mb-6">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">{{ __('student.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('units.scau') }}" class="hover:text-brand-gold transition-colors">SCAU</a>
            <span aria-hidden="true">/</span>
            <span class="text-brand-gold font-semibold">{{ $org['abbr'] }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-6 sm:gap-8">
            @if(!empty($org['logo']))
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/95 p-3 flex items-center justify-center shadow-xl shrink-0">
                    <img src="{{ asset($org['logo']) }}" alt="{{ $org['abbr'] }}" class="w-full h-full object-contain">
                </div>
            @endif

            <div class="max-w-3xl space-y-3">
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">
                    <span>{{ $categoryLabel }}</span>
                    @if(!empty($org['faculty']))
                        <span class="text-white/40">&middot;</span>
                        <span class="text-white/85">{{ $org['faculty'] }}</span>
                    @endif
                </div>

                <h1 class="text-3xl sm:text-5xl font-serif font-black leading-tight tracking-tight text-white">
                    {{ $orgName }}
                </h1>
            </div>
        </div>
    </div>
</section>
