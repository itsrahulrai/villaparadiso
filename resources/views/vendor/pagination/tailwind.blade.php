@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-4">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-stone-400 bg-stone-50 border border-stone-200 rounded-lg cursor-not-allowed">
                    &larr; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-stone-700 bg-white border border-stone-200 rounded-lg hover:border-[#B87E08] hover:text-[#B87E08] transition">
                    &larr; Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-stone-700 bg-white border border-stone-200 rounded-lg hover:border-[#B87E08] hover:text-[#B87E08] transition">
                    Next &rarr;
                </a>
            @else
                <span class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-stone-400 bg-stone-50 border border-stone-200 rounded-lg cursor-not-allowed">
                    Next &rarr;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
            <div class="text-xs text-stone-500 tabular-nums">
                Showing
                <span class="font-semibold text-stone-800">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-semibold text-stone-800">{{ $paginator->lastItem() }}</span>
                of
                <span class="font-semibold text-stone-800">{{ number_format($paginator->total()) }}</span>
                results
            </div>

            <div class="inline-flex items-center gap-1" aria-label="Pagination">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg border border-stone-200 bg-stone-50 text-stone-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-600 hover:border-[#B87E08] hover:bg-[#FDF8EC] hover:text-[#9A6705] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="w-8 h-8 inline-flex items-center justify-center text-xs font-semibold text-stone-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-w-[2rem] h-8 px-2 inline-flex items-center justify-center rounded-lg bg-[#B87E08] text-white text-xs font-bold shadow-xs tabular-nums">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="min-w-[2rem] h-8 px-2 inline-flex items-center justify-center rounded-lg border border-stone-200 bg-white text-xs font-semibold text-stone-700 hover:border-[#B87E08] hover:bg-[#FDF8EC] hover:text-[#9A6705] transition tabular-nums">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-600 hover:border-[#B87E08] hover:bg-[#FDF8EC] hover:text-[#9A6705] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg border border-stone-200 bg-stone-50 text-stone-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
