<!-- Himpunan Mahasiswa (HIMA) Editorial Section -->
<section id="hima" class="py-16 sm:py-24 bg-white border-b border-border-hairline scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border-hairline pb-8">
            <div class="max-w-2xl space-y-3">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.hima.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.hima.title') }}
                </h2>
            </div>
            <p class="text-sm sm:text-base text-muted-text leading-relaxed max-w-xl">
                {{ __('student.hima.subtitle') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-x-8 gap-y-8">
            @foreach(__('student.hima.items') as $hima)
                @php
                    $logoPath = null;
                    foreach (['ormawa', 'hima'] as $folder) {
                        foreach (['webp', 'png', 'jpg', 'jpeg', 'svg'] as $ext) {
                            $candidate = "assets/img/{$folder}/{$hima['slug']}.{$ext}";
                            if (file_exists(public_path($candidate))) {
                                $logoPath = $candidate;
                                break 2;
                            }
                        }
                    }
                @endphp
                <div class="pt-5 border-t-2 border-brand-maroon/20 hover:border-brand-maroon transition-colors space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        @if($logoPath)
                            <img src="{{ asset($logoPath) }}" alt="{{ $hima['abbr'] }}" loading="lazy"
                                 class="w-12 h-12 object-contain shrink-0">
                        @else
                            <div class="w-11 h-11 rounded-xl bg-brand-maroon-soft border border-brand-maroon/20 flex items-center justify-center shrink-0">
                                <span class="text-[11px] font-serif font-bold text-brand-maroon tracking-tight">
                                    {{ $hima['abbr'] }}
                                </span>
                            </div>
                        @endif
                        <span class="text-[10px] font-bold uppercase tracking-widest text-muted-text">
                            {{ $hima['faculty'] }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-brand-maroon">
                            <a href="{{ route('ormawa.show', ['slug' => $hima['slug']]) }}" class="hover:underline">
                                {{ $hima['abbr'] }}
                            </a>
                        </h3>
                        <p class="text-sm font-serif font-semibold text-dark-text leading-snug">
                            <a href="{{ route('ormawa.show', ['slug' => $hima['slug']]) }}" class="hover:text-brand-maroon transition-colors">
                                {{ $hima['name'] }}
                            </a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            <a href="{{ route('units.scau') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline">
                <span>{{ __('student.hima.cta') }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>
