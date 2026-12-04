<!-- ORMAWA Organizational Structure (placeholder until board data is collected) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-8">
        <div class="space-y-2 border-b border-border-hairline pb-6">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                {{ __('student.ormawa_page.structure_eyebrow') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text tracking-tight">
                {{ __('student.ormawa_page.structure_title') }}
            </h2>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-5 border border-dashed border-brand-maroon/30 bg-brand-maroon-soft/40 px-6 py-8 sm:px-8">
            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-brand-maroon shadow-sm shrink-0" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                    {{ __('student.ormawa_page.structure_pending_label') }}
                </p>
                <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                    {{ __('student.ormawa_page.structure_pending_desc') }}
                </p>
            </div>
        </div>
    </div>
</section>
