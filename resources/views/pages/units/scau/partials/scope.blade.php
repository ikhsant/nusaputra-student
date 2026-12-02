<!-- Scope of Work & ORMAWA Governance Structure -->
<section class="bg-slate-bg py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- Scope of Work & Responsibilities -->
        <div class="space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border-hairline pb-8">
                <div class="max-w-2xl space-y-2">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.scau_page.scope_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                        {{ __('student.scau_page.scope_title') }}
                    </h2>
                </div>
                <p class="text-sm sm:text-base text-muted-text leading-relaxed max-w-xl">
                    {{ __('student.scau_page.scope_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8">
                @foreach(__('student.scau_page.scope_items') as $item)
                    <div class="pt-5 border-t-2 border-brand-maroon/25 space-y-2">
                        <h3 class="text-lg font-serif font-bold text-dark-text">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-sm text-muted-text leading-relaxed">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ORMAWA Ecosystem (DPM, BEM, HIMA, UKM & UKK) -->
        <div class="space-y-8 pt-6 border-t border-border-hairline">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.scau_page.ormawa_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.scau_page.ormawa_title') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(__('student.scau_page.ormawa_items') as $org)
                    <article class="card-editorial p-6 border-t-4 border-t-brand-maroon space-y-3">
                        <span class="inline-block px-2.5 py-0.5 rounded bg-brand-maroon-soft text-brand-maroon text-[11px] font-bold uppercase tracking-widest">
                            {{ $org['abbr'] }}
                        </span>
                        <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">
                            {{ $org['title'] }}
                        </h3>
                        <p class="text-sm text-muted-text leading-relaxed">
                            {{ $org['desc'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>

    </div>
</section>
