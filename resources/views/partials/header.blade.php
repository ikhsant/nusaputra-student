<header id="main-header"
        x-data="{ mobileDrawerOpen: false }"
        @keydown.escape.window="mobileDrawerOpen = false"
        class="fixed top-0 w-full z-50 transition-all duration-500 bg-white text-dark-text shadow-sm border-b border-slate-200 group"
        data-force-solid="true">

    <!-- 1. TOP UTILITY BAR (Ecosystem, University Hub & MegaMenu) -->
    <div id="utility-bar" class="bg-brand-maroon text-white text-[11px] font-medium tracking-wide transition-all duration-500 relative z-40 shadow-xs hidden xl:block">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex justify-between items-center h-9">

                <!-- Left: University Hub Dropdown & Inter-Portal Links -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <!-- Main University Portal Mega Menu Trigger -->
                    <div class="relative group/univ h-9 flex items-center">
                        <a href="{{ portal_url('main') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-white hover:text-brand-gold font-bold transition-colors focus:outline-none py-1 group-hover/univ:text-brand-gold"
                           title="{{ __('student.utility.visit_university') }}">
                            <svg class="w-3.5 h-3.5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>{{ __('student.utility.university') }}</span>
                            <svg class="w-3 h-3 transition-transform duration-200 group-hover/univ:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>

                        <!-- University Mega Menu Panel -->
                        <div class="absolute top-full left-0 w-[780px] max-w-[92vw] bg-white text-dark-text shadow-2xl rounded-b-2xl border-t-2 border-brand-maroon overflow-hidden opacity-0 invisible translate-y-2 group-hover/univ:opacity-100 group-hover/univ:visible group-hover/univ:translate-y-0 transition-all duration-300 pointer-events-none group-hover/univ:pointer-events-auto z-50">
                            <div class="p-6 grid grid-cols-3 gap-6">
                                <!-- Col 1: About & Quality Assurance -->
                                <div>
                                    <h4 class="text-xs font-bold text-brand-maroon uppercase tracking-wider mb-3 pb-1.5 border-b border-slate-100">
                                        {{ __('student.utility.about_title') }}
                                    </h4>
                                    <ul class="space-y-2 text-xs">
                                        <li><a href="{{ portal_url('main', 'about/vision-mission') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.vision_mission') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'about/history') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.history') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'about/values') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.values') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'about/greeting-from-rector') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.rector_greeting') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'quality-accreditation/international-accreditation') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.int_accreditation') }}</a></li>
                                    </ul>
                                </div>

                                <!-- Col 2: 6 Faculties & Postgraduate -->
                                <div>
                                    <h4 class="text-xs font-bold text-brand-maroon uppercase tracking-wider mb-3 pb-1.5 border-b border-slate-100">
                                        {{ __('student.utility.faculties_title') }}
                                    </h4>
                                    <ul class="space-y-1.5 text-xs">
                                        <li><a href="{{ portal_url('main', 'faculties/economics-business') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.feb') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'faculties/engineering-life-sciences') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.ftls') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'faculties/computer-design') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.fkd') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'faculties/medicine-health-sciences') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.fkik') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'faculties/law') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.fh') }}</a></li>
                                        <li><a href="{{ portal_url('main', 'faculties/teacher-training-education') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.fkip') }}</a></li>
                                        <li class="pt-1.5 mt-1.5 border-t border-slate-100">
                                            <a href="{{ portal_url('admission', 'master-programs') }}" target="_blank" rel="noopener noreferrer" class="text-brand-maroon font-bold hover:text-brand-gold-dark transition-colors block">
                                                {{ __('student.utility.postgraduate') }} &rarr;
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Col 3: Ecosystem & Supporting Units -->
                                <div>
                                    <h4 class="text-xs font-bold text-brand-maroon uppercase tracking-wider mb-3 pb-1.5 border-b border-slate-100">
                                        {{ __('student.utility.research_title') }}
                                    </h4>
                                    <ul class="space-y-2 text-xs">
                                        <li><a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">Nusa Putra Media</a></li>
                                        <li><a href="{{ portal_url('event') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.events') }}</a></li>
                                        <li><a href="{{ portal_url('research') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.research') }}</a></li>
                                        <li><a href="{{ portal_url('siro') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">SIRO Global</a></li>
                                        <li><a href="{{ portal_url('main', 'supporting-units') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">{{ __('student.utility.supporting_units') }}</a></li>
                                        <li><a href="{{ portal_url('sdgs') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-brand-maroon font-medium transition-colors block">SDGs Center</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Bottom Institutional Highlight Bar -->
                            <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="font-semibold text-slate-500">{{ __('student.utility.accreditation_badge') }}</span>
                                <a href="{{ portal_url('main') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-brand-maroon hover:text-brand-maroon-dark transition-colors">
                                    <span>{{ __('student.utility.visit_university') }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Ecosystem Links -->
                    <div class="hidden lg:flex items-center gap-4 text-white/90">
                        <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors">Media</a>
                        <a href="{{ portal_url('research') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors">{{ __('student.utility.research') }}</a>
                        <a href="{{ portal_url('siro') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors">SIRO</a>
                        <a href="{{ portal_url('library') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors">{{ __('student.utility.library') }}</a>
                        <a href="{{ portal_url('sdgs') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors uppercase">{{ __('student.utility.sdgs') }}</a>
                        <a href="{{ portal_url('alumni') }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold transition-colors">{{ __('student.utility.alumni') }}</a>
                    </div>
                </div>

                <!-- Right: Language Switcher -->
                <div class="flex items-center gap-4 justify-end">
                    <div class="flex items-center space-x-1.5 font-mono text-xs">
                        <a href="{{ localized_url('id') }}"
                           class="{{ app()->getLocale() === 'id' ? 'text-brand-gold font-black underline underline-offset-2' : 'hover:text-brand-gold text-white/80' }} uppercase px-1 transition-colors">
                            ID
                        </a>
                        <span class="text-white/30 text-[10px]">|</span>
                        <a href="{{ localized_url('en') }}"
                           class="{{ app()->getLocale() === 'en' ? 'text-brand-gold font-black underline underline-offset-2' : 'hover:text-brand-gold text-white/80' }} uppercase px-1 transition-colors">
                            EN
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 2. MAIN NAVIGATION BAR -->
    <nav class="relative z-20 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Brand / Logo Student Portal -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3.5 group focus:outline-none">
                        <img src="{{ asset('assets/logo/logo_normal_with_text.png') }}" alt="Universitas Nusa Putra" class="h-10 md:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                        <div class="border-l-2 border-brand-maroon/20 pl-3 flex flex-col justify-center">
                            <span class="font-serif font-black text-xs md:text-sm tracking-widest text-brand-maroon uppercase leading-tight">{{ __('student.brand.name') }}</span>
                            <span class="text-[10px] md:text-[11px] font-semibold text-slate-500 tracking-normal leading-tight">{{ __('student.brand.university') }}</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links (simplified: 5 top-level items, all sub-pages grouped) -->
                <div class="hidden xl:flex items-center space-x-7 h-full">
                    <a href="{{ route('home') }}" class="font-bold text-xs uppercase tracking-wider transition-colors {{ request()->routeIs('home') ? 'text-brand-maroon font-black border-b-2 border-brand-maroon py-7' : 'text-slate-700 hover:text-brand-maroon py-7' }}">
                        {{ __('student.nav.home') }}
                    </a>

                    <!-- profile dropdown -->
                    <div class="relative group/profile h-full flex items-center">
                        <button type="button" aria-haspopup="true" class="inline-flex items-center gap-1.5 font-bold text-xs uppercase tracking-wider transition-colors py-7 focus:outline-none {{ request()->routeIs('about','attributes','guidelines') ? 'text-brand-maroon font-black border-b-2 border-brand-maroon' : 'text-slate-700 hover:text-brand-maroon' }}">
                            <span>{{ __('student.nav.profile') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/profile:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="absolute top-full left-0 w-60 bg-white text-dark-text shadow-xl rounded-b-2xl border border-slate-100 p-2.5 opacity-0 invisible translate-y-2 group-hover/profile:opacity-100 group-hover/profile:visible group-hover/profile:translate-y-0 group-focus-within/profile:opacity-100 group-focus-within/profile:visible group-focus-within/profile:translate-y-0 transition-all duration-200 pointer-events-none group-hover/profile:pointer-events-auto group-focus-within/profile:pointer-events-auto">
                            <a href="{{ route('about') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('about') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.about') }}
                            </a>
                            <a href="{{ route('attributes') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('attributes') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.attributes') }}
                            </a>
                            <a href="{{ route('guidelines') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('guidelines') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.guidelines') }}
                            </a>
                        </div>
                    </div>

                    <!-- units dropdown -->
                    <div class="relative group/units h-full flex items-center">
                        <button type="button" aria-haspopup="true" class="inline-flex items-center gap-1.5 font-bold text-xs uppercase tracking-wider transition-colors py-7 focus:outline-none {{ request()->routeIs('units.scau','ormawa.*','units.csu','units.aru','units.icu','units.scu','units.eu') ? 'text-brand-maroon font-black border-b-2 border-brand-maroon' : 'text-slate-700 hover:text-brand-maroon' }}">
                            <span>{{ __('student.nav.unit_center') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/units:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="absolute top-full left-0 w-80 bg-white text-dark-text shadow-xl rounded-b-2xl border border-slate-100 p-2.5 opacity-0 invisible translate-y-2 group-hover/units:opacity-100 group-hover/units:visible group-hover/units:translate-y-0 group-focus-within/units:opacity-100 group-focus-within/units:visible group-focus-within/units:translate-y-0 transition-all duration-200 pointer-events-none group-hover/units:pointer-events-auto group-focus-within/units:pointer-events-auto">
                            <a href="{{ route('units.scau') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.scau','ormawa.*') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.scau') }}
                            </a>
                            <a href="{{ route('units.csu') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.csu') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.csu') }}
                            </a>
                            <a href="{{ route('units.aru') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.aru') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.aru') }}
                            </a>
                            <a href="{{ route('units.icu') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.icu') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.icu') }}
                            </a>
                            <a href="{{ route('units.scu') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.scu') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.scu') }}
                            </a>
                            <a href="{{ route('units.eu') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('units.eu') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.units_menu.eu') }}
                            </a>
                        </div>
                    </div>

                    <!-- info dropdown -->
                    <div class="relative group/info h-full flex items-center">
                        <button type="button" aria-haspopup="true" class="inline-flex items-center gap-1.5 font-bold text-xs uppercase tracking-wider transition-colors py-7 focus:outline-none {{ request()->routeIs('announcements','events','news') ? 'text-brand-maroon font-black border-b-2 border-brand-maroon' : 'text-slate-700 hover:text-brand-maroon' }}">
                            <span>{{ __('student.nav.information') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/info:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="absolute top-full left-0 w-56 bg-white text-dark-text shadow-xl rounded-b-2xl border border-slate-100 p-2.5 opacity-0 invisible translate-y-2 group-hover/info:opacity-100 group-hover/info:visible group-hover/info:translate-y-0 group-focus-within/info:opacity-100 group-focus-within/info:visible group-focus-within/info:translate-y-0 transition-all duration-200 pointer-events-none group-hover/info:pointer-events-auto group-focus-within/info:pointer-events-auto">
                            <a href="{{ route('announcements') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('announcements') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.info_menu.announcements') }}
                            </a>
                            <a href="{{ route('events') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('events') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.info_menu.schedule') }}
                            </a>
                            <a href="{{ route('news') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('news') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.info_menu.news') }}
                            </a>
                        </div>
                    </div>

                    <!-- campus dropdown -->
                    <div class="relative group/campus h-full flex items-center">
                        <button type="button" aria-haspopup="true" class="inline-flex items-center gap-1.5 font-bold text-xs uppercase tracking-wider transition-colors py-7 focus:outline-none {{ request()->routeIs('campus-life.index','campus-life.study','campus-life.explore','campus-life.sukabumi','campus-life.stories','campus-life.story','campus-life.faq') ? 'text-brand-maroon font-black border-b-2 border-brand-maroon' : 'text-slate-700 hover:text-brand-maroon' }}">
                            <span>{{ __('student.nav.campus_life') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/campus:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="absolute top-full right-0 w-64 bg-white text-dark-text shadow-xl rounded-b-2xl border border-slate-100 p-2.5 opacity-0 invisible translate-y-2 group-hover/campus:opacity-100 group-hover/campus:visible group-hover/campus:translate-y-0 group-focus-within/campus:opacity-100 group-focus-within/campus:visible group-focus-within/campus:translate-y-0 transition-all duration-200 pointer-events-none group-hover/campus:pointer-events-auto group-focus-within/campus:pointer-events-auto">
                            <a href="{{ route('campus-life.index') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.index') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.overview') }}
                            </a>
                            <a href="{{ route('campus-life.study') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.study') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.study') }}
                            </a>
                            <a href="{{ route('campus-life.explore') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.explore') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.explore') }}
                            </a>
                            <a href="{{ route('campus-life.sukabumi') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.sukabumi') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.sukabumi') }}
                            </a>
                            <a href="{{ route('campus-life.stories') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.stories','campus-life.story') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.stories') }}
                            </a>
                            <a href="{{ route('campus-life.faq') }}" class="block px-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('campus-life.faq') ? 'bg-brand-maroon/5 text-brand-maroon' : 'text-slate-700 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                                {{ __('student.nav.campus_life_menu.faq') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Actions: Admission CTA -->
                <div class="hidden xl:flex items-center gap-3.5">
                    <a href="{{ portal_url('admission') }}" target="_blank" rel="noopener noreferrer" class="btn-premium-secondary px-4 py-2 text-xs font-bold uppercase tracking-wider shadow-sm hover:shadow-md">
                        <span>{{ __('student.utility.admissions') }}</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="xl:hidden flex items-center gap-2">
                    <button type="button"
                            @click="mobileDrawerOpen = true"
                            class="p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-maroon transition-colors cursor-pointer"
                            aria-label="Open Mobile Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>

            </div>
        </div>
    </nav>

    <!-- 3. MOBILE FULLSCREEN DRAWER -->
    <div x-show="mobileDrawerOpen"
         x-cloak
         x-transition:enter="transition transform ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition transform ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed inset-0 bg-brand-maroon text-white z-[100] xl:hidden flex flex-col h-[100dvh] overflow-hidden"
         role="dialog"
         aria-modal="true"
         aria-label="Mobile Navigation">

        <!-- Drawer Header -->
        <div class="flex items-center justify-between h-20 px-5 shrink-0 border-b border-white/10 bg-brand-maroon-dark">
            <a href="{{ route('home') }}" @click="mobileDrawerOpen = false" class="flex items-center gap-3">
                <img src="{{ asset('assets/logo/logo_putih_with_text.png') }}" alt="Nusa Putra University" class="h-9 w-auto">
            </a>
            <button @click="mobileDrawerOpen = false"
                    type="button"
                    class="p-2 rounded-xl text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-brand-gold transition-colors cursor-pointer"
                    aria-label="Close Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Drawer Body -->
        <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain px-5 py-6 flex flex-col gap-5">
            <!-- Language Switcher -->
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-between text-xs">
                <span class="text-white/70">{{ __('student.nav.language') }}:</span>
                <div class="flex items-center gap-2">
                    <a href="{{ localized_url('id') }}" class="{{ app()->getLocale() === 'id' ? 'text-brand-gold font-bold underline' : 'text-white/80' }}">ID</a>
                    <span class="text-white/30">|</span>
                    <a href="{{ localized_url('en') }}" class="{{ app()->getLocale() === 'en' ? 'text-brand-gold font-bold underline' : 'text-white/80' }}">EN</a>
                </div>
            </div>

            <!-- Main Navigation (accordion groups) -->
            <nav class="space-y-1.5" aria-label="{{ __('student.nav.student_nav') }}">
                <span class="text-[10px] font-bold uppercase tracking-widest text-brand-gold px-2">{{ __('student.nav.student_nav') }}</span>
                <a href="{{ route('home') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white' }}">{{ __('student.nav.home') }}</a>
                <details class="group rounded-xl" @if(request()->routeIs('about','attributes','guidelines')) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold {{ request()->routeIs('about','attributes','guidelines') ? 'text-brand-gold' : 'text-white' }}">
                        <span>{{ __('student.nav.profile') }}</span>
                        <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-1 ml-3 pl-2 border-l border-white/15 space-y-0.5">
                        <a href="{{ route('about') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('about') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.about') }}</a>
                        <a href="{{ route('attributes') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('attributes') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.attributes') }}</a>
                        <a href="{{ route('guidelines') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('guidelines') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.guidelines') }}</a>
                    </div>
                </details>
                <details class="group rounded-xl" @if(request()->routeIs('units.scau','ormawa.*','units.csu','units.aru','units.icu','units.scu','units.eu')) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold {{ request()->routeIs('units.scau','ormawa.*','units.csu','units.aru','units.icu','units.scu','units.eu') ? 'text-brand-gold' : 'text-white' }}">
                        <span>{{ __('student.nav.unit_center') }}</span>
                        <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-1 ml-3 pl-2 border-l border-white/15 space-y-0.5">
                        <a href="{{ route('units.scau') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.scau','ormawa.*') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.scau') }}</a>
                        <a href="{{ route('units.csu') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.csu') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.csu') }}</a>
                        <a href="{{ route('units.aru') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.aru') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.aru') }}</a>
                        <a href="{{ route('units.icu') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.icu') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.icu') }}</a>
                        <a href="{{ route('units.scu') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.scu') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.scu') }}</a>
                        <a href="{{ route('units.eu') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('units.eu') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.units_menu.eu') }}</a>
                    </div>
                </details>
                <details class="group rounded-xl" @if(request()->routeIs('announcements','events','news')) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold {{ request()->routeIs('announcements','events','news') ? 'text-brand-gold' : 'text-white' }}">
                        <span>{{ __('student.nav.information') }}</span>
                        <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-1 ml-3 pl-2 border-l border-white/15 space-y-0.5">
                        <a href="{{ route('announcements') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('announcements') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.info_menu.announcements') }}</a>
                        <a href="{{ route('events') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('events') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.info_menu.schedule') }}</a>
                        <a href="{{ route('news') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('news') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.info_menu.news') }}</a>
                    </div>
                </details>
                <details class="group rounded-xl" @if(request()->routeIs('campus-life.index','campus-life.study','campus-life.explore','campus-life.sukabumi','campus-life.stories','campus-life.story','campus-life.faq')) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold {{ request()->routeIs('campus-life.index','campus-life.study','campus-life.explore','campus-life.sukabumi','campus-life.stories','campus-life.story','campus-life.faq') ? 'text-brand-gold' : 'text-white' }}">
                        <span>{{ __('student.nav.campus_life') }}</span>
                        <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-1 ml-3 pl-2 border-l border-white/15 space-y-0.5">
                        <a href="{{ route('campus-life.index') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.index') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.overview') }}</a>
                        <a href="{{ route('campus-life.study') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.study') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.study') }}</a>
                        <a href="{{ route('campus-life.explore') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.explore') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.explore') }}</a>
                        <a href="{{ route('campus-life.sukabumi') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.sukabumi') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.sukabumi') }}</a>
                        <a href="{{ route('campus-life.stories') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.stories','campus-life.story') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.stories') }}</a>
                        <a href="{{ route('campus-life.faq') }}" @click="mobileDrawerOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium hover:bg-white/10 {{ request()->routeIs('campus-life.faq') ? 'bg-white/10 text-brand-gold font-bold' : 'text-white/90' }}">{{ __('student.nav.campus_life_menu.faq') }}</a>
                    </div>
                </details>
            </nav>

            <!-- University Ecosystem Links -->
            <div class="space-y-2 pt-3 border-t border-white/10">
                <span class="text-[10px] font-bold uppercase tracking-widest text-brand-gold px-2">{{ __('student.nav.university_portals') }}</span>
                <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
                    <a href="{{ portal_url('main') }}" target="_blank" rel="noopener noreferrer" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white flex items-center justify-between">
                        <span>{{ __('student.nav.main_site') }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white flex items-center justify-between">
                        <span>Media</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ portal_url('siro') }}" target="_blank" rel="noopener noreferrer" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white flex items-center justify-between">
                        <span>SIRO Global</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ portal_url('research') }}" target="_blank" rel="noopener noreferrer" class="p-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white flex items-center justify-between">
                        <span>{{ __('student.utility.research') }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Admission CTA Button in Mobile -->
            <div class="pt-2 mt-auto">
                <a href="{{ portal_url('admission') }}" target="_blank" rel="noopener noreferrer" class="btn-premium-secondary w-full py-3 text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow-lg">
                    {{ __('student.utility.admissions') }}
                </a>
            </div>
        </div>
    </div>

</header>
