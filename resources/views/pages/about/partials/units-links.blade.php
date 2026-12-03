<!-- Six Unit Centers Quick Links -->
<section class="py-16 sm:py-20 bg-slate-bg">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <div class="max-w-3xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                {{ __('student.nav.unit_center') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                {{ __('student.about_page.units_heading') }}
            </h2>
            <p class="text-base text-muted-text leading-relaxed">
                {{ __('student.about_page.units_subheading') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8">
            @foreach(__('student.units.items') as $key => $unit)
                <a href="{{ route('units.' . $key) }}"
                   class="group pt-5 border-t-2 border-brand-maroon/20 hover:border-brand-maroon space-y-2 transition-colors">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded-md bg-brand-maroon-soft text-[11px] font-bold tracking-widest uppercase text-brand-maroon">
                            {{ $unit['abbr'] }}
                        </span>
                        <span class="text-xs text-slate-400 group-hover:text-brand-maroon transition-colors" aria-hidden="true">&rarr;</span>
                    </div>
                    <h3 class="text-base font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors">
                        {{ $unit['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-muted-text leading-relaxed">
                        {{ $unit['desc'] }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
