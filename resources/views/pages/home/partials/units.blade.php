<!-- 4. Six Official SAAC Unit Centers -->
<section id="units" class="py-16 sm:py-24 bg-white border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border-hairline pb-8">
            <div class="max-w-2xl space-y-3">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.units.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.units.title') }}
                </h2>
            </div>
            <p class="text-sm sm:text-base text-muted-text leading-relaxed max-w-xl">
                {{ __('student.units.subtitle') }}
            </p>
        </div>

        @php
            $unitIcons = [
                'scau' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>',
                'csu'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                'aru'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                'icu'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                'scu'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
                'eu'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach(__('student.units.items') as $key => $unit)
                <article id="unit-{{ $key }}"
                         class="group relative bg-white rounded-premium border border-border-hairline border-t-4 border-t-brand-maroon/20 hover:border-t-brand-maroon p-7 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-xl bg-brand-maroon-soft text-brand-maroon group-hover:bg-brand-maroon group-hover:text-brand-gold transition-colors duration-300 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $unitIcons[$key] ?? '' !!}
                                </svg>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold tracking-widest uppercase text-brand-maroon">
                                {{ $unit['abbr'] }}
                            </span>
                        </div>

                        <h3 class="text-xl font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors leading-snug">
                            @if($key === 'scau')
                                <a href="{{ route('units.scau') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @elseif($key === 'csu')
                                <a href="{{ route('units.csu') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @elseif($key === 'aru')
                                <a href="{{ route('units.aru') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @elseif($key === 'icu')
                                <a href="{{ route('units.icu') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @elseif($key === 'scu')
                                <a href="{{ route('units.scu') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @elseif($key === 'eu')
                                <a href="{{ route('units.eu') }}" class="hover:underline">{{ $unit['title'] }}</a>
                            @else
                                {{ $unit['title'] }}
                            @endif
                        </h3>

                        <p class="text-sm text-muted-text leading-relaxed">
                            {{ $unit['desc'] }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-border-hairline">
                        <a href="{{ route('units.' . $key) }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon group-hover:underline">
                            <span>{{ __('student.home_cta.explore_unit') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
