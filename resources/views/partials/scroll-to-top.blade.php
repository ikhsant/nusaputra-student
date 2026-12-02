<!-- Floating Scroll to Top Button (Bottom-Right Corner) -->
<div x-data="{ show: false }"
     x-init="show = (window.scrollY > 300)"
     @scroll.window.passive="show = (window.scrollY > 300)"
     class="fixed bottom-6 right-6 z-40 print:hidden transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
     :class="show ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 translate-y-6 pointer-events-none'">
    <button type="button"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="{{ __('student.nav.back_to_top') }}"
            title="{{ __('student.nav.back_to_top') }}"
            class="group w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-brand-maroon/90 hover:bg-brand-maroon-dark text-white border border-white/25 shadow-[0_8px_24px_rgba(106,13,63,0.35)] hover:shadow-[0_12px_28px_rgba(106,13,63,0.45)] backdrop-blur-md flex items-center justify-center transition-all duration-200 hover:scale-110 active:scale-95 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-maroon">
        <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
        </svg>
    </button>
</div>
