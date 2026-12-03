@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination"
         class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-border-hairline">
        <p class="text-xs text-muted-text">
            {{ __('student.pagination.showing') }}
            <span class="font-semibold text-dark-text">{{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }}</span>
            {{ __('student.pagination.of') }}
            <span class="font-semibold text-dark-text">{{ $paginator->total() }}</span>
            {{ __('student.pagination.results') }}
        </p>

        <div class="inline-flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('student.pagination.previous') }}"
                      class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-hairline text-slate-300 cursor-not-allowed text-xs">
                    &lsaquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('student.pagination.previous') }}"
                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-hairline bg-white text-dark-text hover:border-brand-maroon hover:text-brand-maroon transition-colors text-xs font-semibold">
                    &lsaquo;
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center w-8 h-8 text-xs text-muted-text">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg bg-brand-maroon text-white text-xs font-bold">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg border border-border-hairline bg-white text-dark-text hover:border-brand-maroon hover:text-brand-maroon transition-colors text-xs font-medium">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('student.pagination.next') }}"
                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-hairline bg-white text-dark-text hover:border-brand-maroon hover:text-brand-maroon transition-colors text-xs font-semibold">
                    &rsaquo;
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('student.pagination.next') }}"
                      class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-hairline text-slate-300 cursor-not-allowed text-xs">
                    &rsaquo;
                </span>
            @endif
        </div>
    </nav>
@endif
