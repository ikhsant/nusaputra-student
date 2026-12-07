@php
    $recognitions = [
        ['portal' => 'unggul_accreditation', 'img' => 'logo_unggul.png', 'key' => 'unggul', 'size' => 'w-16 h-16'],
        ['portal' => 'qs_ranking', 'img' => 'logo-qs.png', 'key' => 'qs', 'size' => 'w-16 h-16'],
        ['portal' => 'the_ranking', 'img' => 'logo-the.png', 'key' => 'the', 'size' => 'w-16 h-auto'],
        ['portal' => 'sdgs', 'img' => 'logo-sdgs.png', 'key' => 'sdgs', 'size' => 'w-16 h-auto'],
    ];
@endphp
<aside id="institutional-recognition-dock"
       data-recognition-dock
       x-data="{
           open: (function() {
               try {
                   const saved = localStorage.getItem('recognition_dock_open');
                   if (saved !== null) return saved === 'true';
               } catch (e) {}
               {{-- Mobile (< md): collapsed by default so the dock never covers content --}}
               return window.matchMedia('(min-width: 768px)').matches;
           })(),
           toggle() {
               this.open = !this.open;
               try {
                   localStorage.setItem('recognition_dock_open', String(this.open));
               } catch (e) {}
           }
       }"
       aria-label="{{ __('student.recognition.label') }}"
       x-init="$el.classList.remove('max-md:translate-x-full')"
       class="fixed right-0 top-1/2 -translate-y-1/2 z-[45] print:hidden transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] max-md:translate-x-full"
       :class="open ? 'translate-x-0' : 'translate-x-full'">
    <button type="button"
            data-recognition-toggle
            @click="toggle()"
            :aria-expanded="open.toString()"
            aria-controls="recognition-dock"
            :aria-label="open ? '{{ __('student.recognition.hide') }}' : '{{ __('student.recognition.show') }}'"
            data-label-show="{{ __('student.recognition.show') }}"
            data-label-hide="{{ __('student.recognition.hide') }}"
            class="group absolute right-full top-1/2 -translate-y-1/2 bg-white/95 backdrop-blur-md border-y border-l border-border-hairline hover:border-brand-maroon/50 border-r-2 border-r-brand-gold flex items-center justify-center w-6 h-11 sm:w-8 sm:h-14 text-slate-500 hover:text-brand-maroon transition-all duration-200 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-maroon">
        <svg class="w-4 h-4 transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:text-brand-maroon"
             :class="{ 'rotate-180': open }"
             data-recognition-icon fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    <div id="recognition-dock"
         class="bg-white/95 backdrop-blur-md border border-r-0 border-border-hairline p-1.5 sm:p-2.5 md:p-3 flex flex-col items-center divide-y divide-slate-100 shadow-[-4px_4px_12px_rgba(0,0,0,0.05)]">
        @foreach ($recognitions as $item)
            <a href="{{ portal_url($item['portal']) }}"
               target="_blank"
               rel="noopener noreferrer"
               title="{{ __('student.recognition.'.$item['key']) }}"
               class="py-2 sm:py-2.5 md:py-3 first:pt-0.5 last:pb-0.5 flex items-center justify-center group/logo transition-transform duration-200 hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-maroon">
                <img src="{{ asset('assets/logo/'.$item['img']) }}"
                     alt="{{ __('student.recognition.'.$item['key']) }}"
                     class="w-9 h-9 sm:w-13 sm:h-13 md:{{ $item['size'] }} object-contain drop-shadow-xs" loading="lazy" decoding="async">
            </a>
        @endforeach
    </div>
</aside>
