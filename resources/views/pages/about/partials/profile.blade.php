<!-- SAAC Scope of Work -->
<section class="py-16 sm:py-24 bg-white border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="max-w-4xl mx-auto space-y-8">
            <p class="text-lg sm:text-xl font-serif text-slate-800 leading-relaxed border-l-4 border-brand-maroon pl-5 py-1">
                {{ __('student.about_page.hero_subtitle') }}
            </p>

            <ol class="divide-y divide-border-hairline border-y border-border-hairline">
                @foreach(__('student.about_page.scope_items') as $index => $item)
                    <li class="py-5 flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-5">
                        <div class="flex items-center gap-3 shrink-0 sm:w-48 pt-0.5">
                            <span class="text-lg font-serif font-black text-brand-maroon w-7">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md bg-brand-maroon-soft text-[11px] font-bold uppercase tracking-wider text-brand-maroon">
                                {{ $item['pillar'] }}
                            </span>
                        </div>
                        <p class="text-base text-dark-text leading-relaxed">
                            {{ $item['text'] }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
