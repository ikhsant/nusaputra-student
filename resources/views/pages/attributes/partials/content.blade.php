<!-- UNsP Attributes Content (Logo, Mars & Hymne, Student Attributes) -->
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- 1. Logo Universitas Nusa Putra (Horizontal + Emblem Variants) -->
        <div class="space-y-8 pb-14 border-b border-border-hairline">
            <div class="max-w-2xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">01</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.attributes_page.logo_title') }}
                </h2>
                <p class="text-base text-muted-text leading-relaxed">
                    {{ __('student.attributes_page.logo_desc') }}
                </p>
            </div>

            <!-- Horizontal Brand Logos (Original) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="card-editorial p-8 flex flex-col items-center justify-center gap-4 bg-white">
                    <img src="{{ asset('assets/logo/logo_normal_with_text.png') }}" alt="Logo Universitas Nusa Putra" class="h-16 w-auto object-contain">
                    <span class="text-xs font-semibold text-muted-text">Primary Horizontal Logo</span>
                </div>
                <div class="rounded-premium p-8 flex flex-col items-center justify-center gap-4 bg-brand-maroon border border-brand-maroon shadow-xs">
                    <img src="{{ asset('assets/logo/logo_putih_with_text.png') }}" alt="Logo Putih Universitas Nusa Putra" class="h-16 w-auto object-contain">
                    <span class="text-xs font-semibold text-white/80">White Horizontal Logo</span>
                </div>
            </div>

            <!-- Emblem / Crest Variants (Additional) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="card-editorial p-8 flex flex-col items-center justify-center gap-4 bg-white">
                    <img src="{{ asset('assets/logo/attributes/logo-unsp-color.png') }}" alt="Logo Universitas Nusa Putra Color" class="h-32 w-auto object-contain">
                    <span class="text-xs font-semibold text-muted-text">Official Emblem (Color)</span>
                </div>
                <div class="card-editorial p-8 flex flex-col items-center justify-center gap-4 bg-white">
                    <img src="{{ asset('assets/logo/attributes/logo-kampus-white.png') }}" alt="Logo Kampus Maroon Line" class="h-32 w-auto object-contain">
                    <span class="text-xs font-semibold text-muted-text">Official Emblem (Maroon Line)</span>
                </div>
                <div class="card-editorial p-8 flex flex-col items-center justify-center gap-4 bg-slate-bg">
                    <img src="{{ asset('assets/logo/attributes/logo-kampus-black.png') }}" alt="Logo Kampus Hitam" class="h-32 w-auto object-contain">
                    <span class="text-xs font-semibold text-muted-text">Official Emblem (Monochrome)</span>
                </div>
            </div>
        </div>

        <!-- 2. Mars & Hymne Universitas Nusa Putra -->
        <div class="space-y-8 pb-14 border-b border-border-hairline">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">02</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.attributes_page.mars_hymne_title') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <article class="card-editorial overflow-hidden border-t-4 border-t-brand-maroon flex flex-col">
                    <div class="aspect-video w-full bg-slate-950">
                        <iframe class="w-full h-full"
                                src="https://www.youtube-nocookie.com/embed/PbStVfpUTTc"
                                title="{{ __('student.attributes_page.mars_title') }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                loading="lazy"></iframe>
                    </div>
                    <div class="p-7 space-y-2">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.attributes_page.mars_title') }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ __('student.attributes_page.mars_desc') }}</p>
                    </div>
                </article>

                <article class="card-editorial overflow-hidden border-t-4 border-t-brand-gold flex flex-col">
                    <div class="aspect-video w-full bg-slate-950">
                        <iframe class="w-full h-full"
                                src="https://www.youtube-nocookie.com/embed/D8f5l5qSTnE"
                                title="{{ __('student.attributes_page.hymne_title') }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                loading="lazy"></iframe>
                    </div>
                    <div class="p-7 space-y-2">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.attributes_page.hymne_title') }}</h3>
                        <p class="text-sm text-muted-text leading-relaxed">{{ __('student.attributes_page.hymne_desc') }}</p>
                    </div>
                </article>
            </div>
        </div>

        <!-- 3. Atribut Mahasiswa (Jas Almamater & Toga) -->
        <div class="space-y-8">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">03</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.attributes_page.student_attr_title') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <article class="bg-brand-maroon text-white rounded-2xl overflow-hidden shadow-lg flex flex-col">
                    <div class="aspect-[3/2] w-full bg-slate-950/30 overflow-hidden">
                        <img src="{{ asset('assets/img/attributes/jas-almamater.png') }}" alt="{{ __('student.attributes_page.almamater_title') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8 space-y-3">
                        <h3 class="text-xl font-serif font-bold text-brand-gold">{{ __('student.attributes_page.almamater_title') }}</h3>
                        <p class="text-sm sm:text-base text-white/85 leading-relaxed">{{ __('student.attributes_page.almamater_desc') }}</p>
                    </div>
                </article>

                <article class="bg-slate-bg rounded-2xl border border-border-hairline overflow-hidden flex flex-col">
                    <div class="aspect-[3/2] w-full bg-slate-200 overflow-hidden">
                        <img src="{{ asset('assets/img/attributes/toga.png') }}" alt="{{ __('student.attributes_page.toga_title') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8 space-y-3">
                        <h3 class="text-xl font-serif font-bold text-dark-text">{{ __('student.attributes_page.toga_title') }}</h3>
                        <p class="text-sm sm:text-base text-muted-text leading-relaxed">{{ __('student.attributes_page.toga_desc') }}</p>
                    </div>
                </article>
            </div>
        </div>

    </div>
</section>
