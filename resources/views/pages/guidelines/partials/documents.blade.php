<!-- Official Student Affairs Guidelines Documents -->
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">

        <div class="divide-y divide-border-hairline border-y border-border-hairline">
            @foreach(__('student.guidelines_page.documents') as $doc)
                @php
                    $pdfUrl = asset('assets/docs/pedoman/'.$doc['file']);
                @endphp
                <article class="py-10 flex flex-col lg:flex-row lg:items-start justify-between gap-8">
                    <!-- Left: Document Details -->
                    <div class="flex items-start gap-5 max-w-3xl">
                        <div class="w-12 h-12 rounded-xl bg-brand-maroon-soft text-brand-maroon flex items-center justify-center shrink-0 mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="px-2.5 py-0.5 rounded-md bg-brand-maroon-soft text-brand-maroon font-bold uppercase tracking-wider">
                                    {{ $doc['year'] }}
                                </span>
                                <span class="text-muted-text font-medium">{{ $doc['issuer'] }}</span>
                            </div>

                            <h2 class="text-2xl font-serif font-bold text-dark-text leading-snug">
                                {{ $doc['title'] }}
                            </h2>

                            <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                                {{ $doc['desc'] }}
                            </p>

                            <ul class="pt-1 space-y-1.5 text-sm text-slate-700">
                                @foreach($doc['highlights'] as $highlight)
                                    <li class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-brand-maroon shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Right: View & Download PDF Actions -->
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0 lg:pt-1">
                        <a href="{{ $pdfUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-premium border border-brand-maroon text-brand-maroon text-xs font-bold uppercase tracking-wider hover:bg-brand-maroon-soft transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>{{ __('student.guidelines_page.view_pdf') }}</span>
                        </a>

                        <a href="{{ $pdfUrl }}"
                           download="{{ $doc['file'] }}"
                           class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>{{ __('student.guidelines_page.download_pdf') }}</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Peraturan Rektor & Surat Keputusan -->
        <div class="pt-10 space-y-8">
            <div class="max-w-3xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.guidelines_page.hero_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.guidelines_page.regulations_title') }}
                </h2>
                <p class="text-base text-muted-text leading-relaxed">
                    {{ __('student.guidelines_page.regulations_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                @foreach(__('student.guidelines_page.regulations') as $reg)
                    @php
                        $regUrl = asset('assets/docs/pedoman/'.$reg['file']);
                    @endphp
                    <article class="card-editorial p-7 flex flex-col justify-between space-y-5 border-t-4 border-t-brand-maroon/30 hover:border-t-brand-maroon transition-all">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="px-2.5 py-0.5 rounded-md bg-brand-maroon-soft text-brand-maroon font-bold uppercase tracking-wider">
                                    {{ $reg['number'] }}
                                </span>
                                <span class="text-muted-text font-medium">{{ $reg['date'] }}</span>
                            </div>

                            <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">
                                {{ $reg['title'] }}
                            </h3>

                            <p class="text-sm text-muted-text leading-relaxed">
                                {{ $reg['desc'] }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-border-hairline flex flex-wrap items-center gap-3">
                            <a href="{{ $regUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-brand-maroon text-brand-maroon text-xs font-bold uppercase tracking-wider hover:bg-brand-maroon-soft transition-colors">
                                <span>{{ __('student.guidelines_page.view_pdf') }}</span>
                            </a>
                            <a href="{{ $regUrl }}"
                               download="{{ $reg['file'] }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-brand-maroon text-white text-xs font-bold uppercase tracking-wider hover:bg-brand-maroon-dark transition-colors">
                                <span>{{ __('student.guidelines_page.download_pdf') }}</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

    </div>
</section>
