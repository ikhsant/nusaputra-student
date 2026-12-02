<!-- CSU Scope of Work & Office Contact -->
<section class="bg-slate-bg py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-16">

        <!-- Scope of Work & Responsibilities -->
        <div class="space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border-hairline pb-8">
                <div class="max-w-2xl space-y-2">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.csu_page.scope_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight">
                        {{ __('student.csu_page.scope_title') }}
                    </h2>
                </div>
                <p class="text-sm sm:text-base text-muted-text leading-relaxed max-w-xl">
                    {{ __('student.csu_page.scope_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8">
                @foreach(__('student.csu_page.scope_items') as $item)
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

        <!-- Office Location & Official Contact -->
        <div class="space-y-6 pt-6 border-t border-border-hairline">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.csu_page.contact_eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                    {{ __('student.csu_page.contact_title') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card-editorial p-6 border-t-4 border-t-brand-maroon space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-brand-maroon">
                        {{ __('student.csu_page.office_label') }}
                    </span>
                    <p class="text-sm text-dark-text leading-relaxed font-medium">
                        {{ __('student.csu_page.office_value') }}
                    </p>
                </div>

                <div class="card-editorial p-6 border-t-4 border-t-brand-maroon space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-brand-maroon">
                        {{ __('student.csu_page.email_label') }}
                    </span>
                    <p class="text-sm font-semibold">
                        <a href="mailto:karir@nusaputra.ac.id" class="text-dark-text hover:text-brand-maroon transition-colors">
                            karir@nusaputra.ac.id
                        </a>
                    </p>
                </div>

                <div class="card-editorial p-6 border-t-4 border-t-brand-maroon space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-brand-maroon">
                        {{ __('student.csu_page.portal_label') }}
                    </span>
                    <p class="text-sm font-semibold">
                        <a href="{{ portal_url('karir') }}" target="_blank" rel="noopener noreferrer" class="text-brand-maroon hover:underline inline-flex items-center gap-1.5">
                            <span>{{ preg_replace('#^https?://#', '', portal_url('karir')) }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>
