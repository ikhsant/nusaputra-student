<footer class="bg-brand-maroon text-white pt-16 pb-8 border-t-[6px] border-brand-gold relative overflow-hidden mt-auto">
    <!-- Abstract Geometric Background Pattern -->
    <div class="absolute inset-0 opacity-5 pointer-events-none mix-blend-overlay">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="footer-pattern" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
                    <circle cx="40" cy="40" r="30" fill="none" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M 0 80 L 80 0" stroke="currentColor" stroke-width="1.5"/>
                </pattern>
            </defs>
            <rect x="0" y="0" width="100%" height="100%" fill="url(#footer-pattern)" />
        </svg>
    </div>

    <div class="container mx-auto px-4 md:px-6 lg:px-8 relative z-10">
        <!-- 4-Column Balanced Grid Layout for Desktop -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6 mb-12">

            <!-- Col 1: Brand, SAAC Identity, Trilogy & Socials (Spans 4 cols) -->
            <div class="lg:col-span-4 flex flex-col">
                <a href="{{ route('home') }}" title="{{ __('student.brand.subtitle') }}" class="inline-block focus:outline-none mb-3">
                    <img src="{{ asset('assets/logo/logo_putih_with_text.png') }}" alt="Nusa Putra University" class="h-12 w-auto">
                </a>

                <span class="inline-block text-[11px] font-black uppercase tracking-widest text-brand-gold mb-2">
                    {{ __('student.footer.badge') }}
                </span>

                <p class="text-white/80 leading-relaxed font-sans text-xs sm:text-sm pr-4 mb-5">
                    {{ __('student.footer.description') }}
                </p>

                <!-- University Trilogy Badges -->
                <div class="mb-6">
                    <span class="block text-brand-gold text-xs font-bold uppercase tracking-widest mb-2">{{ __('student.footer.trilogy') }}</span>
                    <ul class="flex flex-wrap gap-1.5">
                        <li class="bg-white/10 px-2.5 py-1 rounded-md text-xs font-bold font-sans">Amor Deus</li>
                        <li class="bg-white/10 px-2.5 py-1 rounded-md text-xs font-bold font-sans">Amor Parentium</li>
                        <li class="bg-white/10 px-2.5 py-1 rounded-md text-xs font-bold font-sans">Amor Concervis</li>
                    </ul>
                </div>

                <!-- Social Icons -->
                <div class="flex items-center space-x-2.5 mt-auto flex-wrap">
                    <a href="https://facebook.com/nusaputrauniversity" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-brand-gold hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-gold rounded-full p-2 bg-white/5 hover:bg-white/10 shadow-sm" aria-label="Facebook" title="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"></path></svg>
                    </a>
                    <a href="https://twitter.com/nusaputrauniv" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-brand-gold hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-gold rounded-full p-2 bg-white/5 hover:bg-white/10 shadow-sm" aria-label="Twitter" title="Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="https://youtube.com/@nusaputrauniversity" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-brand-gold hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-gold rounded-full p-2 bg-white/5 hover:bg-white/10 shadow-sm" aria-label="YouTube" title="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <a href="https://instagram.com/nusaputrauniversity" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-brand-gold hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-gold rounded-full p-2 bg-white/5 hover:bg-white/10 shadow-sm" aria-label="Instagram" title="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd"></path></svg>
                    </a>
                    <a href="https://www.tiktok.com/@nusaputrauniversity" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-brand-gold hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-gold rounded-full p-2 bg-white/5 hover:bg-white/10 shadow-sm" aria-label="TikTok" title="TikTok">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.83 4.46 6.3 6.3 0 0 0 1.9-4.51V8.2a8.16 8.16 0 0 0 4.86 1.6V6.35a4.85 4.85 0 0 1-1-.05v.39z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Navigation (Spans 3 cols) -->
            <div class="lg:col-span-3">
                <h4 class="font-bold text-base mb-4 font-serif text-brand-gold">{{ __('student.footer.quick_nav') }}</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <li><a href="{{ route('home') }}" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.home') }}</a></li>
                    <li><a href="{{ route('home') }}#about" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.about') }}</a></li>
                    <li><a href="{{ route('home') }}#units" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.unit_center') }}</a></li>
                    <li><a href="{{ route('home') }}#attributes" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.attributes') }}</a></li>
                    <li><a href="{{ route('home') }}#guidelines" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.guidelines') }}</a></li>
                    <li><a href="{{ route('home') }}#news" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.nav.information') }}</a></li>
                </ul>
            </div>

            <!-- Col 3: University Ecosystem Portals (Spans 2 cols) -->
            <div class="lg:col-span-2">
                <h4 class="font-bold text-base mb-4 font-serif text-brand-gold">{{ __('student.footer.ecosystem_portals') }}</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <li><a href="{{ portal_url('main') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">Universitas</a></li>
                    <li><a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">Media Portal</a></li>
                    <li><a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.utility.events') }}</a></li>
                    <li><a href="{{ portal_url('admission') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.utility.admissions') }}</a></li>
                    <li><a href="{{ portal_url('siro') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">SIRO Global</a></li>
                    <li><a href="{{ portal_url('research') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block">{{ __('student.utility.research') }}</a></li>
                    <li><a href="{{ portal_url('sdgs') }}" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-brand-gold transition-colors block uppercase">SDGs Center</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact & Location (Spans 3 cols) -->
            <div class="lg:col-span-3">
                <h4 class="font-bold text-base mb-4 font-serif text-brand-gold">{{ __('student.footer.contact') }}</h4>
                <address class="not-italic text-white/90 text-xs sm:text-sm space-y-3 font-sans bg-white/5 p-4 rounded-xl border border-white/10 shadow-sm relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-16 h-16 bg-brand-gold/10 rounded-bl-full pointer-events-none"></div>

                    <p class="relative z-10 leading-relaxed text-xs">
                        <strong class="text-white block mb-0.5 font-bold">{{ __('student.footer.main_campus') }}</strong>
                        {{ __('student.footer.address') }}
                    </p>

                    <div class="h-px bg-white/10 w-full my-2.5 relative z-10"></div>

                    <div class="flex flex-col space-y-2 text-xs relative z-10">
                        <a href="mailto:info@nusaputra.ac.id" class="hover:text-brand-gold transition-colors inline-flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>info@nusaputra.ac.id</span>
                        </a>
                    </div>
                </address>
            </div>
        </div>

        <!-- Bottom Copyright & Legal Links -->
        <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left text-xs text-white/60">
            <p>
                &copy; {{ date('Y') }} {{ __('student.footer.copyright') }} &middot; {{ __('student.brand.version') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                <a href="{{ portal_url('main', 'privacy-policy') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">{{ __('student.footer.legal.privacy') }}</a>
                <a href="{{ portal_url('main', 'terms-of-use') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">{{ __('student.footer.legal.terms') }}</a>
                <a href="{{ portal_url('main', 'accessibility') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">{{ __('student.footer.legal.accessibility') }}</a>
                <a href="{{ portal_url('main', 'non-discrimination') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">{{ __('student.footer.legal.non_discrimination') }}</a>
            </div>
        </div>
    </div>
</footer>
