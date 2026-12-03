@props([
    'ormawaGroups' => [],
    'selectedOrmawa' => '',
    'selectedOrmawaLabel' => '',
])

<div class="relative w-full sm:w-64"
     x-data="{
         open: false,
         query: '',
         selected: @js($selectedOrmawa),
         select(slug) {
             this.selected = slug;
             this.open = false;
             this.$nextTick(() => this.$refs.hiddenInput.form.submit());
         }
     }"
     @click.outside="open = false"
     @keydown.escape.window="open = false">
    <input x-ref="hiddenInput" type="hidden" name="ormawa" :value="selected">

    <button type="button"
            @click="open = !open; if (open) { $nextTick(() => $refs.searchInput.focus()); }"
            aria-haspopup="listbox"
            :aria-expanded="open.toString()"
            class="w-full flex items-center justify-between gap-2 px-3 py-2 text-sm bg-slate-bg border border-border-hairline rounded-lg text-dark-text hover:border-brand-maroon/50 focus:outline-none focus:border-brand-maroon transition-colors">
        <span class="truncate text-left {{ $selectedOrmawa !== '' ? 'font-medium text-dark-text' : 'text-muted-text' }}">
            {{ $selectedOrmawaLabel !== '' ? $selectedOrmawaLabel : __('student.news_page.all_ormawa') }}
        </span>
        <svg class="w-4 h-4 text-muted-text shrink-0 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open"
         x-cloak
         x-transition.opacity.duration.150ms
         class="absolute left-0 z-30 mt-1.5 w-full sm:w-80 bg-white border border-border-hairline rounded-xl shadow-lg overflow-hidden">
        <div class="p-2 border-b border-border-hairline bg-slate-bg/60">
            <div class="relative">
                <input x-ref="searchInput"
                       type="text"
                       x-model="query"
                       @keydown.enter.prevent
                       placeholder="{{ __('student.news_page.search_ormawa') }}"
                       class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-border-hairline rounded-md focus:outline-none focus:border-brand-maroon">
                <svg class="w-3.5 h-3.5 text-muted-text absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        <div class="max-h-72 overflow-y-auto py-1" role="listbox">
            <button type="button"
                    @click="select('')"
                    class="w-full text-left px-3 py-2 text-xs font-semibold transition-colors {{ $selectedOrmawa === '' ? 'bg-brand-maroon-soft text-brand-maroon' : 'text-dark-text hover:bg-slate-bg' }}">
                {{ __('student.news_page.all_ormawa') }}
            </button>

            @foreach($ormawaGroups as $group)
                @if(!empty($group['items']))
                    <div class="border-t border-border-hairline/70 mt-1 pt-1">
                        <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-muted-text">
                            {{ $group['title'] }}
                        </div>
                        @foreach($group['items'] as $item)
                            @php
                                $itemSlug = $item['slug'] ?? '';
                                $itemLabel = trim(($item['abbr'] ?? '').' — '.($item['name'] ?? ''), ' —');
                                $searchKey = strtolower(trim(($item['abbr'] ?? '').' '.($item['name'] ?? '').' '.$itemSlug));
                            @endphp
                            <button type="button"
                                    data-search="{{ $searchKey }}"
                                    x-show="query === '' || $el.dataset.search.includes(query.toLowerCase())"
                                    @click="select(@js($itemSlug))"
                                    class="w-full text-left px-3 py-1.5 text-xs leading-snug transition-colors {{ $selectedOrmawa === $itemSlug ? 'bg-brand-maroon-soft text-brand-maroon font-semibold' : 'text-dark-text hover:bg-slate-bg' }}">
                                {{ $itemLabel }}
                            </button>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
