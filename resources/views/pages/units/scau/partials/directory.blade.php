<!-- SCAU Official Directory: ORMAWA, HIMA & UKM -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-14">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border-hairline pb-8">
            <div class="max-w-2xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.scau_page.directory_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.scau_page.directory_title') }}
                </h2>
            </div>
            <p class="text-sm sm:text-base text-muted-text leading-relaxed max-w-xl">
                {{ __('student.scau_page.directory_subtitle') }}
            </p>
        </div>

        <div class="space-y-14">
            @foreach(__('student.scau_page.directory_groups') as $groupKey => $group)
                <div class="space-y-6">
                    <div class="flex items-center justify-between border-b border-border-hairline pb-3">
                        <h3 class="text-xl sm:text-2xl font-serif font-bold text-dark-text">
                            {{ $group['title'] }}
                        </h3>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-maroon">
                            {{ count($group['items']) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-2">
                        @foreach($group['items'] as $item)
                            <a href="{{ route('ormawa.show', ['slug' => $item['slug']]) }}"
                               class="group py-4 border-b border-border-hairline hover:border-brand-maroon flex items-center justify-between gap-4 transition-colors">
                                <div class="flex items-center gap-4 min-w-0">
                                    @if(!empty($item['logo']))
                                        <img src="{{ asset($item['logo']) }}"
                                             alt="{{ $item['abbr'] }}"
                                             loading="lazy"
                                             class="w-11 h-11 object-contain shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-lg bg-brand-maroon-soft border border-brand-maroon/20 flex items-center justify-center shrink-0">
                                            <span class="text-[10px] font-serif font-bold text-brand-maroon">
                                                {{ $item['abbr'] }}
                                            </span>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <span class="block text-[10px] font-bold uppercase tracking-widest text-brand-maroon">
                                            {{ $item['abbr'] }}
                                        </span>
                                        <span class="block text-sm font-serif font-semibold text-dark-text group-hover:text-brand-maroon transition-colors truncate">
                                            {{ $item['name'] }}
                                        </span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-muted-text group-hover:text-brand-maroon group-hover:translate-x-0.5 transition-all shrink-0" aria-hidden="true">
                                    &rarr;
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
