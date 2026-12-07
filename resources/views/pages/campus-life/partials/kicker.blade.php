{{-- Editorial section kicker. Params: $no, $label, $dark (optional) --}}
<p class="flex items-center gap-4 text-[11px] font-bold uppercase tracking-[0.3em] {{ ! empty($dark) ? 'text-white/75' : 'text-brand-maroon' }}">
    <span class="font-serif text-base font-bold tracking-normal text-brand-gold">{{ $no }}</span>
    <span class="h-px w-10 bg-brand-gold" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</p>
