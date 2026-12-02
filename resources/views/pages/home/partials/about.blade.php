<!-- 3. About SAAC & Nusa Putra Trilogy (Visual Editorial Layout) -->
<section id="about" class="py-16 sm:py-24 bg-slate-bg border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Column: Campus Photo with Editorial Frame -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-2xl overflow-hidden shadow-xl border border-border-hairline aspect-[4/3]">
                    <img src="{{ asset('assets/img/login_bg.jpg') }}"
                         alt="{{ __('student.brand.university') }}"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 text-white">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">{{ __('student.brand.motto') }}</p>
                        <p class="text-sm font-serif font-bold mt-0.5">{{ __('student.brand.university') }}</p>
                    </div>
                </div>
                <div class="hidden sm:block absolute -bottom-4 -right-4 w-28 h-28 rounded-2xl bg-brand-maroon/10 -z-10"></div>
            </div>

            <!-- Right Column: Institutional Profile & Trilogy Emblems -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-3">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.about.eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.about.title') }}
                    </h2>
                    <p class="text-lg font-serif text-slate-800 leading-relaxed border-l-4 border-brand-maroon pl-5 py-1">
                        {{ __('student.about.lead') }}
                    </p>
                    <p class="text-base text-muted-text leading-relaxed">
                        {{ __('student.about.body') }}
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                            <span>{{ __('student.home_cta.about_more') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                @php
                    $trilogyLogos = [
                        'deus' => 'assets/logo/deus.png',
                        'parentium' => 'assets/logo/parentum.png',
                        'concervis' => 'assets/logo/conservis.png',
                    ];
                @endphp

                <div class="pt-4 border-t border-border-hairline">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon mb-4">
                        {{ __('student.about.trilogy_title') }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @foreach(__('student.about.trilogy') as $key => $pillar)
                            <div class="flex items-start gap-3">
                                <img src="{{ asset($trilogyLogos[$key]) }}" alt="{{ $pillar['title'] }}" class="w-10 h-10 object-contain shrink-0 mt-0.5">
                                <div class="space-y-1">
                                    <h4 class="text-sm font-serif font-bold text-dark-text">{{ $pillar['title'] }}</h4>
                                    <p class="text-xs text-muted-text leading-relaxed">{{ $pillar['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
